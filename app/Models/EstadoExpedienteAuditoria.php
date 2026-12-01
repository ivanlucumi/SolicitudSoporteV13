<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EstadoExpedienteAuditoria extends Model
{
    use HasFactory;

    protected $table = 'estado_expedientes_auditoria';

    protected $fillable = [
        'expediente_id',
        'radicado',
        'accion',
        'user_id',
        'usuario_nombre',
        'cambios',
        'ip',
        'user_agent',
    ];

    /**
     * Casts de atributos para manejo nativo en Laravel 11/12/13.
     */
    protected function casts(): array
    {
        return [
            'cambios'    => 'array',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    /**
     * Expediente relacionado con esta entrada de auditoría.
     */
    public function expediente(): BelongsTo
    {
        return $this->belongsTo(EstadoExpediente::class, 'expediente_id');
    }

    /**
     * Usuario que ejecutó la acción auditada.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}

