<?php

namespace App\Models;

use App\Support\SesSmtpCredentialsResolver;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class CuentaCorreo extends Model
{
    use HasFactory;

    public const PROVEEDOR_AMAZON_SES = 'amazon_ses';
    public const PROVEEDOR_HOSTING = 'hosting';
    public const PROVEEDOR_OFFICE365 = 'office365';
    public const PROVEEDOR_CUSTOM = 'smtp_custom';

    public const CACHE_KEY_ACTIVAS = 'cuentas_correo_activas_v1';

    protected $table = 'cuentas_correo';

    protected $fillable = [
        'nombre',
        'codigo',
        'proveedor',
        'host',
        'port',
        'encryption',
        'username',
        'password',
        'aws_region',
        'aws_access_key',
        'aws_secret_key',
        'from_address',
        'from_name',
        'reply_to_address',
        'forzar_remitente',
        'activo',
        'es_principal',
        'es_respaldo',
        'prioridad',
        'ultima_prueba_ok',
        'ultima_prueba_at',
        'ultima_prueba_mensaje',
        'user_id',
    ];

    protected $hidden = [
        'password',
        'aws_secret_key',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
            'aws_secret_key' => 'encrypted',
            'port' => 'integer',
            'prioridad' => 'integer',
            'forzar_remitente' => 'boolean',
            'activo' => 'boolean',
            'es_principal' => 'boolean',
            'es_respaldo' => 'boolean',
            'ultima_prueba_ok' => 'boolean',
            'ultima_prueba_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function () {
            static::limpiarCache();
        });

        static::deleted(function () {
            static::limpiarCache();
        });
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeActivas(Builder $query): Builder
    {
        return $query->where('activo', true);
    }

    public function scopeOrdenPrioridad(Builder $query): Builder
    {
        return $query->orderByDesc('es_principal')
            ->orderBy('prioridad')
            ->orderBy('id');
    }

    /**
     * Catálogo de proveedores y presets SMTP soportados por la plataforma.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function proveedoresCatalogo(): array
    {
        return [
            self::PROVEEDOR_AMAZON_SES => [
                'label' => 'Amazon SES (SMTP / SigV4)',
                'short' => 'Amazon SES',
                'badge_color' => '#D97706',
                'badge_bg' => '#FEF3C7',
                'icon' => 'fa-cloud',
                'default_host' => 'email-smtp.us-east-2.amazonaws.com',
                'default_port' => 587,
                'default_encryption' => 'tls',
                'descripcion' => 'Envío masivo y transaccional de alta reputación por AWS SES con derivación SigV4 automática o credenciales SMTP IAM.',
            ],
            self::PROVEEDOR_HOSTING => [
                'label' => 'Directo del Hosting (cPanel SMTP)',
                'short' => 'Hosting Directo',
                'badge_color' => '#004182',
                'badge_bg' => '#DBEAFE',
                'icon' => 'fa-server',
                'default_host' => 'mail.disajcali.gov.co',
                'default_port' => 465,
                'default_encryption' => 'ssl',
                'descripcion' => 'Salida directa desde el servidor de correo del hosting institucional (puertos 465 SSL o 587 TLS).',
            ],
            self::PROVEEDOR_OFFICE365 => [
                'label' => 'Microsoft Office 365 / Exchange',
                'short' => 'Office 365',
                'badge_color' => '#166534',
                'badge_bg' => '#DCFCE7',
                'icon' => 'fa-windows',
                'default_host' => 'smtp.office365.com',
                'default_port' => 587,
                'default_encryption' => 'tls',
                'descripcion' => 'Envío autenticado con cuenta institucional Microsoft 365 (@cendoj.ramajudicial.gov.co) por STARTTLS puerto 587.',
            ],
            self::PROVEEDOR_CUSTOM => [
                'label' => 'SMTP Personalizado',
                'short' => 'SMTP Custom',
                'badge_color' => '#475569',
                'badge_bg' => '#F1F5F9',
                'icon' => 'fa-envelope-o',
                'default_host' => '',
                'default_port' => 587,
                'default_encryption' => 'tls',
                'descripcion' => 'Servidor SMTP personalizado para cuentas auxiliares o relays dedicados.',
            ],
        ];
    }

    public function getProveedorMetaAttribute(): array
    {
        $catalogo = self::proveedoresCatalogo();

        return $catalogo[$this->proveedor] ?? $catalogo[self::PROVEEDOR_CUSTOM];
    }

    public function getTieneCredencialesAttribute(): bool
    {
        return ! empty($this->obtenerPasswordPlano())
            || ($this->proveedor === self::PROVEEDOR_AMAZON_SES && ! empty($this->obtenerAwsSecretPlano()));
    }

    public function obtenerPasswordPlano(): ?string
    {
        try {
            return $this->password;
        } catch (DecryptException) {
            return null;
        }
    }

    public function obtenerAwsSecretPlano(): ?string
    {
        try {
            return $this->aws_secret_key;
        } catch (DecryptException) {
            return null;
        }
    }

    /**
     * Convierte esta cuenta en la configuración compatible con Laravel MailManager.
     *
     * @return array<string, mixed>
     */
    public function aConfiguracionMailer(): array
    {
        $host = trim((string) $this->host);
        $port = (int) ($this->port ?: 587);
        $encryption = $this->encryption ?: null;
        $username = $this->username ? trim((string) $this->username) : null;
        $password = $this->obtenerPasswordPlano();

        if ($this->proveedor === self::PROVEEDOR_AMAZON_SES || SesSmtpCredentialsResolver::isSesSmtpHost($host)) {
            $awsRegion = $this->aws_region ?: config('services.ses.region', 'us-east-2');
            $awsKey = $this->aws_access_key ?: config('services.ses.key');
            $awsSecret = $this->obtenerAwsSecretPlano() ?: config('services.ses.secret');

            $resolved = SesSmtpCredentialsResolver::resolve(
                $host,
                $username,
                $password,
                $awsKey,
                $awsSecret,
                $awsRegion
            );
            $username = $resolved['username'];
            $password = $resolved['password'];
        }

        $scheme = (strtolower((string) $encryption) === 'ssl' || $port === 465) ? 'smtps' : 'smtp';

        $config = [
            'transport' => 'smtp',
            'host' => $host,
            'port' => $port,
            'encryption' => $encryption,
            'scheme' => $scheme,
            'username' => $username,
            'password' => $password,
            'timeout' => 15,
            'auth_mode' => null,
            'from' => [
                'address' => trim((string) $this->from_address),
                'name' => trim((string) ($this->from_name ?: config('mail.from.name', 'SIRISCALI'))),
            ],
            'force_from' => (bool) $this->forzar_remitente,
            'cuenta_id' => $this->id,
            'cuenta_codigo' => $this->codigo,
            'cuenta_nombre' => $this->nombre,
            'proveedor' => $this->proveedor,
        ];

        if (! empty($this->reply_to_address)) {
            $config['reply_to'] = [
                'address' => trim((string) $this->reply_to_address),
                'name' => trim((string) ($this->from_name ?: config('mail.from.name', 'SIRISCALI'))),
            ];
        }

        return $config;
    }

    /**
     * Marca esta cuenta como la principal activa del sistema.
     */
    public function marcarComoPrincipal(): void
    {
        DB::transaction(function () {
            static::where('id', '!=', $this->id)
                ->where('es_principal', true)
                ->update(['es_principal' => false]);

            $this->es_principal = true;
            $this->activo = true;
            $this->save();
        });

        static::limpiarCache();
    }

    /**
     * Obtiene las cuentas activas ordenadas por prioridad usando caché.
     */
    public static function obtenerActivas(): Collection
    {
        try {
            return Cache::remember(self::CACHE_KEY_ACTIVAS, 3600, function () {
                return static::activas()->ordenPrioridad()->get();
            });
        } catch (\Throwable) {
            return new Collection();
        }
    }

    public static function obtenerPrincipal(): ?self
    {
        $activas = static::obtenerActivas();

        return $activas->firstWhere('es_principal', true) ?? $activas->first();
    }

    public static function limpiarCache(): void
    {
        try {
            Cache::forget(self::CACHE_KEY_ACTIVAS);
        } catch (\Throwable) {
            // No bloquear en entornos sin caché disponible
        }
    }
}

