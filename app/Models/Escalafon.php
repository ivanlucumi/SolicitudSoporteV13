<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Escalafon extends Model
{
    protected $table = 'escalafon';

    protected $fillable = [
        'novedad',
        'tipo_acto',
        'numero_acto',
        'fecha_acto',
        'entidad',
        'convocatoria',
        'estado_actual',
    ];

    protected $casts = [
        'fecha_acto' => 'date',
    ];

    public function registros()
    {
        return $this->hasMany(EscalafonRegistro::class, 'escalafon_id');
    }
}
