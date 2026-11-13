<?php

namespace App\Services\Mail;

use App\Models\CuentaCorreo;
use Illuminate\Mail\Mailer;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mailer\Transport\Smtp\Stream\SocketStream;

/**
 * Orquestador centralizado para envío multi-cuenta y multi-proveedor
 * (Amazon SES, Hosting Directo y Microsoft Office 365) con conmutación por respaldo.
 */
class MultiAccountMailService
{
    /**
     * Sincroniza en memoria de configuración (`mail.mailers.*`) todas las cuentas activas en BD.
     */
    public function syncConfiguredMailers(bool $overrideTestingDefault = false): void
    {
        try {
            if (! Schema::hasTable('cuentas_correo')) {
                return;
            }
        } catch (\Throwable) {
            return;
        }

        $activas = CuentaCorreo::obtenerActivas();
        if ($activas->isEmpty()) {
            return;
        }

        $principal = null;
        foreach ($activas as $cuenta) {
            $mailerConfig = $cuenta->aConfiguracionMailer();
            Config::set("mail.mailers.{$cuenta->codigo}", $mailerConfig);
            $this->purgeMailerSafely($cuenta->codigo);

            if ($cuenta->es_principal && $principal === null) {
                $principal = $cuenta;
            }
        }

        if ($principal === null) {
            $principal = $activas->first();
        }

        if ($principal) {
            $currentDefault = (string) config('mail.default');
            $isNonDeliveryEnv = in_array($currentDefault, ['array', 'log', 'null'], true);

            if ($overrideTestingDefault || ! $isNonDeliveryEnv) {
                $principalCfg = $principal->aConfiguracionMailer();
                Config::set('mail.default', $principal->codigo);
                Config::set('mail.from.address', $principalCfg['from']['address']);
                Config::set('mail.from.name', $principalCfg['from']['name']);
                $this->purgeMailerSafely($principal->codigo);
            }
        }
    }

    /**
     * Calcula la lista ordenada de canales/cuentas SMTP a intentar para un envío.
     *
     * @return array<int, array{
     *     mailer: string,
     *     cuenta: ?CuentaCorreo,
     *     proveedor: string,
     *     from_address: string,
     *     from_name: string
     * }>
     */
    public function resolveMailerOrder(?string $preferred = null, bool $allowFailover = true): array
    {
        $candidates = [];
        $seen = [];

        $hasDbAccounts = false;
        $activas = collect();
        try {
            if (Schema::hasTable('cuentas_correo')) {
                $activas = CuentaCorreo::obtenerActivas();
                $hasDbAccounts = $activas->isNotEmpty();
            }
        } catch (\Throwable) {
            $hasDbAccounts = false;
        }

        $appendAccount = function (CuentaCorreo $cuenta) use (&$candidates, &$seen): void {
            $cfg = $cuenta->aConfiguracionMailer();
            if (empty($cfg['host']) || isset($seen[$cuenta->codigo])) {
                return;
            }
            $seen[$cuenta->codigo] = true;
            Config::set("mail.mailers.{$cuenta->codigo}", $cfg);

            $candidates[] = [
                'mailer' => $cuenta->codigo,
                'cuenta' => $cuenta,
                'proveedor' => $cuenta->proveedor,
                'from_address' => (string) data_get($cfg, 'from.address', ''),
                'from_name' => (string) data_get($cfg, 'from.name', config('mail.from.name', 'SIRISCALI')),
            ];
        };

        $appendConfigMailer = function (string $mailerName) use (&$candidates, &$seen): void {
            if ($mailerName === '' || isset($seen[$mailerName])) {
                return;
            }
            $cfg = config("mail.mailers.{$mailerName}");
            if (! is_array($cfg) || empty($cfg['transport'])) {
                return;
            }
            if ($cfg['transport'] === 'smtp' && empty($cfg['host'])) {
                return;
            }

            $seen[$mailerName] = true;
            $candidates[] = [
                'mailer' => $mailerName,
                'cuenta' => null,
                'proveedor' => (string) ($cfg['proveedor'] ?? $mailerName),
                'from_address' => (string) data_get($cfg, 'from.address', config('mail.from.address', '')),
                'from_name' => (string) data_get($cfg, 'from.name', config('mail.from.name', 'SIRISCALI')),
            ];
        };

        // 1. Si se indicó una cuenta, código o proveedor explícito
        if ($preferred !== null && trim($preferred) !== '') {
            $pref = trim($preferred);

            if ($hasDbAccounts) {
                $matched = $activas->first(function (CuentaCorreo $c) use ($pref) {
                    return (is_numeric($pref) && (int) $c->id === (int) $pref)
                        || strcasecmp($c->codigo, $pref) === 0
                        || strcasecmp($c->from_address, $pref) === 0;
                });

                if (! $matched) {
                    $matched = $activas->firstWhere('proveedor', $pref);
                }

                if ($matched) {
                    $appendAccount($matched);
                } else {
                    $appendConfigMailer($pref);
                }
            } else {
                $appendConfigMailer($pref);
            }

            if (! $allowFailover && ! empty($candidates)) {
                return $candidates;
            }
        }

        // 2. Principal + cuentas de respaldo desde base de datos
        if ($hasDbAccounts) {
            if ($preferred === null || $allowFailover) {
                $principal = $activas->firstWhere('es_principal', true);
                if ($principal) {
                    $appendAccount($principal);
                }

                if ($allowFailover) {
                    foreach ($activas->where('es_respaldo', true) as $respaldo) {
                        $appendAccount($respaldo);
                    }
                } elseif (empty($candidates) && $activas->isNotEmpty()) {
                    $appendAccount($activas->first());
                }
            }

            if (! empty($candidates)) {
                return $candidates;
            }
        }

        // 3. Fallback sin BD usando config/mail.php
        $defaultMailer = (string) config('mail.default', 'smtp');

        // En pruebas o con drivers no-productivos (array/log/null), no agregar driver fantasma como respaldo de un canal explícito
        if (in_array($defaultMailer, ['array', 'log', 'null'], true)) {
            if (empty($candidates)) {
                $appendConfigMailer($defaultMailer);
            }

            return $candidates;
        }

        $appendConfigMailer($defaultMailer);

        // En pruebas o con drivers personalizados (failing_smtp, etc.), no mezclar con red real de .env
        if (
            ! in_array($defaultMailer, ['smtp', 'amazon_ses', 'hosting', 'office365'], true)
            || (app()->environment('testing') && ($preferred === null || $preferred === ''))
        ) {
            return $candidates;
        }

        if ($allowFailover) {
            foreach (['amazon_ses', 'hosting', 'office365'] as $fallbackName) {
                $cfg = config("mail.mailers.{$fallbackName}");
                if (is_array($cfg) && ! empty($cfg['host']) && ! empty($cfg['username']) && ! empty($cfg['password'])) {
                    $appendConfigMailer($fallbackName);
                }
            }
        }

        return $candidates;
    }

    /**
     * Ejecuta un callback de envío recorriendo la cuenta seleccionada y sus respaldos si aplica.
     *
     * @param  callable(string $mailerName, Mailer|\Illuminate\Contracts\Mail\Mailer $mailer, array $meta): mixed  $senderCallback
     * @return array{ok: bool, mailer: ?string, cuenta_id: ?int, proveedor: ?string, from: ?string, error: ?string, errores: array<string, string>}
     */
    public function sendWithFailover(callable $senderCallback, ?string $preferred = null, bool $allowFailover = true): array
    {
        $candidates = $this->resolveMailerOrder($preferred, $allowFailover);
        $errores = [];

        if (empty($candidates)) {
            return [
                'ok' => false,
                'mailer' => null,
                'cuenta_id' => null,
                'proveedor' => null,
                'from' => null,
                'error' => 'No hay cuentas de correo válidas configuradas para realizar el envío.',
                'errores' => ['config' => 'Sin cuentas activas configuradas'],
            ];
        }

        foreach ($candidates as $meta) {
            $mailerName = $meta['mailer'];

            try {
                if ($meta['cuenta'] instanceof CuentaCorreo) {
                    $currentTransport = config("mail.mailers.{$mailerName}.transport");
                    if ($mailerName === $meta['cuenta']->codigo && ($currentTransport === null || $currentTransport === 'smtp')) {
                        Config::set("mail.mailers.{$mailerName}", $meta['cuenta']->aConfiguracionMailer());
                    }
                    $this->purgeMailerSafely($mailerName);
                }

                $mailerInstance = Mail::mailer($mailerName);
                $senderCallback($mailerName, $mailerInstance, $meta);

                return [
                    'ok' => true,
                    'mailer' => $mailerName,
                    'cuenta_id' => $meta['cuenta']?->id,
                    'proveedor' => $meta['proveedor'],
                    'from' => $meta['from_address'],
                    'error' => null,
                    'errores' => $errores,
                ];
            } catch (\Throwable $e) {
                $cleanMsg = $this->sanitizeExceptionMessage($e->getMessage());
                $errores[$mailerName] = $cleanMsg;

                Log::warning("Fallo de envío por canal [{$mailerName}] ({$meta['proveedor']}): {$cleanMsg}");

                if (! $allowFailover) {
                    break;
                }
            }
        }

        $resumenError = collect($errores)
            ->map(fn ($msg, $canal) => "[{$canal}] {$msg}")
            ->implode(' | ');

        return [
            'ok' => false,
            'mailer' => array_key_last($errores),
            'cuenta_id' => null,
            'proveedor' => null,
            'from' => null,
            'error' => $resumenError,
            'errores' => $errores,
        ];
    }

    /**
     * Verifica la conectividad TCP/TLS y autenticación SMTP (código 235) sin enviar correos.
     *
     * @param  array<string, mixed>  $mailerConfig
     * @return array{ok: bool, message: string, detail: ?string}
     */
    public function testSmtpHandshake(array $mailerConfig): array
    {
        $host = trim((string) ($mailerConfig['host'] ?? ''));
        $port = (int) ($mailerConfig['port'] ?? 587);
        $encryption = strtolower((string) ($mailerConfig['encryption'] ?? ''));
        $username = (string) ($mailerConfig['username'] ?? '');
        $password = (string) ($mailerConfig['password'] ?? '');

        if ($host === '') {
            return [
                'ok' => false,
                'message' => 'El servidor SMTP (Host) no está configurado.',
                'detail' => null,
            ];
        }

        $transport = null;

        try {
            $stream = new SocketStream();
            $stream->setTimeout(8);

            $tls = $encryption === 'ssl' || $port === 465;
            $transport = new EsmtpTransport($host, $port, $tls, null, null, $stream);

            if ($username !== '') {
                $transport->setUsername($username);
            }
            if ($password !== '') {
                $transport->setPassword($password);
            }

            $transport->start();
            $transport->stop();

            return [
                'ok' => true,
                'message' => "Conexión y autenticación SMTP exitosas con {$host}:{$port} (usuario {$username}).",
                'detail' => '235 Authentication successful',
            ];
        } catch (\Throwable $e) {
            if ($transport) {
                try {
                    $transport->stop();
                } catch (\Throwable) {
                    // Ignorar cierre si no conectó
                }
            }

            $raw = $this->sanitizeExceptionMessage($e->getMessage());

            return [
                'ok' => false,
                'message' => $this->humanizeSmtpError($raw, $host),
                'detail' => $raw,
            ];
        }
    }

    /**
     * Envía un correo de prueba directamente usando una cuenta específica (sin failover).
     *
     * @return array{ok: bool, message: string}
     */
    public function sendTestEmail(CuentaCorreo $cuenta, string $destino): array
    {
        $mailerKey = 'test_cuenta_' . $cuenta->id;
        $cfg = $cuenta->aConfiguracionMailer();
        Config::set("mail.mailers.{$mailerKey}", $cfg);
        $this->purgeMailerSafely($mailerKey);

        try {
            Mail::mailer($mailerKey)->raw(
                "Prueba de envío multi-cuenta SIRIS Cali.\n\n"
                . "Cuenta utilizada: {$cuenta->nombre}\n"
                . "Proveedor/Canal: {$cuenta->proveedor_meta['label']}\n"
                . "Servidor SMTP: {$cfg['host']}:{$cfg['port']} (" . ($cfg['encryption'] ?: 'sin cifrado') . ")\n"
                . "Remitente: {$cfg['from']['address']}\n"
                . 'Fecha: ' . now()->format('d/m/Y H:i:s'),
                function ($message) use ($destino, $cfg, $cuenta) {
                    $message->from($cfg['from']['address'], $cfg['from']['name']);
                    $message->to($destino);
                    $message->subject("Prueba SMTP SIRIS - {$cuenta->nombre}");
                }
            );

            $msg = "Correo de prueba enviado correctamente a {$destino} mediante {$cuenta->nombre} ({$cfg['from']['address']}).";
            $cuenta->forceFill([
                'ultima_prueba_ok' => true,
                'ultima_prueba_at' => now(),
                'ultima_prueba_mensaje' => $msg,
            ])->saveQuietly();

            return ['ok' => true, 'message' => $msg];
        } catch (\Throwable $e) {
            $raw = $this->sanitizeExceptionMessage($e->getMessage());
            $human = $this->humanizeSmtpError($raw, (string) $cfg['host']);

            $cuenta->forceFill([
                'ultima_prueba_ok' => false,
                'ultima_prueba_at' => now(),
                'ultima_prueba_mensaje' => $human,
            ])->saveQuietly();

            return ['ok' => false, 'message' => $human];
        } finally {
            $this->purgeMailerSafely($mailerKey);
        }
    }

    /**
     * Importa los perfiles base definidos en `config/mail.php` (.env) hacia `cuentas_correo`.
     *
     * @return array{creadas: int, omitidas: int}
     */
    public function importarCuentasDesdeConfig(bool $soloSiEstaVacia = true): array
    {
        if (! Schema::hasTable('cuentas_correo')) {
            return ['creadas' => 0, 'omitidas' => 0];
        }

        if ($soloSiEstaVacia && CuentaCorreo::count() > 0) {
            return ['creadas' => 0, 'omitidas' => CuentaCorreo::count()];
        }

        $creadas = 0;
        $omitidas = 0;
        $hasPrincipal = CuentaCorreo::where('es_principal', true)->exists();

        $perfiles = [
            [
                'codigo' => 'hosting_amazon_ses',
                'nombre' => 'Hosting Principal vía Amazon SES',
                'proveedor' => CuentaCorreo::PROVEEDOR_AMAZON_SES,
                'cfg' => config('mail.mailers.amazon_ses', []),
                'aws_region' => config('services.ses.region', 'us-east-2'),
                'aws_access_key' => config('services.ses.key'),
                'aws_secret_key' => config('services.ses.secret'),
                'es_principal' => ! $hasPrincipal,
                'es_respaldo' => true,
                'prioridad' => 10,
                'forzar_remitente' => false,
            ],
            [
                'codigo' => 'hosting_directo',
                'nombre' => 'Hosting Directo (cPanel disajcali.gov.co)',
                'proveedor' => CuentaCorreo::PROVEEDOR_HOSTING,
                'cfg' => config('mail.mailers.hosting', []),
                'es_principal' => false,
                'es_respaldo' => true,
                'prioridad' => 20,
                'forzar_remitente' => true,
            ],
            [
                'codigo' => 'office365_institucional',
                'nombre' => 'Microsoft Office 365 (@cendoj)',
                'proveedor' => CuentaCorreo::PROVEEDOR_OFFICE365,
                'cfg' => config('mail.mailers.office365', []),
                'es_principal' => false,
                'es_respaldo' => true,
                'prioridad' => 30,
                'forzar_remitente' => true,
            ],
        ];

        foreach ($perfiles as $perfil) {
            $cfg = is_array($perfil['cfg']) ? $perfil['cfg'] : [];
            $host = trim((string) ($cfg['host'] ?? ''));
            $fromAddress = trim((string) data_get($cfg, 'from.address', ''));

            if ($host === '' || $fromAddress === '' || CuentaCorreo::where('codigo', $perfil['codigo'])->exists()) {
                $omitidas++;
                continue;
            }

            $esPrincipal = (bool) ($perfil['es_principal'] && ! $hasPrincipal);
            if ($esPrincipal) {
                $hasPrincipal = true;
            }

            CuentaCorreo::create([
                'nombre' => $perfil['nombre'],
                'codigo' => $perfil['codigo'],
                'proveedor' => $perfil['proveedor'],
                'host' => $host,
                'port' => (int) ($cfg['port'] ?? 587),
                'encryption' => $cfg['encryption'] ?? 'tls',
                'username' => $cfg['username'] ?? null,
                'password' => $cfg['password'] ?? null,
                'aws_region' => $perfil['aws_region'] ?? null,
                'aws_access_key' => $perfil['aws_access_key'] ?? null,
                'aws_secret_key' => $perfil['aws_secret_key'] ?? null,
                'from_address' => $fromAddress,
                'from_name' => (string) data_get($cfg, 'from.name', config('mail.from.name', 'SIRISCALI')),
                'forzar_remitente' => $perfil['forzar_remitente'],
                'activo' => true,
                'es_principal' => $esPrincipal,
                'es_respaldo' => $perfil['es_respaldo'],
                'prioridad' => $perfil['prioridad'],
            ]);

            $creadas++;
        }

        CuentaCorreo::limpiarCache();
        $this->syncConfiguredMailers();

        return ['creadas' => $creadas, 'omitidas' => $omitidas];
    }

    private function purgeMailerSafely(string $name): void
    {
        try {
            Mail::purge($name);
        } catch (\Throwable) {
            // MailFake en PHPUnit no siempre implementa purge()
        }
    }

    private function sanitizeExceptionMessage(string $message): string
    {
        return trim(str_replace(["\r", "\n"], ' ', $message));
    }

    private function humanizeSmtpError(string $raw, string $host): string
    {
        $lower = strtolower($raw);

        if (str_contains($lower, '5.7.139') || str_contains($lower, '535')) {
            if (str_contains(strtolower($host), 'office365.com')) {
                return 'Office 365 rechazó las credenciales (535). Verifique usuario, contraseña o contraseña de aplicación, y confirme que SMTP AUTH esté habilitado en Exchange para esta cuenta.';
            }
            if (str_contains(strtolower($host), 'amazonaws.com')) {
                return 'Amazon SES rechazó la autenticación SMTP (535). Verifique el Access Key SMTP, Secret Key / región SigV4 correspondiente al endpoint configurado.';
            }

            return "El servidor {$host} rechazó el usuario o contraseña SMTP (código 535). Verifique la clave del buzón en el hosting.";
        }

        if (str_contains($lower, '5.7.60') || str_contains($lower, 'sendasdenied') || str_contains($lower, 'not have permissions to send')) {
            return 'Office 365 bloqueó el remitente (550 5.7.60 SendAsDenied): active "Forzar remitente coincidente" o use como From el correo autenticado de Office 365.';
        }

        if (str_contains($lower, 'timed out') || str_contains($lower, 'could not connect') || str_contains($lower, 'stream_socket_client')) {
            return "No fue posible conectar con {$host} (tiempo de espera agotado o puerto bloqueado por firewall/hosting).";
        }

        return "Error SMTP con {$host}: {$raw}";
    }
}
