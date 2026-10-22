<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContrasenaDispositivo extends Model
{
    use HasFactory;

    protected $table = 'contrasenas_dispositivos';

    protected $fillable = [
        'ciudad',
        'edificio',
        'piso',
        'tipo_dispositivo',
        'dispositivo',
        'ip',
        'password',
        'foto',
        'observaciones',
        'user_id',
    ];

    /**
     * Get the attributes that should be cast.
     * La contraseña se cifra automáticamente al guardar y se descifra al acceder en el backend.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'encrypted',
        ];
    }

    /**
     * Usuario que registró o modificó la contraseña.
     */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Accesor para obtener la URL pública de la foto del dispositivo.
     */
    public function getFotoUrlAttribute(): ?string
    {
        if (empty($this->foto)) {
            return null;
        }

        if (filter_var($this->foto, FILTER_VALIDATE_URL)) {
            return $this->foto;
        }

        return asset('img/dispositivos/' . $this->foto);
    }
}
