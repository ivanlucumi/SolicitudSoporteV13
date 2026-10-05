<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

use App\Models\EstadoExpediente;
use App\Models\EstadoExpedientePrestamo;
use App\Models\Despacho;

use App\Imports\BestdocImports;
use App\Imports\ExpedienteImport;
use Excel;


class EstadoExpedienteController extends Controller
{
    public function __construct(){
        $this->middleware('auth');

    }

    public function prestamos(Request $request)
    {
        //dd($request->all());
        
         if(!empty($request->radicado) || !empty($request->nombre)){
            $expedientes = EstadoExpediente::where('estado','EN PRESTAMO');
            
            $expedientes->where(function($q) use ($request) {
                if(!empty($request->radicado)){
                    // Se usa like para permitir búsquedas parciales
                    $q->where('radicado', 'like', '%'.$request->radicado.'%');
                    $q->orWhere('ni', 'like', '%'.$request->radicado.'%'); // Buscar radicado en NI también
                }
                if(!empty($request->nombre)){
                    $q->orWhere('nombre_procesado', 'like', '%'.$request->nombre.'%');
                }
            });
            
            $expedientes = $expedientes->select('id')->get();
            
            $prestamos = EstadoExpedientePrestamo::whereIn('id_expediente',$expedientes->toArray())
           ->where('estado',"EN PRESTAMO")
           ->where('quien_devuelve',NULL)
            ->orderby('fecha_devolucion','DESC')
            ->get();
            
        }else{
          $prestamos = EstadoExpedientePrestamo::where('quien_devuelve',NULL)
          ->where('estado',"EN PRESTAMO")
            ->orderby('fecha_devolucion','DESC')
            ->paginate(1000);
        }
        
        
        if (!\Illuminate\Support\Facades\Schema::hasColumn('estado_expedientes_prestamo', 'fecha_esperada_devolucion')) {
            \Illuminate\Support\Facades\Schema::table('estado_expedientes_prestamo', function (\Illuminate\Database\Schema\Blueprint $table) {
                $table->date('fecha_esperada_devolucion')->nullable()->after('fecha_devolucion');
            });
        }

        $despachos = Despacho::where(function($query) {
            $query->whereNull('estado')
                  ->orWhereRaw("LOWER(TRIM(estado)) != 'inactivo'");
        })->orderby('nombreDespacho','ASC')->pluck('nombreDespacho','codigoDespacho');
        
        return view('Expedientes.prestamos',compact('prestamos','despachos'));
    }


    public function consulta(Request $request,$id)
    {
        //dd($id);
        $expediente = EstadoExpedientePrestamo::where('estado','EN PRESTAMO')
        ->where('quien_devuelve',NULL)
        ->orderby('prestado_a_fecha','DESC')
        ->where('id',$id)->with('Expediente')->get();
        //dd($expediente);
        if($request->ajax())
        {
          return response()->json($expediente);
        }
    }
    
    public function consultaExpediente(Request $request,$id)
    {
        //dd($id);
        $expediente = EstadoExpediente::where('estado','DISPONIBLE')
        ->where('id',$id)->get();
        //dd($expediente);
        if($request->ajax())
        {
          return response()->json($expediente);
        }
    }


    public function finalizarPrestamo(Request $request)
    {
        $devolver = EstadoExpedientePrestamo::findOrFail($request->id);
        $devolver->estado= "DEVUELTO";
        $devolver->quien_devuelve =  auth()->user()->name." ". auth()->user()->lastname;
        
        if (!empty($request->observaciones)) {
            $devolver->observaciones = $devolver->observaciones . "\n [DEVOLUCIÓN]: " . $request->observaciones;
        }
        
        $devolver->fecha_devolucion = Carbon::now();
        $devolver->save();

        $expediente = EstadoExpediente::findOrFail($devolver->id_expediente);
        $expediente->estado= "DISPONIBLE";
        $expediente->save();

        Session::flash('success','SE REGISTRO LA DEVOLUCION DEL EXPEDIENTE DE FORMA EXITOSA');
        return redirect()->back();
    }


    public function registro_prestamos(Request $request)
    {
        //dd($request->all());
        $expediente = EstadoExpediente::where('radicado',$request->radicado)
        ->where('estado','DISPONIBLE')
        ->first();
        if(empty($expediente)){
            Session::flash('success','ESTE EXPEDIENTE YA SE ENCUENTRA EN PRESTAMO Y NO HAN HECHO DEVOLUCION, CONSULTE EN EXPEDIENTES PARA VERIFICAR RADICACION');
            return redirect()->back();
        }
        
        $expediente = EstadoExpediente::findOrFail($expediente->id);
        $id_expe= $expediente->id;
        $expediente->estado = "EN PRESTAMO";
        $expediente->save();

        //dd($expediente);

        $despacho = Despacho::where('codigoDespacho',$request->prestado_a_despacho)->first();
        $nombreDespacho = $despacho ? $despacho->nombreDespacho : $request->prestado_a_despacho;

        $prestar = new EstadoExpedientePrestamo ();
        $prestar->id_expediente =$id_expe;
        //dd($prestar);
        $prestar->prestado_a_cedula =$request->prestado_a_cedula;
        $prestar->prestado_a_nombre =$request->prestado_a_nombre;
        $prestar->id_despacho =$request->prestado_a_despacho;
        $prestar->prestado_a_despacho =$nombreDespacho;
        $prestar->observaciones =$request->observaciones;
        $prestar->fecha_esperada_devolucion = $request->fecha_esperada_devolucion;
        $prestar->estado= "EN PRESTAMO";
        $prestar->prestado_a_fecha = Carbon::now();
        $prestar->user_id =  auth()->user()->id;
        $prestar->quien_presta =  auth()->user()->name." ". auth()->user()->lastname;
        $prestar->save();

        Session::flash('success','SE REGISTRO EL PRESTAMO DEL EXPEDIENTE DE FORMA EXITOSA');
        return redirect()->route('expediente.registrar.expediente');
    }


    public function historial_prestamos(Request $request)
    {
        // Se remueve la validación restrictiva de 23 dígitos para permitir búsquedas parciales
        $query = EstadoExpedientePrestamo::with('Expediente');

        if(!empty($request->radicado) || !empty($request->nombre)){
            $query->whereHas('Expediente', function($q) use ($request) {
                $q->where(function($subq) use ($request) {
                    if(!empty($request->radicado)){
                        $subq->where('radicado', 'like', '%'.$request->radicado.'%')
                             ->orWhere('ni', 'like', '%'.$request->radicado.'%');
                    }
                    if(!empty($request->nombre)){
                        $subq->orWhere('nombre_procesado', 'like', '%'.$request->nombre.'%');
                    }
                });
            });
        }

        if (!empty($request->fecha_inicio)) {
            $query->whereDate('fecha_devolucion', '>=', $request->fecha_inicio);
        }
        if (!empty($request->fecha_fin)) {
            $query->whereDate('fecha_devolucion', '<=', $request->fecha_fin);
        }

        $prestamos = $query->orderBy('id', 'DESC')->paginate(1000);
        
        //dd($prestamos);
        return view('Expedientes.HistoricoPrestamo',compact('prestamos'));
    }

    public function exportar_historial_prestamos(Request $request)
    {
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\ExpedienteHistorialExport($request->radicado, $request->nombre, $request->fecha_inicio, $request->fecha_fin), 
            'Historial_Prestamos_'.date('Ymd_His').'.xlsx'
        );
    }

    public function registro_expedientes(Request $request)
    {
        $nume_expe=EstadoExpediente::count();
        //dd($nume_expe);
        if(!empty($request->all())){
           // dd($request->radicado);
            $expedientes = EstadoExpediente::with('prestamoActivo')
            ->radicado($request->radicado)
            ->procesado($request->cedula_procesado)
            ->nombre($request->nombre_procesado)
            ->ni($request->ni)
            ->caja($request->almacenado_en)
            ->get();
            
        }else{
            $expedientes = EstadoExpediente::with('prestamoActivo')->paginate(500);
        }
        $sedes=EstadoExpediente::Sedes();
        $empaque=EstadoExpediente::TipoEmpaque();
        $tproceso=EstadoExpediente::TipoProceso();
        $asuntarchivo=EstadoExpediente::AsuntoArchivo();
        
        $despachos = Despacho::orderby('nombreDespacho','ASC')->pluck('nombreDespacho','codigoDespacho');

        return view('Expedientes.Expedientes',compact('expedientes','empaque','tproceso','asuntarchivo','sedes','despachos','nume_expe'));
    }


    public function save_registro_expedientes(Request $request)
    {
        
        $expediente = EstadoExpediente::where('radicado',$request->radicado)
        ->where('sede',$request->sede)
        ->first();
        
        //dd($expediente,!empty($expediente));
        
        $this->validate($request, [
            'radicado'=> 'required|numeric|digits:23',
            'ni' => 'required|max:30',
            'cedula_procesado' => 'required|max:20',
            'nombre_procesado' => 'required',
            'delito' => 'required|max:200',
            'sede' => 'required|string|max:50',
            'almacenado_en' => 'required|max:50',
            'cuadernos' => 'required|numeric',
            'folios' => 'required',
            'tipo_expediente' => 'required|max:100',
            'no_caja'=> 'required',
            //'fecha_digitalizado' => 'required|date',
            'asunto_archivo' => 'required|max:100',
            'fecha_archivo' => 'required',
            'observaciones'=>'required'
        ]);
        
        if(!empty($expediente)){
           Session::flash('success','EL EXPEDIENTE YA EXISTE EN LA SEDE QUE DESEA REGISTRAR !');
           return redirect()->back();
        }else{
            //dd($request->all());
        $expediente = new EstadoExpediente();
        $expediente->radicado= $request->radicado;
        $expediente->ni= $request->ni;
        $expediente->cedula_procesado= $request->cedula_procesado;
        $expediente->nombre_procesado= $request->nombre_procesado;
        $expediente->delito= $request->delito;
        $expediente->sede= $request->sede;
        $expediente->almacenado_en= $request->almacenado_en;
        $expediente->no_caja= $request->no_caja;
        $expediente->cuadernos= $request->cuadernos;
        $expediente->folios= $request->folios;
        $expediente->tipo_expediente= $request->tipo_expediente;
        $expediente->fecha_digitalizado= $request->fecha_digitalizado;
        $expediente->asunto_archivo= $request->asunto_archivo;
        $expediente->fecha_archivo= $request->fecha_archivo;
        $expediente->observaciones= $request->observaciones;
        $expediente->creado_por=  auth()->user()->name." ". auth()->user()->lastname;
        $expediente->save();

        Session::flash('success','SE REGISTRO EXPEDIENTE CORRECTAMENTE!');
        return redirect()->back();
        }
        
        return redirect()->back();
        
    }

    public function editar_registro_expedientes(Request $request,$id){

        $expediente = EstadoExpediente::FindOrFail($id);

        $sedes=EstadoExpediente::Sedes();
        $empaque=EstadoExpediente::TipoEmpaque();
        $tproceso=EstadoExpediente::TipoProceso();
        $asuntarchivo=EstadoExpediente::AsuntoArchivo();

        return view('Expedientes.EditarExpediente',compact('expediente','empaque','tproceso','asuntarchivo','sedes'));

    }


    public function update_registro_expedientes(Request $request,$id)
    {
        $this->validate($request, [
            'radicado'=> 'required|numeric|digits:23',
            'ni' => 'required|max:30',
            'cedula_procesado' => 'required|max:20',
            'nombre_procesado' => 'required',
            'delito' => 'required|max:200',
            'sede' => 'required|string|max:50',
            'almacenado_en' => 'required|max:50',
            'cuadernos' => 'required|numeric',
            'folios' => 'required',
            'tipo_expediente' => 'required|max:100',
            'no_caja'=> 'required',
            //'fecha_digitalizado' => 'required|date',
            'asunto_archivo' => 'required|max:100',
            'observaciones'=>'required'
        ]);
        //dd($request->all());
        $expediente = EstadoExpediente::FindOrFail($id);
        $expediente->radicado= $request->radicado;
        $expediente->ni= $request->ni;
        $expediente->cedula_procesado= $request->cedula_procesado;
        $expediente->nombre_procesado= $request->nombre_procesado;
        $expediente->delito= $request->delito;
        $expediente->sede= $request->sede;
        $expediente->almacenado_en= $request->almacenado_en;
        $expediente->no_caja= $request->no_caja;
        $expediente->cuadernos= $request->cuadernos;
        $expediente->folios= $request->folios;
        $expediente->tipo_expediente= $request->tipo_expediente;
        $expediente->fecha_digitalizado= $request->fecha_digitalizado;
        $expediente->asunto_archivo= $request->asunto_archivo;
        $expediente->observaciones= $request->observaciones;
        $expediente->save();

        Session::flash('success','SE ACTUALIZO EXPEDIENTE CORRECTAMENTE!');
        return redirect()->route('expediente.registrar.expediente');
    }
    
    public function destroy(Request $request)
    {
        $registro = EstadoExpediente::findOrFail($request->id);
        //dd($registro);
        Session::flash('error','ENTRO A ELIMINAR Y AUN NO ESTA HABILITADO!');
        return redirect()->back();
        $registro->destroy();
        Session::flash('message','Registro de Expediente Eliminado Correctamente');
        return redirect()->route('expediente.registrar.expediente');
    }

    public function historialImportaciones(Request $request)
    {
        $importaciones = \App\Models\HistorialImportacion::with('user')->orderBy('id', 'DESC')->paginate(20);
        return view('Expedientes.HistorialImportaciones', compact('importaciones'));
    }

    public function importarExcel(Request $request)
    {
        // Evitar que la página colapse por timeout
        set_time_limit(0);

        $request->validate([
            'archivo_excel' => 'required|file|max:10240', // Max 10MB
        ]);

        $extension = $request->file('archivo_excel')->getClientOriginalExtension();
        if (!in_array(strtolower($extension), ['xls', 'xlsx', 'csv'])) {
            return redirect()->back()->withErrors(['archivo_excel' => 'El archivo debe ser de tipo xls, xlsx, o csv.']);
        }

        try {
            $userName = auth()->user()->name . " " . auth()->user()->lastname;

            // Crear el registro del historial
            $historial = \App\Models\HistorialImportacion::create([
                'nombre_archivo' => $request->file('archivo_excel')->getClientOriginalName(),
                'estado' => 'PROCESANDO',
                'user_id' => auth()->user()->id
            ]);

            // Desbloquear la sesión de inmediato para evitar que peticiones AJAX o pestañas nuevas se queden colgadas (Session Locking).
            session()->save();

            // Ejecutar la importación (usará chunks automáticamente gracias a WithChunkReading)
            $import = new ExpedienteImport($userName, $historial);
            Excel::import($import, $request->file('archivo_excel'));

            // Generar reporte
            $reporte = "REPORTE DE IMPORTACIÓN DE EXPEDIENTES\n";
            $reporte .= "Archivo: {$historial->nombre_archivo}\n";
            $reporte .= "Fecha: " . now()->format('Y-m-d H:i:s') . "\n";
            $reporte .= str_repeat("=", 50) . "\n\n";
            $reporte .= "TOTAL INSERTADOS: {$import->insertados}\n";
            $reporte .= "TOTAL OMITIDOS (Duplicados): {$import->omitidos}\n";
            $reporte .= "TOTAL FALLAS (Errores de validación): {$import->fallas}\n\n";
            
            $reporte .= "--- DETALLE DE ÉXITOS ---\n";
            if (!empty($import->detalles_exito)) {
                $reporte .= implode("\n", $import->detalles_exito) . "\n";
            } else {
                $reporte .= "Ninguno.\n";
            }
            
            $reporte .= "\n--- DETALLE DE OMITIDOS / ERRORES ---\n";
            if (!empty($import->detalles_errores)) {
                $reporte .= implode("\n", $import->detalles_errores) . "\n";
            } else {
                $reporte .= "Ninguno.\n";
            }

            $fileName = 'reporte_importacion_' . $historial->id . '_' . time() . '.txt';
            \Illuminate\Support\Facades\Storage::disk('Reportes')->put($fileName, $reporte);

            // Actualizar historial a completado
            $historial->insertados = $import->insertados;
            $historial->omitidos = $import->omitidos;
            $historial->fallas = $import->fallas;
            $historial->ruta_reporte = 'reportes/' . $fileName;
            $historial->estado = 'COMPLETADO';
            $historial->save();

            $msg = "Importación completada con éxito.<br><br>";
            $msg .= "<strong>Insertados:</strong> {$import->insertados}<br>";
            $msg .= "<strong>Omitidos (Duplicados):</strong> {$import->omitidos}<br>";
            $msg .= "<strong>Errores (Validación):</strong> {$import->fallas}<br><br>";
            $msg .= "<a href='".asset('reportes/'.$fileName)."' class='btn btn-info' target='_blank' download style='color: white;'><i class='fa fa-download'></i> Descargar Reporte TXT</a>";

            return view('Expedientes.import_swal', [
                'title' => '¡Proceso Finalizado!',
                'html' => $msg,
                'icon' => 'success',
                'redirect' => route('expediente.registrar.expediente')
            ]);

        } catch (\Throwable $e) {
            return view('Expedientes.import_swal', [
                'title' => 'Error en la Importación',
                'html' => 'Ocurrió un error al subir el archivo:<br><br><code>' . $e->getMessage() . ' en la línea ' . $e->getLine() . '</code>',
                'icon' => 'error',
                'redirect' => route('expediente.registrar.expediente')
            ]);
        }
    }

    public function descargarPlantilla()
    {
        $headers = [
            'radicado', 'ni', 'cedula_procesado', 'nombre_procesado', 'delito', 'sede',
            'no_caja', 'almacenado_en', 'cuadernos', 'folios', 'tipo_expediente',
            'fecha_digitalizado', 'asunto_archivo', 'fecha_archivo', 'observaciones',
            'estado', 'creado_por'
        ];

        $callback = function() use($headers) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $headers);
            // Fila de ejemplo
            fputcsv($file, [
                '12345678901234567890123', 'NI-123', '12345678', 'JUAN PEREZ', 'DELITO EJEMPLO', 'SEDE PRINCIPAL',
                'CAJA 1', 'ESTANTE A', '1', '100', 'ORDINARIO',
                '2023-01-01', 'ASUNTO EJEMPLO', '2023-01-01', 'SIN OBSERVACIONES',
                'DISPONIBLE', 'SISTEMA'
            ]);
            fclose($file);
        };

        return response()->stream($callback, 200, [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=plantilla_expedientes.csv",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ]);
    }
}
