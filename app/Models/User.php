<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;

use Illuminate\Support\Facades\DB;

use Illuminate\Foundation\Auth\User as Authenticatable;


use Auth;

use App\Notifications\ResetPasswordNotification;

use Illuminate\Support\Facades\Hash;


class User extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $table = 'users';

    /**
     * Resuelve la conexión compartida de autenticación entre Laravel 8.5 y Laravel 13.
     *
     * Si la conexión por defecto (`mysql`) ya apunta a `disajcal_solicitud_soporte`,
     * se mantiene aunque `siris` (`disajcal_sirisver13`) esté definida en config/database.php.
     * Si en cambio `mysql` apunta a `disajcal_sirisver13` y `siris` a `disajcal_solicitud_soporte`,
     * enruta `User` automáticamente hacia `siris`. Permite override explícito vía `AUTH_DB_CONNECTION`.
     */
    public function getConnectionName()
    {
        if ($this->connection !== null) {
            return $this->connection;
        }

        $default = (string) config('database.default');
        if ($default === '' || $default === 'sqlite') {
            return null;
        }

        $explicit = config('auth.providers.users.auth_connection');
        if (is_string($explicit) && $explicit !== '') {
            return $explicit === $default ? null : $explicit;
        }

        $defaultDatabase = config("database.connections.{$default}.database");
        $sirisDatabase = config('database.connections.siris.database');

        if ($defaultDatabase === 'disajcal_solicitud_soporte') {
            return null;
        }

        if ($sirisDatabase === 'disajcal_solicitud_soporte') {
            return 'siris';
        }

        return parent::getConnectionName();
    }
    protected $fillable = [
        'id',
        'cedula',
        'name', 
        'email',
        'password',
        'lastname',
        'email',
        'password',
        'rol',
        'tipo_rol',
        'seccional',
        'cambiopassword',
        'certifico_personal',
        'estado_rol',
        'oficina_reparto',
        'encuesta'
                          ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];
    
    
    public function sendPasswordResetNotification($token)
    {
        $facadeRoot = \Illuminate\Support\Facades\Notification::getFacadeRoot();
        if ($facadeRoot && str_contains(get_class($facadeRoot), 'Fake')) {
            $this->notify(new ResetPasswordNotification($token));

            return;
        }

        /** @var \App\Services\Mail\MultiAccountMailService $mailService */
        $mailService = app(\App\Services\Mail\MultiAccountMailService::class);
        $candidates = $mailService->resolveMailerOrder();

        if (count($candidates) <= 1) {
            $mailerName = $candidates[0]['mailer'] ?? null;
            $this->notify(new ResetPasswordNotification($token, $mailerName));

            return;
        }

        $lastException = null;
        foreach ($candidates as $meta) {
            try {
                $this->notify(new ResetPasswordNotification($token, $meta['mailer']));

                return;
            } catch (\Throwable $e) {
                $lastException = $e;
                \Illuminate\Support\Facades\Log::warning(
                    "Fallo al enviar enlace de restablecimiento por canal [{$meta['mailer']}]: " . $e->getMessage()
                );
            }
        }

        if ($lastException) {
            throw $lastException;
        }
    }
    
    public function getFullNameAttribute()
    {
    return $this->name . ' ' . $this->lastname;
    }

    /**
     * Determina si una cadena ya es un hash válido de Bcrypt o Argon (Laravel 8.5 / Laravel 13).
     */
    public static function isAlreadyHashed(mixed $value): bool
    {
        if (!is_string($value) || strlen($value) < 30) {
            return false;
        }

        // Bcrypt ($2y$, $2a$, $2b$ con 2 dígitos de coste y 53 caracteres de salt+hash = 60 caracteres)
        // Cubre tanto Laravel 8.5 ($2y$10$) como Laravel 13 ($2y$12$)
        if (preg_match('/^\$2[ayb]\$[0-9]{2}\$[A-Za-z0-9\.\/]{53}$/', $value)) {
            return true;
        }

        // Argon2i o Argon2id
        if (str_starts_with($value, '$argon2i$') || str_starts_with($value, '$argon2id$')) {
            return true;
        }

        try {
            if (\Illuminate\Support\Facades\Hash::isHashed($value)) {
                return true;
            }
        } catch (\Throwable $e) {
        }

        $info = password_get_info($value);
        return !empty($info['algo']);
    }

    /**
     * Mutador de contraseña compatible con Laravel 8.5 y Laravel 13.
     * Evita el doble hasheo cuando el framework o un controlador ya envía un Hash::make().
     */
    public function setPasswordAttribute($password)
    {
        if ($password === null || $password === '') {
            return;
        }

        // Si ya viene hasheado (de Laravel 8.5, 13 o por Hash::make), se almacena directo
        if (self::isAlreadyHashed($password)) {
            $this->attributes['password'] = $password;
        } else {
            $this->attributes['password'] = Hash::make($password);
        }
    }

    /**
     * Valida la contraseña del usuario soportando los hashes de Laravel 8.5, Laravel 13 y formatos heredados.
     * Si la contraseña estaba en formato legado (MD5, texto plano, etc.), se actualiza automáticamente al estándar actual.
     */
    public function checkPassword(?string $plainPassword): bool
    {
        if (empty($plainPassword) || empty($this->password)) {
            return false;
        }

        $rawDbPassword = (string) $this->password;
        $trimmedDbPassword = trim($rawDbPassword);

        // 1. Verificación nativa de Hash de Laravel (Bcrypt cost 10 de L8.5, cost 12 de L13, Argon)
        try {
            if (Hash::check($plainPassword, $rawDbPassword) || Hash::check($plainPassword, $trimmedDbPassword)) {
                return true;
            }
        } catch (\Throwable $e) {
            // Continuar con verificación de contingencia si BcryptHasher lanza excepción
        }

        // 2. Verificación nativa de PHP (password_verify)
        try {
            if (password_verify($plainPassword, $rawDbPassword) || password_verify($plainPassword, $trimmedDbPassword)) {
                return true;
            }
        } catch (\Throwable $e) {
        }

        // 3. Compatibilidad con MD5 heredado (32 caracteres hexadecimales, insensible a mayúsculas)
        if (strlen($trimmedDbPassword) === 32 && ctype_xdigit($trimmedDbPassword)) {
            if (hash_equals(strtolower(md5($plainPassword)), strtolower($trimmedDbPassword))) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        // 4. Compatibilidad con SHA1 heredado (40 caracteres hexadecimales, insensible a mayúsculas)
        if (strlen($trimmedDbPassword) === 40 && ctype_xdigit($trimmedDbPassword)) {
            if (hash_equals(strtolower(sha1($plainPassword)), strtolower($trimmedDbPassword))) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        // 5. Compatibilidad con SHA256 heredado (64 caracteres hexadecimales, insensible a mayúsculas)
        if (strlen($trimmedDbPassword) === 64 && ctype_xdigit($trimmedDbPassword)) {
            if (hash_equals(strtolower(hash('sha256', $plainPassword)), strtolower($trimmedDbPassword))) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        // 6. Compatibilidad con contraseñas en texto plano
        if (hash_equals($trimmedDbPassword, (string) $plainPassword) || hash_equals($rawDbPassword, (string) $plainPassword)) {
            $this->password = $plainPassword;
            $this->saveQuietly();
            return true;
        }

        // 7. Compatibilidad con contraseñas codificadas en Base64
        $decoded = base64_decode($trimmedDbPassword, true);
        if ($decoded !== false && base64_encode($decoded) === $trimmedDbPassword) {
            if (hash_equals($decoded, (string) $plainPassword)) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        return false;
    }
    
     /*  public function Ciudad()
    {
       return $this->belongsTo(Ciudad::class,'sala_id');
    }*/
    


     public static function todoUsers(){
        $users = (new static())->getConnection()->select('select users.*,rols.rol as rol from users,rols where users.rol = rols.id');
        return $users;
    }

    public static function comprobarAdministrador($id){
        $comprobar = (new static())->getConnection()->select('select * from users where id = ? and rol = 1', [$id]);

        return !empty($comprobar);
    }
    
    /*public function despachosAsignados()
    {
        
        return Despacho::whereIn('circuito', ['CALI', 'BUGA']);
    }*/
    
    public function despachosAsignados()
    {
        // Circuitos asignados al usuario (pueden venir de la BD)
        //$circuitos = $this->getCircuitosAsignados();
        
        $circuitosRaw =  auth()->user()->circuito_asignado;

        $circuitos = collect(
            is_array($circuitosRaw) ? $circuitosRaw : explode(',', (string) $circuitosRaw)
        )
            ->map(function ($item) {
                return trim($item);
            })
            ->filter()
            ->unique()
            ->values()
            ->all();
            
        if($circuitos){
           return Despacho::query()
            ->when(!empty($circuitos), function ($query) use ($circuitos) {
                $query->whereIn('circuito', $circuitos);
            })
            //->where('tipo', 'DESPACHO')
            ->whereRaw("(estado IS NULL OR LOWER(TRIM(estado)) != 'Inactivo')")
            ->where('nombreDespacho', 'NOT LIKE', '%LABORAL%')
            ->where('nombreDespacho', 'NOT LIKE', '%ADMINISTRATIVO%')
            ->orderBy('nombreDespacho'); 
        }else{
            return Despacho::query()
            ->when(!empty($circuitos), function ($query) use ($circuitos) {
                $query->whereIn('circuito', $circuitos);
            })
            ->where('tipo', 'DESPACHO111')
            ->where('nombreDespacho', 'NOT LIKE', '%LABORAL%')
            ->where('nombreDespacho', 'NOT LIKE', '%ADMINISTRATIVO%')
            ->orderBy('nombreDespacho');
        }
        
       
        
        
    }

    /**
     * Obtiene los circuitos asignados al usuario
     * 
     * @return array
     */
    protected function getCircuitosAsignados()
    {
        return ['PALMIRA11']; // Puede venir de $this->circuitos o relación  'PALMIRA'
    }
    
    
    /**
     * Obtiene las seccionales asignadas al usuario como un array.
     * El campo 'seccional' en la BD puede venir como "CALI, PALMIRA".
     * 
     * @return array
     */
    public function getSeccionales()
    {
        if (empty($this->seccional)) {
            return [];
        }

        return array_map('trim', explode(',', $this->seccional));
    }

}
