<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class EstadoExpediente extends Model
{
    use HasFactory;
    protected $table = "estado_expedientes";

    protected $fillable = [
    'id',
    'radicado',
    'ni',
    'cedula_procesado',
    'nombre_procesado',
    'delito',
    'sede',
    'almacenado_en',
    'no_caja',
    'cuadernos',
    'folios',
    'tipo_expediente',
    'fecha_digitalizado',
    'asunto_archivo',
    'fecha_archivo',
    'observaciones',
    'estado',
    'creado_por',
    'expediente_padre_id',
    'fecha_unificacion',
    'unificado_por'
    ];

    protected static function booted()
    {
        static::saved(function () {
            self::limpiarCachesListados();
        });

        static::deleted(function () {
            self::limpiarCachesListados();
        });
    }

    public static function limpiarCachesListados()
    {
        Cache::forget('estado_expedientes_sedes_list');
        Cache::forget('estado_expedientes_empaques_list');
        Cache::forget('estado_expedientes_tipos_list');
        Cache::forget('estado_expedientes_asuntos_list');
        Cache::forget('estado_expedientes_delitos_list');
        Cache::forget('estado_expedientes_cajas_list');
    }

    protected static function rememberListaValida(string $key, \Closure $callback)
    {
        try {
            $cached = Cache::get($key);
            if ($cached instanceof \__PHP_Incomplete_Class || (!is_array($cached) && !empty($cached))) {
                Cache::forget($key);
            }
        } catch (\Throwable $e) {
            Cache::forget($key);
        }
        return Cache::remember($key, 3600, $callback);
    }

    public static function Sedes()
    {
        return self::rememberListaValida('estado_expedientes_sedes_list', function () {
            $sede=['ARCHIVO CENTRAL'=>'ARCHIVO CENTRAL','BRITILANA'=>'BRITILANA','SOTANO TORRE B'=>'SOTANO TORRE B','PISO 3- TORRE B'=>'PISO 3- TORRE B',
            'PISO 5- TORRE B'=>'PISO 5- TORRE B','PISO 2 - TORRE A CSJ'=>'PISO 2 - TORRE A CSJ','OTRO'=>'OTRO','ARCHIVO ESCANEADO'=>'ARCHIVO ESCANEADO'];
            try {
                $dbVals = self::whereNotNull('sede')->where('sede', '!=', '')->distinct()->pluck('sede', 'sede')->toArray();
                $sede = array_merge($sede, $dbVals);
            } catch (\Throwable $e) {}
            ksort($sede);
            return (array) $sede;
        });
    }

    public static function TipoEmpaque()
    {
        return self::rememberListaValida('estado_expedientes_empaques_list', function () {
            $empaque=['CAJA'=>'CAJA','CINTA'=>'CINTA','OTRO'=>'OTRO'];
            try {
                $dbVals = self::whereNotNull('almacenado_en')->where('almacenado_en', '!=', '')->distinct()->pluck('almacenado_en', 'almacenado_en')->toArray();
                $empaque = array_merge($empaque, $dbVals);
            } catch (\Throwable $e) {}
            ksort($empaque);
            return (array) $empaque;
        });
    }

    public static function TipoProceso()
    {
        try {
            Cache::forget('estado_expedientes_tipos_list');
        } catch (\Throwable $e) {}

        return [
            'FÍSICO'  => 'FÍSICO',
            'DIGITAL' => 'DIGITAL',
            'HIBRIDO' => 'HIBRIDO',
        ];
    }

    public static function AsuntoArchivo()
    {
        return self::rememberListaValida('estado_expedientes_asuntos_list', function () {
            $asunto=['PRECLUSIONES'=>'PRECLUSIONES',
            'ABSOLUTORIO'=>'ABSOLUTORIO',
            'ARCHIVO DEFINITIVO'=>'ARCHIVO DEFINITIVO',
            'PAGANDO PENA'=>'PAGANDO PENA',
            'CENTRAL ESCANEADO'=>'CENTRAL ESCANEADO',
            'ACTIVAS'=>'ACTIVAS',
            'EXTINCION DE LA CONDENA' =>'EXTINCION DE LA CONDENA',
            'PENA CUMPLIDA' =>'PENA CUMPLIDA',
            'EXTINCION PENA' =>'EXTINCION PENA',
            'PENA CUMPILDA' =>'PENA CUMPILDA',
            'PRESCRIPCION DE LA PENA'=>'PRESCRIPCION DE LA PENA',
            'ACUMULACION DE PENAS'=>'ACUMULACION DE PENAS',
            'PENDIENTE EXTINCION DE PENA'=>'PENDIENTE EXTINCION DE PENA',
            'EXTINCION POR PRESCRIPCION'=>'EXTINCION POR PRESCRIPCION', 
            'EXTINCION POR MUERTE'=>'EXTINCION POR MUERTE',
            'EXTINCION DE LA PENA POR MUERTE'=>'EXTINCION DE LA PENA POR MUERTE',
            'PRECLUSION POR MUERTE'=>'PRECLUSION POR MUERTE',
            'SENTENCIA ABSOLUTORIA'=>'SENTENCIA ABSOLUTORIA',
            'PRECLUSION POR PRESCRIPCION'=>'PRECLUSION POR PRESCRIPCION', 
            'ABSOLUCION'=>'ABSOLUCION',
            'PRECLUSION POR ATIPICIDAD'=>'PRECLUSION POR ATIPICIDAD',
            'PRECLUSION'=>'PRECLUSION', 
            'EXTINCION DE LA CONDENA POR MUERTE'=>'EXTINCION DE LA CONDENA POR MUERTE',
            'TERMINADO POR ORDEN JUDICIAL'=>'TERMINADO POR ORDEN JUDICIAL',
            'LIBERTAD INMEDIATA'=>'LIBERTAD INMEDIATA',
            'JUZGADO PIERDE COMPETENCIA'=>'JUZGADO PIERDE COMPETENCIA',
            'VENCIMIENTO TERMINOS'=>'VENCIMIENTO TERMINOS'];
            try {
                $dbVals = self::whereNotNull('asunto_archivo')->where('asunto_archivo', '!=', '')->distinct()->pluck('asunto_archivo', 'asunto_archivo')->toArray();
                $asunto = array_merge($asunto, $dbVals);
            } catch (\Throwable $e) {}
            ksort($asunto);
            return (array) $asunto;
        });
    }
    
    public function scopeRadicado($query, $radicado){
        //dd( $cuidad);
        if($radicado){
            $query->where('radicado','LIKE', '%' .$radicado.'%');
        }
    }

    public function scopeProcesado($query, $procesado){
        //dd( $cuidad);
        if($procesado){
            $query->where('cedula_procesado','LIKE', '%' .$procesado.'%');
            //dd( $query);
        }
    }

    public function scopeNombre($query, $nombre){
        //dd( $entidad);
        if($nombre){
            $query->where('nombre_procesado','LIKE', '%' .$nombre.'%' );
            //dd( $query);
        }
    }
    
    public function scopeNi($query, $ni){
        //dd( $entidad);
        if($ni){
            $query->where('ni','LIKE', '%' .$ni.'%');
        }
    }
    public function scopeCaja($query, $caja){
        //dd( $entidad);
        if($caja){
            $query->where('no_caja','LIKE', '%' .$caja.'%');
        }
    }

    public function scopeSede($query, $sede){
        if(!empty($sede)){
            $query->where('sede', 'LIKE', '%' . trim($sede) . '%');
        }
    }

    public function prestamoActivo()
    {
        return $this->hasOne(EstadoExpedientePrestamo::class, 'id_expediente')
                    ->where('estado', 'EN PRESTAMO')
                    ->whereNull('quien_devuelve')
                    ->latest('prestado_a_fecha');
    }

    public function expedientePadre()
    {
        return $this->belongsTo(EstadoExpediente::class, 'expediente_padre_id');
    }

    public function expedientesUnificados()
    {
        return $this->hasMany(EstadoExpediente::class, 'expediente_padre_id');
    }

    public static function Delitos()
    {
        return Cache::remember('estado_expedientes_delitos_list', 3600, function () {
            try {
                $fromDb = self::whereNotNull('delito')
                    ->where('delito', '!=', '')
                    ->distinct()
                    ->orderBy('delito', 'asc')
                    ->pluck('delito', 'delito')
                    ->toArray();
                return (array) $fromDb;
            } catch (\Throwable $e) {
                return [];
            }
        });
    }

    public static function Cajas()
    {
        return Cache::remember('estado_expedientes_cajas_list', 3600, function () {
            try {
                $fromDb = self::whereNotNull('no_caja')
                    ->where('no_caja', '!=', '')
                    ->distinct()
                    ->orderBy('no_caja', 'asc')
                    ->pluck('no_caja', 'no_caja')
                    ->toArray();
                return (array) $fromDb;
            } catch (\Throwable $e) {
                return [];
            }
        });
    }
}
