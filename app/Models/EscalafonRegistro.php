<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EscalafonRegistro extends Model
{
    protected $table = 'escalafon_registros';

    protected $fillable = [
        'cargo_id',
        'persona_propietario_id',
        'persona_provisional_id',
        'escalafon_id',
        'posesion_id',
        'licencia_id',
        'fecha_posesion_provisional',
        'act_csjvac',
        'estado_actual',
        'reporte_lista',
        'observaciones',
        'comentarios',
        'estado',
    ];

    protected $casts = [
        'fecha_posesion_provisional' => 'date',
    ];

    public function cargo()
    {
        return $this->belongsTo(Cargo::class, 'cargo_id');
    }

    public function propietario()
    {
        return $this->belongsTo(Empleado::class, 'persona_propietario_id', 'id');
    }

    public function propietarioPorCedula()
    {
        return $this->belongsTo(Empleado::class, 'persona_propietario_id', 'cedulaE');
    }

    public function getPropietarioEfectivoAttribute()
    {
        return $this->propietario ?? $this->propietarioPorCedula;
    }

    public function provisional()
    {
        return $this->belongsTo(Empleado::class, 'persona_provisional_id', 'id');
    }

    public function provisionalPorCedula()
    {
        return $this->belongsTo(Empleado::class, 'persona_provisional_id', 'cedulaE');
    }

    public function getProvisionalEfectivoAttribute()
    {
        return $this->provisional ?? $this->provisionalPorCedula;
    }

    public function escalafon()
    {
        return $this->belongsTo(Escalafon::class, 'escalafon_id');
    }

    public function posesion()
    {
        return $this->belongsTo(Posesion::class, 'posesion_id');
    }

    public function licencia()
    {
        return $this->belongsTo(Licencia::class, 'licencia_id');
    }

    public function notas()
    {
        return $this->hasMany(NotaEscalafon::class, 'escalafon_registro_id');
    }

    public function observacionesRel()
    {
        return $this->hasMany(ObservacionEscalafon::class, 'escalafon_registro_id');
    }

    // Helper: tiene propietario Y provisional
    public function tienePropiedadYProvisionalidad(): bool
    {
        return !is_null($this->persona_propietario_id) && !is_null($this->persona_provisional_id);
    }
}
