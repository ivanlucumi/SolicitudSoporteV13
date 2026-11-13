<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RegistroCorreo extends Model
{
    use HasFactory;

    protected $table = 'registro_correos';

    protected $fillable = [
        'ficha_id',
        'cuenta_correo_id',
        'vista',
        'datos_json',
        'destinatario',
        'con_copia',
        'asunto',
        'adjuntos_json',
        'estado',
        'mailer_usado',
        'remitente_usado',
        'intentos',
        'mensaje_error'
    ];

    public function cuentaCorreo(): BelongsTo
    {
        return $this->belongsTo(CuentaCorreo::class, 'cuenta_correo_id');
    }
}
