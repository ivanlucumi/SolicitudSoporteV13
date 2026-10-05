<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HistorialImportacion extends Model
{
    use HasFactory;

    protected $table = 'historial_importaciones';

    protected $fillable = [
        'nombre_archivo',
        'estado',
        'total_filas',
        'insertados',
        'omitidos',
        'fallas',
        'ruta_reporte',
        'user_id',
        'mensaje_error'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
