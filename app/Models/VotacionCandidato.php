<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotacionCandidato extends Model
{
    use HasFactory;

    protected $table = 'votacion_candidatos';

    protected $fillable = [
        'nombre',
        'propuesta',
        'foto'
    ];

    public function votos()
    {
        return $this->hasMany(VotacionVoto::class, 'candidato_id', 'id');
    }
}
