<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use App\Models\Ciudad;
use Illuminate\Support\Facades\DB;

class Despacho extends Model
{
    //
    //
    protected $table = "despachos";
    protected $primaryKey = 'codigoDespacho';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
    	'codigoDespacho',
    	'nombreDespacho',
    	'sede',
    	'codCiudad',
    	'direccion',
    	'telefono',
    	'correoD',
    	'atencion_virtual',
    	'correo_demanda',
    	'correo_memoriales',
        'extension',
        'circuito',
        'districto',
        'especialidad',
        'jurisdiccion',
        'tipo_despacho',
        'competencia',
        'subespecialidad',
        'orden',
        'transformado',
        'edificio',
    	'piso',
        'estado',
        'creador',
        'modificador',
        'notificacion_ficha_remision'
    						];

    public static function todoDespachos(){
        $despachos = DB::select('select despachos.*,ciudades.nombreCiudad as ciudad from despachos,ciudades where  despachos.codCiudad = ciudades.codigoCiudad ');
        
        return $despachos;
    }

    public static function despachoIndex(){
        $desp = DB::table('despachos')
            ->leftJoin('ciudades', 'despachos.codCiudad', '=', 'ciudades.codigoCiudad')
            ->select('despachos.*', DB::raw("COALESCE(ciudades.nombreCiudad, '') as ciudad"))
            ->whereRaw("(despachos.estado IS NULL OR LOWER(TRIM(despachos.estado)) != 'inactivo')")
            ->orderBy('despachos.nombreDespacho', 'asc')
            ->orderBy('ciudad', 'asc')
            ->get();

        if ($desp != null && count($desp) > 0){
            return $desp;
        } else {
            return collect();
        }
    }
    public static function despachoPresencial($USER){
       // dd($USER);
        $desp = DB::select('select despachos.*, ciudades.nombreCiudad as ciudad from despachos, ciudades where despachos.codCiudad = ciudades.codigoCiudad AND circuito="'.$USER.'" AND tipo="DESPACHO" ORDER BY circuito asc');
     // dd($desp);
         if ($desp!=null){
            return $desp;
        }else{
            return null;
        }
    }
    public static function despachoPresencialD($USER){
       //dd($USER);
        $desp = DB::select('select despachos.*, ciudades.nombreCiudad as ciudad from despachos, ciudades where despachos.codCiudad = ciudades.codigoCiudad AND codigoDespacho="'.$USER.'"');
      //dd($desp);
         if ($desp!=null){
            return $desp;
        }else{
            return null;
        }
    }
    
     public static function asistencia($USER){
       //dd($USER);
        $desp = DB::select('select despachos.codigoDespacho,
        despachos.nombreDespacho,
        despachos.districto,
        despachos.circuito,
        seguimiento_presencialidad.asistencia,
        seguimiento_presencialidad.fecha_registro_asistencia,
        seguimiento_presencialidad.despacho_r, 
        seguimiento_presencialidad.num_funcionarios 
        FROM despachos,seguimiento_presencialidad 
        WHERE seguimiento_presencialidad.codigoDespacho_id = despachos.codigoDespacho and codigo_despacho_r='.$USER);  // and vigencia_solicitud=2025
      //dd($desp);
         if ($desp!=null){
            return $desp;
        }else{
            return null;
        }
    }
    
    public function ciudad()
    {
        return $this->belongsTo(Ciudad::class, 'codCiudad', 'codigoCiudad');
    }

    public function getCiudadNombreAttribute(): ?string
    {
        if ($this->relationLoaded('ciudad') && $this->getRelation('ciudad')) {
            return $this->getRelation('ciudad')->nombreCiudad;
        }
        if ($this->ciudad) {
            return $this->ciudad->nombreCiudad;
        }
        $cod = $this->codCiudad ?: (strlen((string)$this->codigoDespacho) >= 5 ? substr((string)$this->codigoDespacho, 0, 5) : null);
        if ($cod) {
            $c = Ciudad::where('codigoCiudad', $cod)->first();
            return $c ? $c->nombreCiudad : null;
        }
        return null;
    }
    
    
    public function actividades()
    {
        return $this->hasMany(ActividadDespacho::class, 'codigoDespacho', 'codigoDespacho');
    }
    
    public function actividadesDespacho()
    {
        return $this->hasMany(ActividadDespacho::class, 'codigoDespacho', 'codigoDespacho');
    }
    
    public function cargos()
    {
        return $this->hasMany(Cargo::class, 'despacho_judicial_id', 'codigoDespacho');
    }
    
}
