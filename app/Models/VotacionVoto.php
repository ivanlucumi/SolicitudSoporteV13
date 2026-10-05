<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VotacionVoto extends Model
{
    use HasFactory;

    protected $table = 'votacion_votos';

    protected $fillable = [
        'cedulaE',
        'candidato_id'
    ];

    public function candidato()
    {
        return $this->belongsTo(VotacionCandidato::class, 'candidato_id', 'id');
    }
}
