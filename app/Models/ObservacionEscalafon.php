<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObservacionEscalafon extends Model
{
    protected $table = 'observaciones_escalafon';

    protected $fillable = [
        'escalafon_registro_id',
        'tipo',
        'observaciones',
    ];

    public function escalafonRegistro()
    {
        return $this->belongsTo(EscalafonRegistro::class, 'escalafon_registro_id', 'id');
    }
}
