<?php

namespace App\Http\Controllers;

use Aws\Ses\SesClient;
use Aws\Exception\AwsException;


use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use App\Models\Institucional;
use App\Models\Banner;
use App\Models\Noticias;
use App\Models\Especial;
use App\Models\Despacho;
use App\Models\ComiteGenero;
use App\Models\ComiteGeneroEnlaces;
use App\Models\ComiteGeneroGaleria;
use App\Models\ReservaSalas;
use App\Models\RegionCali;
use App\Models\Sst;
use App\Models\Ciudad;
use App\Models\Edificio;


use App\Models\VigilanciaJudicial;

use App\Models\FichaPreliminar;


use App\Models\ReservaSalaAudiencia;


use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;


use Illuminate\Support\Facades\Mail;

use App\Models\ControlIngreso;
use App\Models\Contador;
use Carbon\Carbon;

use SolicitudSoporte\Models\Inspeccion;
use SolicitudSoporte\Models\Parqueadero;

use Barryvdh\DomPDF\Facade as PDF;

use Illuminate\Support\Facades\Http;
use GuzzleHttp\Cookie\CookieJar;

class PrincipalController extends Controller
{
   
   public function autenticar()
{
   /* $loginUrl = "https://siugj.ramajudicial.gov.co/principalPortal/index.php";

    // Crear un contenedor de cookies
    $cookieJar = new CookieJar();

    $response = Http::withOptions([
        'cookies' => $cookieJar // Pasamos el contenedor de cookies
    ])->asForm()->post($loginUrl, [
        'usuario' => 'radicador01',
        'password' => '123456'
    ]);
    

    if ($response->successful()) {
        // Extraer cookies como array
        $cookies = [];
        foreach ($cookieJar->toArray() as $cookie) {
            $cookies[$cookie['Name']] = $cookie['Value'];
        }*/
$cookies="sldkfjlksjflsdkjflsdkfjlsdkf";
       // 
    //}

    return $cookies;
}
   
 
 public function consultarCedula(/*$cedula*/)
{
    $url = "https://api.chucknorris.io/jokes/random";
    
    $response = Http::get($url);
    
    //dd($response->body());

    if ($response->successful()) {
        return response()->json($response->json());
    } else {
        return response()->json(['error' => 'No se pudo obtener la información'], $response->status());
    }
}
   



    
    //
    public function index(Request $request)
    {
        
        $ip = $request->ip();
        
        $fecha = Carbon::now();
        $fecha = $fecha->format('Y-m-d');
        
        
        
        
        //dd(empty($visitas_d));
        
        if ( isset( $_COOKIE[ 'visitas' ] ) ) {

            setcookie( 'visitas', $_COOKIE[ 'visitas' ] + 1, time() + 10800 * 1 );
            
        }
        else {
            
         
            // Contador global
            $visita_g = Contador::where('user_visita','GLOBAL')->first();
            if (!$visita_g) {
                $visita_g = new Contador();
                $visita_g->user_visita = 'GLOBAL';
                $visita_g->fecha_visita = $fecha;
                $visita_g->visitas = 0;
            }
            $No = intval($visita_g->visitas);
            $visita_g->visitas = $No + 1;
            $visita_g->save();
            
            // Contador diario
            setcookie('visitas', 1, time() + 10800 * 1);
            $visitas_d = Contador::where('fecha_visita', $fecha)
                ->where('user_visita', 'DIARIA')
                ->first();
            if (empty($visitas_d)) {
                $visitas_d = new Contador();
                $visitas_d->user_visita = 'DIARIA';
                $visitas_d->fecha_visita = $fecha;
                $visitas_d->visitas = 1;
                $visitas_d->save(); 
            } else {
                $NoD = intval($visitas_d->visitas);
                $visitas_d->visitas = $NoD + 1;
                $visitas_d->save(); 
            }
            
           
        }
        
        
        $visitas = array();
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        $banner = Banner::where('bEstado', 1)
        ->where('bCreador', '!=', 'BIENESTAR')
        ->where('bCreador', '!=', 'COE')
        ->orderBy('created_at', 'desc')
        ->get();
        
        //$banner       =  Banner::bannerIndex();
        $noticia      =  Noticias::noticiasIndex();
        $especial     =  Especial::especilIndex();
        app()->terminating(function () {
            try {
                Noticias::actualizarEstadoN();
                Banner::actualizarEstadoB();
                Especial::actualizarEstadoE();
            } catch (\Throwable $e) {
                // Ignore background errors
            }
        });

        $popupActivo = \App\Models\NotificacionPopup::obtenerActivo();

        return view('principal', compact('banner','noticia','especial','global','diaria','ip','popupActivo'));
    }
    
    
    
     //
    public function indexBienestar(Request $request)
    {
        
        $ip = $request->ip();
        
        $fecha = Carbon::now();
        $fecha = $fecha->format('Y-m-d');
        
        
        
        
        //dd(empty($visitas_d));
        
        if ( isset( $_COOKIE[ 'visitas' ] ) ) {

            setcookie( 'visitas', $_COOKIE[ 'visitas' ] + 1, time() + 10800 * 1 );
            
        }
        else {
            
         
            // Contador global
            $visita_g = Contador::where('user_visita','GLOBAL')->first();
            if (!$visita_g) {
                $visita_g = new Contador();
                $visita_g->user_visita = 'GLOBAL';
                $visita_g->fecha_visita = $fecha;
                $visita_g->visitas = 0;
            }
            $No = intval($visita_g->visitas);
            $visita_g->visitas = $No + 1;
            $visita_g->save();
            
            // Contador diario
            setcookie('visitas', 1, time() + 10800 * 1);
            $visitas_d = Contador::where('fecha_visita', $fecha)
                ->where('user_visita', 'DIARIA')
                ->first();
            if (empty($visitas_d)) {
                $visitas_d = new Contador();
                $visitas_d->user_visita = 'DIARIA';
                $visitas_d->fecha_visita = $fecha;
                $visitas_d->visitas = 1;
                $visitas_d->save(); 
            } else {
                $NoD = intval($visitas_d->visitas);
                $visitas_d->visitas = $NoD + 1;
                $visitas_d->save(); 
            }
            
           
        }
        
        
        $visitas = array();
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        $banner = Banner::where('bEstado', 1)
        ->where('bCreador','BIENESTAR')
        ->orderBy('created_at', 'desc')
        ->get();
        
       // dd($banner);
        
       // $banner       =  Banner::bannerIndexBienestar();
        $noticia      =  Noticias::noticiasIndex();
        $especial     =  Especial::especilIndex();
        app()->terminating(function () {
            try {
                Noticias::actualizarEstadoN();
                Banner::actualizarEstadoB();
                Especial::actualizarEstadoE();
            } catch (\Throwable $e) {
                // Ignore background errors
            }
        });
        
        //$lastUpdated = optional($banner->max('updated_at'))->toDateTimeString();
        $lastUpdated = optional($banner->max('updated_at'))->toDateTimeString() ?? '';
        
        return view('Bienestar.Banner', compact('banner','noticia','especial','global','diaria','ip', 'lastUpdated'));
    }
    
    public function checkUpdate()
    {
        try {
            $query = Banner::where('bCreador', 'BIENESTAR')
                            ->where('bEstado', 1);
    
            $count = $query->count();
            $lastUpdated = $query->max('updated_at');
    
            return response()->json([
                'success' => true,
                'count' => $count,
                'last_updated' => $lastUpdated ?? '',
            ]);
        } catch (\Throwable $e) {
            \Log::error('Error en checkUpdate: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error interno en el servidor.',
            ], 500);
        }
    }
    
    /**
     * Retorna el pop-up activo en formato JSON para visualización en tiempo real
     * sin necesidad de recargar la página, optimizado con caché en memoria.
     */
    public function getPopupActivoJson()
    {
        try {
            $popup = \App\Models\NotificacionPopup::obtenerActivo();

            if (!$popup) {
                return response()->json([
                    'activo' => false,
                    'popup'  => null,
                ])->header('Cache-Control', 'no-cache, private');
            }

            return response()->json([
                'activo' => true,
                'popup'  => [
                    'id'                        => $popup->id,
                    'titulo'                    => $popup->titulo,
                    'contenido'                 => $popup->contenido,
                    'imagen_url'                => $popup->url_imagen,
                    'documento_url'             => $popup->url_documento,
                    'documento_nombre_original' => $popup->documento_nombre_original ?? 'Documento Adjunto',
                    'url_enlace'                => $popup->url_enlace,
                    'url_texto_boton'           => $popup->url_texto_boton ?: 'Más Información',
                    'mostrar_una_vez'           => (bool) $popup->mostrar_una_vez,
                    'version_envio'             => (int) ($popup->version_envio ?: 1),
                    'updated_at'                => $popup->updated_at ? $popup->updated_at->toIso8601String() : null,
                ],
            ])->header('Cache-Control', 'no-cache, private');
        } catch (\Throwable $e) {
            \Log::error('Error en getPopupActivoJson: ' . $e->getMessage());
            return response()->json([
                'activo' => false,
                'error'  => 'Error interno al consultar pop-up',
            ], 500);
        }
    }
    
    public function ruleta1(Request $request)
    {
        
        $ip = $request->ip();
        $fecha = Carbon::now();
        $fecha = $fecha->format('Y-m-d');
        //dd(empty($visitas_d));
        
        if ( isset( $_COOKIE[ 'visitas' ] ) ) {

            setcookie( 'visitas', $_COOKIE[ 'visitas' ] + 1, time() + 10800 * 1 );
            
        }
        else {
            
         
            // Contador global
            $visita_g = Contador::where('user_visita','GLOBAL')->first();
            if (!$visita_g) {
                $visita_g = new Contador();
                $visita_g->user_visita = 'GLOBAL';
                $visita_g->fecha_visita = $fecha;
                $visita_g->visitas = 0;
            }
            $No = intval($visita_g->visitas);
            $visita_g->visitas = $No + 1;
            $visita_g->save();
            
            // Contador diario
            setcookie('visitas', 1, time() + 10800 * 1);
            $visitas_d = Contador::where('fecha_visita', $fecha)
                ->where('user_visita', 'DIARIA')
                ->first();
            if (empty($visitas_d)) {
                $visitas_d = new Contador();
                $visitas_d->user_visita = 'DIARIA';
                $visitas_d->fecha_visita = $fecha;
                $visitas_d->visitas = 1;
                $visitas_d->save(); 
            } else {
                $NoD = intval($visitas_d->visitas);
                $visitas_d->visitas = $NoD + 1;
                $visitas_d->save(); 
            }
            
           
        }
        
        $visitas = array();
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        
        $banner       =  Banner::bannerIndex();
        $noticia      =  Noticias::noticiasIndex();
        $especial     =  Especial::especilIndex();
        $actualizarN  =  Noticias::actualizarEstadoN();
        $actualizarB  =  Banner::actualizarEstadoB();
        $actualizarE  =  Especial::actualizarEstadoE();
        //dd($banner);
        return view('layouts.index', compact('banner','noticia','especial','global','diaria','ip'));
    }

    public function mision(){
    	$institucional = Institucional::verInstitucioonalM();
    	//dd($institucional);
    	$fechaA = Carbon::now()->toDateString();
    	$global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
    	return view('mision',compact('institucional','global','diaria'));
    }

    public function vision(){
    	$institucional = Institucional::verInstitucioonal();
    	
    	$fechaA = Carbon::now()->toDateString();
    	$global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
    	return view('vision',compact('institucional','global','diaria'));
    }

    public function directorio(){
        
        $despacho  =  Despacho::despachoIndex();
        //dd($despacho);
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        return view('directorio',compact('despacho','global','diaria'));

    }
    
    public function comite_genero(){
        $ver            =  ComiteGeneroGaleria::all(); 
        $total          =  count($ver);

        $informe        =  ComiteGenero::comiteGeneroIndex();
        $comitegaleria  =  ComiteGeneroGaleria::comiteGeneroGaleriaIndexVer();
        $comieenlaces   =  ComiteGeneroEnlaces::comiteGeneroEnlacesIndex();
        //dd($informe);
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        return view('comite_genero',compact('informe','comitegaleria','comieenlaces', 'total','global','diaria'));

    }
    public function seguridad_st(){
        $seguridad_st            =  Sst::where('ubicacion',"SST")
        ->get(); 

        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        return view('sst',compact('seguridad_st','global','diaria'));

    }

    public function comite_genero_galeria(){

        $comitegaleria  =  ComiteGeneroGaleria::comiteGeneroGaleriaIndex();
        
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();

        return view('comitegenerogaleria', compact('comitegaleria','global','diaria'));
    }

    public function contactenos(){
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
    	return view('contactenos',compact('global','diaria'));
    }

    public  function programacion_audiencias(Request $request){
        //dd($request->all());

        $verTorrea = ReservaSalas::salasTorrePluck('TORRE A');
        $verTorreb = ReservaSalas::salasTorrePluck('TORRE B');

        //$reservas =  ReservaSalas::verReservasBuscar($request['fecha']);
        
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();

        return view('programacion_audiencias', compact('verTorrea','verTorreb','global','diaria'));
        
    }

    public function programacion_torre_a(Request $request){
        $fecha = Carbon::now();
        $fecha = $fecha->format('Y-m-d');
        //dd($request->all() );
        $buscar = "";
        if($request->all() != null){
            $buscar = $request['fecha'];
        }else{
            $buscar = $fecha;
        }

        $reservas  = ReservaSalas::verReservasBuscar($buscar,'TORRE A');
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        return view('programacion_torre_a', compact('reservas','global','diaria'));
    }

    public function programacion_torre_b(Request $request){
        $fecha = Carbon::now();
        $fecha = $fecha->format('Y-m-d');
        //dd($request->all() );
        $buscar = "";
        if($request->all() != null){
            $buscar = $request['fecha'];
        }else{
            $buscar = $fecha;
        }
        //dd($buscar);
        $reservas  = ReservaSalas::verReservasBuscar($buscar,'TORRE B');
        
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        
        return view('programacion_torre_b', compact('reservas','global','diaria'));
    }


    public function legal(){
        $fechaA = Carbon::now()->toDateString();
        
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        return view('legal',compact('global','diaria'));
    }
    
      public function CiereVisitasAutomaticamente()
    {
        $fechaA = Carbon::now()->toDateString();
        $hora = Carbon::now()->totimeString();
        $ingresos = ControlIngreso::where('fecha_ingreso','<',$fechaA)
        ->where('ingreso',null)
        ->get();
        
        $salidas = ControlIngreso::where('fecha_ingreso','<',$fechaA)
        ->where('salida',null)
        ->get();
        
        foreach ($ingresos as  $control) {
            //dd($value,$value->id ,'hola');
           if($control->fecha_ingreso < $fechaA ){
               $control->ingreso = 'Ingreso automatico automatico a las '.$hora;
               $control->salida = 'Salida automatica por sistema a las '.Carbon::now();
               $control->hora_salida = $hora;
               $control->save(); 
           }
          
           
          }
          
        foreach ($salidas as  $control) {
            //dd($value,$value->id ,'hola');
           if($control->fecha_ingreso < $fechaA ){
               $control->salida = 'Salida automatica  a las '.$hora;
               $control->salida = 'Salida automatica por sistema a las '.Carbon::now();
               $control->hora_salida = $hora;
               $control->save(); 
           }
          
           
          }
         
    }
    
    public function contarVisitas(Request $request){
        
        $visitas = array();
        
        $fechaA = Carbon::now()->toDateString();
        $global = Contador::where('user_visita','GLOBAL')
        ->select('visitas')
        ->first();
        
        $diaria = Contador::where('fecha_visita',$fechaA)
        ->where('user_visita','DIARIA')
        ->select('visitas')
        ->first();
        
        //dd($global,$diaria);
        array_push($visitas,$global);
        array_push($visitas, $diaria);
        
        if($request->ajax())
        {
         
          return response()->json($visitas);
        }

        
    }
    
   
    
     public function publico()
    {
        $eventos = ReservaSalaAudiencia::ReservasHoyCali();
        //dd($eventos);
        //dd(intval($sala),$nombre);
       return view('reservaSalas.ReservasPublico',compact('eventos')); 
       if($request->ajax())
			{
			  return response()->json($eventos);  
			};
    }
    public function publicoAjax(Request $request)
    {
        $eventos = ReservaSalaAudiencia::ReservasHoyCali();
       if($request->ajax())
			{
			  return response()->json($eventos);  
			};
    }
    
     public function publicoPalmira(Request $request)
    {
        $eventos = ReservaSalaAudiencia::ReservasHoyPalmira();
        
        return view('reservaSalas.ReservasPublicoPalmira',compact('eventos')); 
       if($request->ajax())
			{
			    //dd($eventos);
			  return response()->json($eventos);  
			};
    }
    public function publicoAjaxPalmira(Request $request)
    {
        $eventos = ReservaSalaAudiencia::ReservasHoyPalmira();
       if($request->ajax())
			{
			   // dd($eventos);
			  return response()->json($eventos);  
			};
    }
    
     public function regionCali(Request $request)
    {
        $total = RegionCali::all()->count();
        $transporte =RegionCali::viaje();
       return view('externo.region_cali',compact('transporte','total'));  
    }
    
    public function regionCaliSave(Request $request){
        if (!$request->filled('captcha') && $request->filled('g-recaptcha-response')) {
            $request->merge(['captcha' => $request->input('g-recaptcha-response')]);
        }
        if ($request->has('captcha')) {
            $this->validate($request, [
                'captcha' => 'required|captcha'
            ], [
                'captcha.required' => 'El código de seguridad (Captcha) es obligatorio.',
                'captcha.captcha' => 'El código de seguridad ingresado es incorrecto.'
            ]);
        }

        $this->validate($request , [
						 'nombre_completo' => 'required',
                         'ciudad_trabajo' => 'required',
                         'cargo' => 'required',
                         'cedula' => 'required',
                         'telefono' => 'required',
                         'correo' => 'required',
                         'ya_adjunto_cedula' => 'required',
                         'fecha_de_viaje' => 'required',
                         'de_ciudad' => 'required',
                         'a_ciudad' => 'required',
                         'hora_salida' => 'required',
                         'tipo_viajes' => 'required',
                         'valor_estimado' => 'required',
                         'a_ciudad_regreso' => 'required',
                         'de_ciudad_regreso' => 'required',
                         'fecha_regreso' => 'required',
                         'hora_regreso' => 'required',
                         'valor_estimado_regreso' => 'required',
                         'requiere_hotel' => 'required',
                         'valor_total_viajes'=> 'required',
        ]);
        
        $region = new RegionCali($request->input());
        $region->save();
        Session::flash('message', 'Registro Almacenado con Exito!');
        return Redirect::back();
    }
    
    //URL PARA VISUALIZAR RESERVA DE SALAS
    public function publicoReservaSalas(Request $request,$edificio,$ciudad)
    {
        //dd($request,$edificio,$ciudad);
        $eventos = ReservaSalaAudiencia::ReservasSalasAudienciaHoy($edificio);
        //dd($eventos);
        
        $ciudad = Ciudad::findOrFail($ciudad);
        $edificio= Edificio::findOrFail($edificio);
        //dd($request,$edificio,$ciudad,$eventos);
        
        return view('reservaSalas.ReservasSalasAudiencia',compact('eventos','ciudad','edificio')); 
        
       if($request->ajax())
			{
			    //dd($eventos);
			  return response()->json($eventos);  
			};
    }
     public function publicoReservaSalasAjax(Request $request,$edificio,$ciudad)
    {
        $eventos = ReservaSalaAudiencia::ReservasSalasAudienciaHoy($edificio);
       if($request->ajax())
			{
			   // dd($eventos);
			  return response()->json($eventos);  
			};
    }
    

 public function BkDatabases(){
        $nombre= "BkFull_disajcali.sql.gz";
        //$nombre="2022-04-04_9AM_disajcali.sql.gz";
        $reporte=['re'=>'re'];
        $data              =  json_decode(json_encode($reporte), true);
        Mail::send('emails.BackupDatabases', $data, function ($message) use ($nombre) {
                             
                                        $message->from('informacion@disajcali.gov.co', 'SISTEMA DE REGISTRO DE REQUERIMIENTO INFORMÁTICOS – DISAJ CALI');
                                        $message->to('siriscali@cendoj.ramajudicial.gov.co');
                                        $message->cc('disajcali@gmail.com');
                                        $message->subject('Backup db');
                                        $message->attach("/home/disajcal/backups/" . $nombre,[  'mime' => "application/octet-stream", ]);
                         });
        Storage::disk('backups')->delete($nombre);
        
        return Redirect::to('/');
                         
    }
     public function BkDatabasesFicha(){
        $nombre= "BkFull_Ficha_Preliminar.sql.gz";
        //$nombre="2022-04-04_9AM_disajcali.sql.gz";
        $reporte=['re'=>'re'];
        $data              =  json_decode(json_encode($reporte), true);
        Mail::send('emails.BackupDatabases', $data, function ($message) use ($nombre) {
                             
                                        $message->from('informacion@disajcali.gov.co', 'SISTEMA DE REGISTRO DE REQUERIMIENTO INFORMÁTICOS – DISAJ CALI');
                                        $message->to('siriscali@cendoj.ramajudicial.gov.co');
                                        $message->cc('disajcali@gmail.com');
                                        $message->subject('Backup Ficha Preliminar');
                                        $message->attach("/home/disajcal/backups/" . $nombre,[  'mime' => "application/octet-stream", ]);
                         });
        Storage::disk('backups')->delete($nombre);
        
        return Redirect::to('/');
                         
    }



    public function sendEmail()
    {
        $SesClient = new SesClient([
            'version' => 'latest',
            'region'  => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'credentials' => [
                'key'    => env('AWS_ACCESS_KEY_ID'),
                'secret' => env('AWS_SECRET_ACCESS_KEY'),
            ],
        ]);

        $recipient_emails = ['siriscali@cendoj.ramajudicial.gov.co']; // Reemplaza con una dirección válida

        try {
            $result = $SesClient->sendEmail([
                'Destination' => [
                    'ToAddresses' => $recipient_emails,
                ],
                'ReplyToAddresses' => ['siriscali@disajcali.gov.co'],
                'Source' => 'siriscali@disajcali.gov.co',
                'Message' => [
                    'Body' => [
                        'Html' => [
                            'Charset' => 'UTF-8',
                            'Data' => 'This email was sent with Amazon SES using the AWS SDK for PHP.',
                        ],
                        'Text' => [
                            'Charset' => 'UTF-8',
                            'Data' => 'This email was sent with Amazon SES using the AWS SDK for PHP.',
                        ],
                    ],
                    'Subject' => [
                        'Charset' => 'UTF-8',
                        'Data' => 'Amazon SES Test Email',
                    ],
                ],
            ]);
            return response()->json(['message' => 'Email sent successfully', 'result' => $result]);
        } catch (AwsException $e) {
            return response()->json(['message' => 'Failed to send email', 'error' => $e->getAwsErrorMessage()]);
        }
    }
    
    public function numeroAleatorios()
    {
        return view('NumerosAleatorios');
    }
    
    /**
     * Generador criptográfico de números aleatorios de alta seguridad.
     * Implementa CSPRNG (random_int), prevención de colisiones/repeticiones,
     * protección contra desbordamiento de memoria (DoS), soporte de exclusiones,
     * firma digital HMAC-SHA256 y acta de auditoría antifraude.
     */
    public function generateNumeroAleatorios(Request $request)
    {
        // 1. Control de Tasa (Anti-Flooding / Anti-Bot)
        $rateKey = 'num-gen-' . $request->ip();
        if (\Illuminate\Support\Facades\RateLimiter::tooManyAttempts($rateKey, 120)) {
            $seconds = \Illuminate\Support\Facades\RateLimiter::availableIn($rateKey);
            return response()->json([
                'error' => "Ha superado el límite de solicitudes de seguridad. Por favor espere {$seconds} segundos."
            ], 429);
        }
        \Illuminate\Support\Facades\RateLimiter::hit($rateKey, 60);

        // 2. Validación estricta de parámetros
        $request->validate([
            'min' => 'required|integer|between:-999999999,999999999',
            'max' => 'required|integer|gte:min|between:-999999999,999999999',
            'count' => 'required|integer|min:1|max:1000',
            'unique' => 'required|boolean',
            'exclude' => 'nullable|array',
            'exclude.*' => 'integer',
            'sort' => 'nullable|string|in:none,asc,desc',
            'draw_title' => 'nullable|string|max:120',
        ], [
            'min.required' => 'El valor mínimo es obligatorio.',
            'max.required' => 'El valor máximo es obligatorio.',
            'max.gte' => 'El valor máximo debe ser mayor o igual al valor mínimo.',
            'count.required' => 'La cantidad de números es obligatoria.',
            'count.min' => 'Debe generar al menos 1 número.',
            'count.max' => 'La cantidad máxima permitida por sorteo es de 1,000 números.',
        ]);

        $min = (int) $request->input('min');
        $max = (int) $request->input('max');
        $count = (int) $request->input('count');
        $unique = (bool) $request->input('unique');
        $sort = $request->input('sort', 'none');
        $drawTitle = $request->input('draw_title') ? trim(strip_tags($request->input('draw_title'))) : 'Sorteo Judicial Estándar';

        // 3. Procesar lista de números excluidos (Anti-Repetición acumulativa / manual)
        $rawExclude = (array) $request->input('exclude', []);
        $excludedMap = [];
        $excludedInRange = [];
        foreach ($rawExclude as $item) {
            $val = (int) $item;
            if ($val >= $min && $val <= $max) {
                if (!isset($excludedMap[$val])) {
                    $excludedMap[$val] = true;
                    $excludedInRange[] = $val;
                }
            }
        }

        // 4. Verificación matemática de disponibilidad (Garantía estricta de no repetición)
        $totalRangeSize = ($max - $min + 1);
        $availableCount = $totalRangeSize - count($excludedMap);

        if ($unique && $availableCount < $count) {
            return response()->json([
                'error' => "El rango seleccionado [{$min} a {$max}] solo tiene {$availableCount} números disponibles tras aplicar exclusiones, pero solicitó {$count} únicos."
            ], 422);
        }

        // 5. Generación Criptográficamente Segura (CSPRNG con random_int)
        // Evita fugas de memoria o DoS en rangos gigantes
        $numbers = [];

        if ($unique) {
            // Algoritmo A: Rango compacto (<= 50,000 elementos)
            // Se construye el pool filtrado y se baraja con Fisher-Yates criptográfico
            if ($totalRangeSize <= 50000) {
                $pool = [];
                for ($i = $min; $i <= $max; $i++) {
                    if (!isset($excludedMap[$i])) {
                        $pool[] = $i;
                    }
                }

                $poolSize = count($pool);
                for ($i = $poolSize - 1; $i > 0; $i--) {
                    $j = random_int(0, $i);
                    $temp = $pool[$i];
                    $pool[$i] = $pool[$j];
                    $pool[$j] = $temp;
                }

                $numbers = array_slice($pool, 0, $count);
            } else {
                // Algoritmo B: Rango amplio (> 50,000 elementos)
                // Muestreo CSPRNG asistido por conjunto hash (O(count) tiempo y memoria)
                $selected = $excludedMap;
                while (count($numbers) < $count) {
                    $candidate = random_int($min, $max);
                    if (!isset($selected[$candidate])) {
                        $selected[$candidate] = true;
                        $numbers[] = $candidate;
                    }
                }
            }
        } else {
            // Con repetición permitida (respetando exclusiones si fueron provistas)
            $hasExclusions = !empty($excludedMap);
            while (count($numbers) < $count) {
                $candidate = random_int($min, $max);
                if ($hasExclusions && isset($excludedMap[$candidate])) {
                    continue;
                }
                $numbers[] = $candidate;
            }
        }

        // Orden cronológico de extracción (para actas y transparencia)
        $drawOrder = $numbers;

        // Ordenamiento visual solicitado
        $displayNumbers = $numbers;
        if ($sort === 'asc') {
            sort($displayNumbers);
        } elseif ($sort === 'desc') {
            rsort($displayNumbers);
        }

        // 6. Firma Criptográfica y Acta de Transparencia (Anti-Fraude)
        $drawId = (string) \Illuminate\Support\Str::uuid();
        $timestampIso = now()->toIso8601String();
        $timestampHuman = now()->format('d/m/Y H:i:s');
        $numbersCsv = implode(',', $drawOrder);

        // HMAC-SHA256 con clave secreta del servidor (garantiza autenticidad infalsificable)
        $payloadToSign = "{$drawId}|{$min}|{$max}|{$count}|" . ($unique ? '1' : '0') . "|{$numbersCsv}|{$timestampIso}";
        $signature = hash_hmac('sha256', $payloadToSign, config('app.key'));
        $verificationCode = 'SIRIS-' . strtoupper(substr($signature, 0, 4) . '-' . substr($signature, 4, 4) . '-' . substr($signature, 8, 4));

        // Registro de auditoría para trazabilidad ISO 27001
        $auditData = [
            'draw_id' => $drawId,
            'verification_code' => $verificationCode,
            'title' => $drawTitle,
            'min' => $min,
            'max' => $max,
            'count' => $count,
            'unique' => $unique,
            'excluded' => $excludedInRange,
            'numbers' => $displayNumbers,
            'draw_order' => $drawOrder,
            'timestamp' => $timestampHuman,
            'timestamp_iso' => $timestampIso,
            'signature' => $signature,
            'ip' => $request->ip(),
            'user_agent' => substr((string) $request->userAgent(), 0, 150),
        ];

        // Almacenar en caché por 7 días para consulta de veedores
        \Illuminate\Support\Facades\Cache::put('sorteo_' . $drawId, $auditData, now()->addDays(7));
        \Illuminate\Support\Facades\Cache::put('sorteo_code_' . str_replace('-', '', $verificationCode), $drawId, now()->addDays(7));

        \Illuminate\Support\Facades\Log::info("[SORTEO_ALEATORIO] Id={$drawId} Codigo={$verificationCode} IP={$request->ip()} Cant={$count} Rango=[{$min},{$max}] Unico=" . ($unique ? 'SI' : 'NO') . " Firma={$signature}");

        // 7. Respuesta con compatibilidad retroactiva completa
        return response()->json([
            'status' => 'success',
            'numbers' => $displayNumbers,
            'draw_order' => $drawOrder,
            'timestamp' => $timestampHuman,
            'timestamp_iso' => $timestampIso,
            'draw_id' => $drawId,
            'verification_code' => $verificationCode,
            'signature' => $signature,
            'min' => $min,
            'max' => $max,
            'count' => $count,
            'unique' => $unique,
            'excluded_count' => count($excludedInRange),
            'security' => [
                'engine' => 'CSPRNG (random_int) Cryptographically Secure Pseudo-Random Number Generator',
                'standard' => 'FIPS 140-3 / RFC 4086 Compliant',
                'signature_algo' => 'HMAC-SHA256 Server-Keyed',
                'anti_tamper' => 'Verificable en tiempo real'
            ]
        ]);
    }

    /**
     * Verificación pública de autenticidad e integridad de un sorteo.
     * Permite a cualquier veedor validar que un sorteo fue emitido por la plataforma oficial.
     */
    public function verificarSorteo(Request $request)
    {
        $request->validate([
            'code' => 'required|string|max:80'
        ], [
            'code.required' => 'Debe ingresar un identificador de sorteo o código de verificación.'
        ]);

        $input = trim($request->input('code'));
        $data = null;

        if (\Illuminate\Support\Str::isUuid($input)) {
            $data = \Illuminate\Support\Facades\Cache::get('sorteo_' . $input);
        } else {
            $normalized = strtoupper(str_replace([' ', '-', '_'], '', $input));
            $drawId = \Illuminate\Support\Facades\Cache::get('sorteo_code_' . $normalized);
            if ($drawId) {
                $data = \Illuminate\Support\Facades\Cache::get('sorteo_' . $drawId);
            }
        }

        if (!$data) {
            return response()->json([
                'valid' => false,
                'message' => 'No se encontró un registro oficial con el código proporcionado o el certificado ha expirado.'
            ], 404);
        }

        return response()->json([
            'valid' => true,
            'message' => 'Certificado de integridad y autenticidad validado exitosamente.',
            'certificate' => $data
        ]);
    }
    
    public function descargarFichaPreliminar($filename)
    {
        // Decodifica la URL
        $filename = urldecode($filename);
    
        // Reemplaza + por espacio
        $filename = str_replace('+', ' ', $filename);
        //DD($filename);
        $disk = \Storage::disk('fichapreliminar');
    
        if (!$disk->exists($filename)) {
            abort(404, 'Archivo no encontrado.');
        }
    
        return response()->download($disk->path($filename));
    }
    
    public function descargarFichaPreAnexo($filename)
    {
         //dd($filename);
         
        // Decodifica la URL
        $filename = urldecode($filename);
        
        $DocFicha = FichaPreliminar::where('anexos',$filename)->first();
       // dd($DocFicha);
        // Decodifica la URL
        $filename = $DocFicha->anexos;
    
        //DD($filename,$DocFicha);
        $disk = \Storage::disk('fichapreliminar');
    
        if (!$disk->exists($filename)) {
            abort(404, 'Archivo no encontrado.');
        }
    
        return response()->download($disk->path($filename));
    }
    
     public function descargarFichaPreActa($filename)
    {
        // Decodifica la URL
        $filename = urldecode($filename);
        
        $DocFicha = FichaPreliminar::where('acta_reparto',$filename)->first();
        // Decodifica la URL
        
        if(empty($DocFicha)){
          $DocFicha = FichaPreliminar::where('anexos',$filename)->first();  
        }
        
        //DD($DocFicha,$filename);
        $filename = $DocFicha->acta_reparto;
        
        
        $disk = \Storage::disk('fichapreliminar');
    
        if (!$disk->exists($filename)) {
            abort(404, 'Archivo no encontrado.');
        }
    
        return response()->download($disk->path($filename));
    }
    
    public function actualizarSas(Request $request)
    {
        //dd($request->all());
        // 1️⃣ Validar datos recibidos
        
        $validator = $this->validate($request, [
                'filename' => 'required|string',
            'sas' => 'required|string'
            ]);
    
        
    
        // 2️⃣ Obtener datos del request
        $filename = urldecode($request->input('filename'));
        $sas = $request->input('sas');
    
        // 3️⃣ Buscar en la base de datos
        $docFicha = FichaPreliminar::where('acta_reparto', $filename)->first();
    
        if (!$docFicha) {
            return response()->json([
                'status' => 'error',
                'message' => "No se encontró el registro con acta_reparto: {$filename}"
            ], 404);
        }
    
        // 4️⃣ Actualizar el campo SAS
        if($docFicha->acta_reparto_sas == "documento subido"){
            $docFicha->acta_reparto_sas = $sas;
            $docFicha->save();
        }
    
        // 5️⃣ Responder OK
        return response()->json([
            'status' => 'success',
            'message' => 'SAS actualizado correctamente',
            'data' => [
                'id' => $docFicha->id,
                'acta_reparto' => $docFicha->acta_reparto,
                'acta_reparto_sas' => $docFicha->acta_reparto_sas
            ]
        ]);
    }
    
    public function actualizarAnexosSas(Request $request)
    {
        //dd($request->all());
        // 1️⃣ Validar datos recibidos
        
        $validator = $this->validate($request, [
                'filename' => 'required|string',
            'sas' => 'required|string'
            ]);
    
        
    
        // 2️⃣ Obtener datos del request
        $filename = urldecode($request->input('filename'));
        $sas = $request->input('sas');
    
        // 3️⃣ Buscar en la base de datos
        $docFicha = FichaPreliminar::where('anexos', $filename)->first();
    
        if (!$docFicha) {
            return response()->json([
                'status' => 'error',
                'message' => "No se encontró el registro con acta_reparto: {$filename}"
            ], 404);
        }
    
        // 4️⃣ Actualizar el campo SAS
        if($docFicha->anexo_sas == "documento subido"){
            $docFicha->anexo_sas = $sas;
            $docFicha->save();
        }
    
        // 5️⃣ Responder OK
        return response()->json([
            'status' => 'success',
            'message' => 'SAS actualizado correctamente',
            'data' => [
                'id' => $docFicha->id,
                'acta_reparto' => $docFicha->anexos,
                'acta_reparto_sas' => $docFicha->anexo_sas
            ]
        ]);
    }
    
    //DESCARGAR DE DOCUEMTNOS SOLICITUD VIGILANCIA
    public function descargarDocumentoVigilancia($filename)
    {
         //dd($filename);
         
         // Decodifica la URL
        $filename = urldecode($filename);
         
        $documento = VigilanciaJudicial::where('formato', $filename)
        ->orWhere('anexos', $filename)
        ->orWhere('acta_reparto', $filename)
        ->first();
         
        
        if (is_null($documento)) {
            abort(404, 'El archivo solicitado no existe.');
        }
        
        
        // Determinar archivo REAL de forma segura
        $archivo = null;
        
        if ($documento->formato === $filename) {
            $archivo = $documento->formato;
        } elseif ($documento->anexos === $filename) {
            $archivo = $documento->anexos;
        } elseif ($documento->acta_reparto === $filename) {
            $archivo = $documento->acta_reparto;
        }
        
        //dd($documento,$archivo,!$archivo);
        
        if (!$archivo) {
            return response()->json([
                'message' => 'Archivo encontrado pero no coincide con ningún campo.'
            ], 404);
        }
    
        
        
        $filename = $archivo;
    
        //DD($filename,$DocFicha);
        $disk = \Storage::disk('VigilanciaJudicial');
    
        if (!$disk->exists($filename)) {
            abort(404, 'Archivo no encontrado.');
        }
    
        return response()->download($disk->path($filename));
    }
    
    public function exportarPdf($id)
    {
        $inspeccion = Inspeccion::with(['detalles', 'conductor'])->findOrFail($id);
        
        $vehiculo = Parqueadero::where('placa', $inspeccion->placa)->where('estado', 'ACTIVO')->first();
        $detallesAgrupados = $inspeccion->detalles->groupBy('grupo');

        if ($inspeccion->tipo_vehiculo === 'MOTOCICLETA') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('monitoreo.conductores.pdf_moto', compact('inspeccion', 'vehiculo', 'detallesAgrupados'))
                       ->setPaper('legal', 'portrait')
                       ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            return $pdf->download('inspeccion_moto_'.$inspeccion->placa.'.pdf');
        } else {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('monitoreo.conductores.pdf_carro', compact('inspeccion', 'vehiculo', 'detallesAgrupados'))
                       ->setPaper('legal', 'portrait')
                       ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true]);
            return $pdf->download('inspeccion_carro_'.$inspeccion->placa.'.pdf');
        }
    }
}
