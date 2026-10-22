<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IngresoOficinaJudicialExpediente extends Model
{
    protected $table = 'ingreso_britilana_expedientes';

    protected $fillable = [
        'solicitud_id',
        'item',
        'radicacion',
        'demandado',
        'demandante',
        'bodega',
        'caja_numero',
        'fecha_archivo',
        'entregado',
        'observaciones',
    ];

    protected $casts = [
        'fecha_archivo' => 'date',
    ];

    public function solicitud()
    {
        return $this->belongsTo(IngresoOficinaJudicialSolicitud::class, 'solicitud_id');
    }
}
