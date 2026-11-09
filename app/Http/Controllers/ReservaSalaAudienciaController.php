<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ReservaSalaAudiencia;
use App\Models\Ubicacion;
use App\Models\SalaAudiencia;
use App\Models\Despacho;
use App\Models\Edificio;


use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use DateTime;
use Illuminate\Support\Facades\DB;


class ReservaSalaAudienciaController extends Controller
{
   public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('adminSalas');
    }
    
    
    public function index()
    {
    
   // $ciudad=
       $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
       
       return view('reservaSalas.Index',compact('Ubicaciones')); 
    }
    
    public function Salas($sala){
        
       /* $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
        //dd($Ubicaciones);
        $ubicacion =Ubicacion::where('id',$sala)->first();
        
        $edificio =Edificio::where('id',$ubicacion->edificio_id)->first();
        
        $salas = SalaAudiencia::where('ubicacion_id',$sala)
        //->where('estado',1)
        ->get();
        
       return view('reservaSalas.Salas',compact('salas','Ubicaciones','ubicacion','edificio'));*/
       
        $fechaActual = Carbon::today();

        // Todas las ubicaciones
        $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
    
        // Buscar la ubicación por ID
        $ubicacion = Ubicacion::findOrFail($sala);
    
        // Buscar el edificio relacionado
        $edificio = Edificio::find($ubicacion->edificio_id);
    
        // Obtener las salas asociadas a la ubicación
        $salas = SalaAudiencia::where('ubicacion_id', $sala)
        ->where('estado',1)
        ->get();
    
        // Agrupar y contar reservas por sala a partir de hoy
        $reservasPorSala = ReservaSalaAudiencia::query()
            ->selectRaw('sala_id, count(*) as total_reservas')
            ->whereIn('sala_id', $salas->pluck('id'))
            ->whereDate('fecha_inicio', '>=', $fechaActual)
            ->groupBy('sala_id')
            ->pluck('total_reservas', 'sala_id');
    
        // Añadir el total de reservas a cada sala
        $salas->transform(function ($salaItem) use ($reservasPorSala) {
            $salaItem->total_reservas = $reservasPorSala[$salaItem->id] ?? 0;
            return $salaItem;
        });

    return view('reservaSalas.Salas', compact('salas', 'Ubicaciones', 'ubicacion', 'edificio'));

       
       
    }  
    
    
    public function ReservasAll()
    {
       $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
        
        $reserva= true;
        
       return view('reservaSalas.Index',compact('reserva','Ubicaciones')); 
    }
    
    
    
    public function ReservarSalas(Request $request,$sala){
        
        
        
        if( auth()->user()->email == "correoofjcali@cendoj.ramajudicial.gov.co"){
          // $despachos = Despacho::pluck('nombreDespacho','codigoDespacho'); 
        }else{
          // $despachos = Despacho::where('codCiudad', auth()->user()->sede_ciudad)->pluck('nombreDespacho','codigoDespacho'); 
        }
        $despachos = Despacho::pluck('nombreDespacho','codigoDespacho');
        
        $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
        $reserva= true;
        $salon = $sala;
        
        $nombre = SalaAudiencia::where('id',intval($sala))->first();
        
        $ubicacion =Ubicacion::where('id',$nombre->ubicacion_id)->first();
        //dd($ubicacion,$nombre);
        
        $edificio =Edificio::where('id',$ubicacion->edificio_id)->first();
        
        //dd($nombre,$salon,$ubicacion,$edificio);
        
        
        //dd(intval($sala),$nombre);
       return view('reservaSalas.Reserva',compact('salon','reserva','Ubicaciones','nombre','despachos','ubicacion','edificio')); 
        
    }
    
    
    
    public function Eventos($sala){
        $data = ReservaSalaAudiencia::fullcalendarSala($sala);
	    //dd($data);
	     return response()->json($data);
        
    }
    
    public function ReservasSalas(){
        $data = ReservaSalaAudiencia::Reservas();
	    //dd($data);
	     return response()->json($data);
        
    }
    
    public function store(Request $request)
    {
        $this->validate($request, [
            'despacho_id' => 'required',
            'radicacion'=> 'required|numeric|digits:23',
            'nombre_fiscal' => 'required',
            'nombre_indiciado' => 'required',
            'fechaI' => 'required|date',
            'horaI' => 'required',
            'fechaF' => 'required|date',            
            'horaF' => 'required|max:150',
            'sala_id' => 'required'
        ]);

        if ($request->ajax()) {
            $verificacion = ReservaSalaAudiencia::verificar(
                $request['fechaI'],
                $request['fechaF'],
                $request['horaI'],
                $request['horaF'],
                $request['sala_id']
            );

            if (!is_null($verificacion)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'El horario seleccionado no está disponible en esta sala.'
                ], 422);
            }

            $despacho = Despacho::where('codigoDespacho', $request['despacho_id'])->first();

            $reserva = ReservaSalaAudiencia::create([
                'radicacion' => $request['radicacion'],
                'despacho_id' => $request['despacho_id'],
                'correo_despacho' => $despacho ? $despacho->correoD : null,
                'despacho' => $despacho ? $despacho->nombreDespacho : $request['despacho_id'],
                'nombre_fiscal' => $request['nombre_fiscal'],
                'nombre_indiciado' => $request['nombre_indiciado'],
                'fecha_inicio' => $request['fechaI'],
                'hora_inicio' => $request['horaI'],
                'fecha_fin' => $request['fechaF'],
                'hora_fin' => $request['horaF'],
                'sala_id' => $request['sala_id'],
                'description' => $request['description'],	  	
                'editable' => true,
                'user_id' => auth()->user()->id,
                'color' => '#004182',
                'reservado' => true
            ]);

            $sala = SalaAudiencia::where('id', $reserva->sala_id)->first();

            $reservas = [
                'radicacion' => $reserva->radicacion,
                'despacho_id' => $reserva->despacho_id,
                'correo_despacho' => $reserva->correo_despacho,
                'despacho' => $reserva->despacho,
                'nombre_fiscal' => $reserva->nombre_fiscal,
                'nombre_indiciado' => $reserva->nombre_indiciado,
                'fecha_inicio' => $reserva->fecha_inicio,
                'hora_inicio' => $reserva->hora_inicio,
                'fecha_fin' => $reserva->fecha_fin,
                'hora_fin' => $reserva->hora_fin,
                'sala_id' => $reserva->sala_id,
                'description' => $reserva->description,
                'sala_nombre' => $sala ? $sala->sala_nombre : '',
            ];

            $data = json_decode(json_encode($reservas), true);

            if (ltrim(auth()->user()->email) == 'correoofjcali@cendoj.ramajudicial.gov.co') {
                $reparto = 'rsaofjudicialcali@cendoj.ramajudicial.gov.co';
            } else {
                $reparto = ltrim(auth()->user()->email);  
            }

            $despachoCorreo = ltrim($reserva->correo_despacho ?? '');

            if (!empty($despachoCorreo)) {
                app()->terminating(function () use ($data, $reserva, $reparto, $despachoCorreo) {
                    try {
                        Mail::send('emails.ReservaSalas', $data, function ($message) use ($reserva, $reparto, $despachoCorreo) {
                            $message->from('informacion@disajcali.gov.co', 'SISTEMA DE REGISTRO DE REQUERIMIENTO INFORMÁTICOS – DISAJ CALI');
                            $message->to($despachoCorreo);
                            if (!empty($reparto)) {
                                $message->cc($reparto);
                            }
                            $message->subject('ASIGNACION SALA PARA AUDIENCIA: ' . $reserva->despacho);
                        });
                    } catch (\Throwable $e) {
                        \Illuminate\Support\Facades\Log::warning('Error enviando correo de reserva: ' . $e->getMessage());
                    }
                });
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Reserva realizada correctamente!'
            ]);
        }

        return "Reserva realizada correctamente!";
    }

    public function ReservasHoy()
    {
        $eventos = ReservaSalaAudiencia::ReservasHoy();
        $Ubicaciones = ReservaSalaAudiencia::ubicaciones();
        return view('reservaSalas.ReservasDia', compact('Ubicaciones', 'eventos')); 
    }

    public function publico()
    {
        $eventos = ReservaSalaAudiencia::ReservasHoy();
        return view('reservaSalas.ReservasPublico', compact('eventos')); 
    }

    public function update(Request $request, ReservaSalaAudiencia $reservaSalaAudiencia)
    {
        //
    }

    public function ReservarSalasEliminar(Request $request)
    {
        $reserva = ReservaSalaAudiencia::findOrFail($request->id);

        if (!(auth()->user()->id == $reserva->user_id || in_array((string) auth()->user()->rol, ['1', '21'], true))) {
            if ($request->ajax()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No tiene permisos para eliminar esta reserva.'
                ], 403);
            }
            return abort(403, 'No tiene permisos para eliminar esta reserva.');
        }

        if (ltrim(auth()->user()->email) == 'correoofjcali@cendoj.ramajudicial.gov.co') {
            $reparto = 'rsaofjudicialcali@cendoj.ramajudicial.gov.co';
        } else {
            $reparto = ltrim(auth()->user()->email);  
        }

        $despachoCorreo = ltrim($reserva->correo_despacho ?? '');
        $sala = SalaAudiencia::where('id', $reserva->sala_id)->first();

        $reservaData = [
            'radicacion' => $reserva->radicacion,
            'despacho_id' => $reserva->despacho_id,
            'correo_despacho' => $reserva->correo_despacho,
            'despacho' => $reserva->despacho,
            'nombre_fiscal' => $reserva->nombre_fiscal,
            'nombre_indiciado' => $reserva->nombre_indiciado,
            'fecha_inicio' => $reserva->fecha_inicio,
            'hora_inicio' => $reserva->hora_inicio,
            'fecha_fin' => $reserva->fecha_fin,
            'hora_fin' => $reserva->hora_fin,
            'sala_id' => $reserva->sala_id,
            'description' => $reserva->description,
            'sala_nombre' => $sala ? $sala->sala_nombre : '',
        ];
        $data = json_decode(json_encode($reservaData), true);

        $reserva->delete();

        if (!empty($despachoCorreo)) {
            app()->terminating(function () use ($data, $reparto, $despachoCorreo) {
                try {
                    Mail::send('emails.EliminacionReservaSala', $data, function ($message) use ($reparto, $despachoCorreo) {
                        $message->from('informacion@disajcali.gov.co', 'SISTEMA DE REGISTRO DE REQUERIMIENTO INFORMÁTICOS – DISAJ CALI');
                        $message->to($despachoCorreo);
                        if (!empty($reparto)) {
                            $message->cc($reparto);
                        }
                        $message->subject('ELIMINACION DE RESERVA DE AUDIENCIA: ' . $despachoCorreo);
                    });
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::warning('Error enviando correo de eliminación: ' . $e->getMessage());
                }
            });
        }

        if ($request->ajax()) {
            return response()->json([
                'status' => 'success',
                'message' => 'Reserva eliminada correctamente!'
            ]);
        }

        return "Reserva eliminada correctamente!";
    }
}
