<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licencia extends Model
{
    protected $table = 'licencias';

    protected $fillable = [
        'no_resolucion',
        'fecha',
        'tiempo',
        'tipo_licencia',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'fecha' => 'date',
        'fecha_inicio' => 'date',
        'fecha_fin' => 'date',
    ];

    public function registro()
    {
        return $this->hasOne(EscalafonRegistro::class, 'licencia_id');
    }

    public function registros()
    {
        return $this->hasMany(EscalafonRegistro::class, 'licencia_id');
    }
}
