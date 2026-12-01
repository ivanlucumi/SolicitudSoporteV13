<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotaEscalafon extends Model
{
    protected $table = 'notas_escalafon';

    protected $fillable = [
        'escalafon_registro_id',
        'tipo',
        'notas',
    ];

    public function escalafonRegistro()
    {
        return $this->belongsTo(EscalafonRegistro::class, 'escalafon_registro_id', 'id');
    }
}
