<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Posesion extends Model
{
    protected $table = 'posesiones';

    protected $fillable = [
        'tipo_nombramiento',
        'tipo_acto_adtivo',
        'no_acto_adtivo',
        'fecha_acto_administrativo',
        'fecha_posesion',
    ];

    protected $casts = [
        'fecha_acto_administrativo' => 'date',
        'fecha_posesion' => 'date',
    ];

    public function registro()
    {
        return $this->hasOne(EscalafonRegistro::class, 'posesion_id');
    }

    public function registros()
    {
        return $this->hasMany(EscalafonRegistro::class, 'posesion_id');
    }
}
