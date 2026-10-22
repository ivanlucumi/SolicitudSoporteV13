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
        $this->notify(new ResetPasswordNotification($token));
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

        // 1. Verificación nativa de Hash de Laravel (Bcrypt cost 10 de L8.5, cost 12 de L13, Argon)
        try {
            if (Hash::check($plainPassword, $this->password)) {
                return true;
            }
        } catch (\Throwable $e) {
            // Continuar con verificación de contingencia
        }

        // 2. Verificación nativa de PHP (password_verify)
        try {
            if (password_verify($plainPassword, $this->password)) {
                return true;
            }
        } catch (\Throwable $e) {
        }

        // 3. Compatibilidad con MD5 heredado (32 caracteres hexadecimales)
        if (strlen($this->password) === 32 && ctype_xdigit($this->password)) {
            if (hash_equals(md5($plainPassword), $this->password)) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        // 4. Compatibilidad con SHA1 heredado (40 caracteres hexadecimales)
        if (strlen($this->password) === 40 && ctype_xdigit($this->password)) {
            if (hash_equals(sha1($plainPassword), $this->password)) {
                $this->password = $plainPassword;
                $this->saveQuietly();
                return true;
            }
        }

        // 5. Compatibilidad con contraseñas en texto plano
        if (hash_equals((string) $this->password, (string) $plainPassword)) {
            $this->password = $plainPassword;
            $this->saveQuietly();
            return true;
        }

        return false;
    }
    
     /*  public function Ciudad()
    {
       return $this->belongsTo(Ciudad::class,'sala_id');
    }*/
    


     public static function todoUsers(){
        $users = DB::select('select users.*,rols.rol as rol from users,rols where users.rol = rols.id');
        return $users;
    }

    public static function comprobarAdministrador($id){
        $comprobar = DB::select('select * from users where id ='.$id.' and rol = 1');

        if($comprobar != null){
            return true;
        }else{
            return false;
        }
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
