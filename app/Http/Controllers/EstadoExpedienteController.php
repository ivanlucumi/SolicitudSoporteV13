<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

use App\Models\EstadoExpediente;
use App\Models\EstadoExpedientePrestamo;
use App\Models\Despacho;

use App\Imports\BestdocImports;
use App\Imports\ExpedienteImport;
use Excel;


class EstadoExpedienteController extends Controller
{
    public function __construct(){
        $this->middleware('expedientes');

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
    
    public function consultaExpediente(Request $request, $id)
    {
        $expediente = EstadoExpediente::where('id', $id)->get();
        if ($request->ajax()) {
            return response()->json($expediente);
        }
        return response()->json($expediente);
    }



    public function finalizarPrestamo(Request $request)
    {
        $id = $request->input('id') ?: $request->input('id_prestamo') ?: $request->input('id_expediente');

        if (!$id) {
            Session::flash('error', 'No se recibió el identificador del préstamo.');
            return redirect()->back();
        }

        try {
            DB::beginTransaction();

            $devolver = EstadoExpedientePrestamo::find($id);

            if (!$devolver) {
                DB::rollBack();
                Session::flash('error', 'No se encontró el registro de préstamo para devolver.');
                return redirect()->back();
            }

            $devolver->estado = "DEVUELTO";

            $usuario = auth()->user();
            $quienDevuelve = $usuario ? trim(($usuario->name ?? '') . ' ' . ($usuario->lastname ?? '')) : '';
            if (empty($quienDevuelve)) {
                $quienDevuelve = $usuario ? ($usuario->email ?? 'SISTEMA') : 'SISTEMA';
            }
            $devolver->quien_devuelve = $quienDevuelve;

            // Guardar observaciones si fueron enviadas (no obligatorias)
            $obsDevolucion = trim((string) $request->input('observaciones', ''));
            if (!empty($obsDevolucion)) {
                $obsActual = trim((string) $devolver->observaciones);
                $fechaHora = Carbon::now()->format('d/m/Y H:i');
                if (!empty($obsActual)) {
                    $devolver->observaciones = $obsActual . "\n[DEVOLUCIÓN {$fechaHora} - {$quienDevuelve}]: " . $obsDevolucion;
                } else {
                    $devolver->observaciones = "[DEVOLUCIÓN {$fechaHora} - {$quienDevuelve}]: " . $obsDevolucion;
                }
            }

            $devolver->fecha_devolucion = Carbon::now();
            $devolver->save();

            // Cambiar el estado del expediente a DISPONIBLE si existe
            if ($devolver->id_expediente) {
                $expediente = EstadoExpediente::find($devolver->id_expediente);
                if ($expediente) {
                    $expediente->estado = "DISPONIBLE";
                    $expediente->save();
                }
            }

            DB::commit();

            Session::flash('success', 'SE REGISTRÓ LA DEVOLUCIÓN DEL EXPEDIENTE DE FORMA EXITOSA');
            return redirect()->back();

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al finalizar préstamo de expediente: ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
            Session::flash('error', 'Ocurrió un error al procesar la devolución: ' . $e->getMessage());
            return redirect()->back();
        }
    }


    public function registro_prestamos(Request $request)
    {
        // 1. Identificar y validar el expediente físico específico.
        // Dado que un mismo radicado puede existir en diferentes sedes, cajas, ubicaciones o cuadernos,
        // validamos exhaustivamente por ID y por todos los campos discriminatorios para no bloquear
        // expedientes que se encuentran disponibles en otras ubicaciones físicas.
        $expediente = null;

        if ($request->filled('id')) {
            $candidato = EstadoExpediente::find($request->id);
            if ($candidato) {
                // Verificar coincidencia de radicado si fue enviado
                if (!$request->filled('radicado') || trim($candidato->radicado) === trim($request->radicado)) {
                    $expediente = $candidato;
                }
            }
        }

        // Si no se encontró por ID o no vino ID, buscar por todos los campos coincidentes
        if (!$expediente && $request->filled('radicado')) {
            $query = EstadoExpediente::query()->where('radicado', trim($request->radicado));

            if ($request->filled('sede')) {
                $query->where('sede', trim($request->sede));
            }
            if ($request->filled('no_caja')) {
                $query->where('no_caja', trim($request->no_caja));
            }
            if ($request->filled('almacenado_en')) {
                $query->where('almacenado_en', trim($request->almacenado_en));
            }
            if ($request->filled('cuadernos')) {
                $query->where('cuadernos', trim($request->cuadernos));
            }
            if ($request->filled('folios')) {
                $query->where('folios', trim($request->folios));
            }
            if ($request->filled('cedula_procesado')) {
                $query->where('cedula_procesado', trim($request->cedula_procesado));
            }
            if ($request->filled('ni')) {
                $query->where('ni', trim($request->ni));
            }

            // Priorizar el expediente que se encuentre DISPONIBLE entre las coincidencias
            $expediente = (clone $query)->where('estado', 'DISPONIBLE')->first() ?? $query->first();

            // Si aún no se encontró con los filtros combinados, buscar por radicado priorizando el que esté DISPONIBLE
            if (!$expediente) {
                $expediente = EstadoExpediente::where('radicado', trim($request->radicado))
                    ->where('estado', 'DISPONIBLE')
                    ->first() ?? EstadoExpediente::where('radicado', trim($request->radicado))->first();
            }
        }

        if (empty($expediente)) {
            Session::flash('error', 'No se encontró el expediente con los datos suministrados (Radicado: ' . ($request->radicado ?? 'N/A') . ').');
            return redirect()->back()->withInput();
        }

        // 2. Validar que no esté inactivo por unificación
        if ($expediente->estado === 'INACTIVO' || !empty($expediente->expediente_padre_id)) {
            $padre = $expediente->expedientePadre;
            $radPadre = $padre ? $padre->radicado : 'principal';
            Session::flash('error', "ESTE EXPEDIENTE SE ENCUENTRA INACTIVO POR UNIFICACIÓN EN EL RADICADO {$radPadre}. DEBE SOLICITAR EL PRÉSTAMO SOBRE EL EXPEDIENTE PRINCIPAL.");
            return redirect()->back()->withInput();
        }

        // 3. Validar estado específico: solo se puede prestar si el expediente físico específico está DISPONIBLE
        if ($expediente->estado !== 'DISPONIBLE') {
            $infoUbicacion = "Radicado: {$expediente->radicado} | Sede: " . ($expediente->sede ?? 'N/A') . " | Caja: " . ($expediente->no_caja ?? 'N/A') . " | Ubicación: " . ($expediente->almacenado_en ?? 'N/A');
            Session::flash('error', "ESTE EXPEDIENTE ESPECÍFICO ({$infoUbicacion}) YA SE ENCUENTRA EN ESTADO '{$expediente->estado}'. Si existe otra copia o cuaderno en una sede/caja diferente, seleccione el registro disponible correspondiente.");
            return redirect()->back()->withInput();
        }

        // 4. Validar campos obligatorios del funcionario / despacho
        if (!$request->filled('prestado_a_cedula') || !$request->filled('prestado_a_nombre') || !$request->filled('prestado_a_despacho')) {
            Session::flash('error', 'Debe diligenciar los campos obligatorios del solicitante (Cédula, Nombre del funcionario y Despacho).');
            return redirect()->back()->withInput();
        }

        // 5. Registrar el préstamo bajo transacción de base de datos con reversión y restauración segura del estado
        $estadoAnterior = $expediente->estado; // 'DISPONIBLE'

        try {
            DB::beginTransaction();

            // Actualizar el estado del expediente a EN PRESTAMO
            $expediente->estado = "EN PRESTAMO";
            $expediente->save();

            $despacho = Despacho::where('codigoDespacho', $request->prestado_a_despacho)->first();
            $nombreDespacho = $despacho ? $despacho->nombreDespacho : $request->prestado_a_despacho;

            $usuario = auth()->user();
            $quienPresta = $usuario ? trim(($usuario->name ?? '') . ' ' . ($usuario->lastname ?? '')) : '';
            if (empty($quienPresta)) {
                $quienPresta = $usuario ? ($usuario->email ?? 'SISTEMA') : 'SISTEMA';
            }

            $prestar = new EstadoExpedientePrestamo();
            $prestar->id_expediente = $expediente->id;
            $prestar->prestado_a_cedula = $request->prestado_a_cedula;
            $prestar->prestado_a_nombre = $request->prestado_a_nombre;
            $prestar->id_despacho = $request->prestado_a_despacho;
            $prestar->prestado_a_despacho = $nombreDespacho;
            $prestar->observaciones = $request->observaciones;
            $prestar->fecha_esperada_devolucion = $request->fecha_esperada_devolucion;
            $prestar->estado = "EN PRESTAMO";
            $prestar->prestado_a_fecha = Carbon::now();
            $prestar->user_id = auth()->id() ?? 1;
            $prestar->quien_presta = $quienPresta;
            $prestar->save();

            DB::commit();

            Session::flash('success', 'SE REGISTRÓ EL PRÉSTAMO DEL EXPEDIENTE DE FORMA EXITOSA');
            return redirect()->route('expediente.registrar.expediente');

        } catch (\Throwable $e) {
            DB::rollBack();

            // Restauración explícita del estado original del expediente
            try {
                $expedienteRestaurar = EstadoExpediente::find($expediente->id);
                if ($expedienteRestaurar && $expedienteRestaurar->estado !== $estadoAnterior) {
                    $expedienteRestaurar->estado = $estadoAnterior;
                    $expedienteRestaurar->save();
                }
            } catch (\Throwable $exR) {
                Log::critical('Fallo crítico al restaurar estado de expediente tras error en préstamo: ' . $exR->getMessage());
            }

            Log::error('Error al registrar préstamo de expediente: ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
            Session::flash('error', 'Ocurrió un error al registrar el préstamo: ' . $e->getMessage() . '. El estado del expediente ha sido restablecido a ' . $estadoAnterior . '.');
            return redirect()->back()->withInput();
        }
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

        $query = EstadoExpediente::with(['prestamoActivo', 'expedientePadre', 'expedientesUnificados']);

        $cajaFiltro = $request->no_caja ?: $request->almacenado_en;

        if ($request->anyFilled(['radicado', 'cedula_procesado', 'nombre_procesado', 'ni', 'no_caja', 'almacenado_en', 'sede'])) {
            $expedientes = $query
                ->radicado($request->radicado)
                ->procesado($request->cedula_procesado)
                ->nombre($request->nombre_procesado)
                ->ni($request->ni)
                ->caja($cajaFiltro)
                ->sede($request->sede)
                ->orderBy('id', 'DESC')
                ->paginate(500)
                ->withQueryString();
        } else {
            $expedientes = $query->orderBy('id', 'DESC')->paginate(500);
        }
        $sedes=EstadoExpediente::Sedes();
        $empaque=EstadoExpediente::TipoEmpaque();
        $tproceso=EstadoExpediente::TipoProceso();
        $asuntarchivo=EstadoExpediente::AsuntoArchivo();
        $delitos=EstadoExpediente::Delitos();
        $cajas=EstadoExpediente::Cajas();
        
        $despachos = Despacho::orderby('nombreDespacho','ASC')->pluck('nombreDespacho','codigoDespacho');

        return view('Expedientes.Expedientes',compact('expedientes','empaque','tproceso','asuntarchivo','sedes','despachos','nume_expe','delitos','cajas'));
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
            'cuadernos' => 'nullable|string|max:100',
            'folios' => 'required',
            'tipo_expediente' => 'required|max:100',
            'no_caja'=> 'required',
            //'fecha_digitalizado' => 'required|date',
            'asunto_archivo' => 'nullable|string|max:200',
            'fecha_archivo' => 'required',
            'observaciones'=>'required'
        ]);
        
        if(!empty($expediente)){
           Session::flash('success','EL EXPEDIENTE YA EXISTE EN LA SEDE QUE DESEA REGISTRAR !');
           return redirect()->back();
        }else{
            //dd($request->all());
        $user = auth()->user();
        $nombreUsuario = $user ? trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')) : 'SISTEMA';
        if (empty($nombreUsuario) && $user) {
            $nombreUsuario = $user->email ?? 'SISTEMA';
        }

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
        $expediente->creado_por= $nombreUsuario;
        $expediente->creado_por_id= $user?->id;
        $expediente->save();

        // Registro de auditoría de creación inicial
        $expediente->registrarAuditoria('CREACION', [
            'radicado' => ['nuevo' => $expediente->radicado],
            'sede' => ['nuevo' => $expediente->sede],
            'no_caja' => ['nuevo' => $expediente->no_caja],
            'almacenado_en' => ['nuevo' => $expediente->almacenado_en],
            'nombre_procesado' => ['nuevo' => $expediente->nombre_procesado],
            'cedula_procesado' => ['nuevo' => $expediente->cedula_procesado],
            'delito' => ['nuevo' => $expediente->delito],
            'tipo_expediente' => ['nuevo' => $expediente->tipo_expediente],
        ], $user, $request);

        Session::flash('success','SE REGISTRO EXPEDIENTE CORRECTAMENTE!');
        return redirect()->back();
        }
        
        return redirect()->back();
        
    }

    public function editar_registro_expedientes(Request $request,$id){

        $relations = ['creador', 'editor', 'expedientePadre'];
        if (class_exists(\App\Models\EstadoExpedienteAuditoria::class)) {
            $relations[] = 'auditorias.user';
        }

        $expediente = EstadoExpediente::with($relations)->findOrFail($id);

        $sedes = (array) EstadoExpediente::Sedes();
        $empaque = (array) EstadoExpediente::TipoEmpaque();
        $tproceso = (array) EstadoExpediente::TipoProceso();
        $asuntarchivo = (array) EstadoExpediente::AsuntoArchivo();
        
        // Optimización de rendimiento: no enviar 1,100+ opciones al DOM en crudo
        // para evitar congelar el navegador. El componente Select2 ahora busca vía AJAX ultrarrápido y paginado.
        $cajas = !empty($expediente->no_caja) ? [$expediente->no_caja => $expediente->no_caja] : [];
        $delitos = !empty($expediente->delito) ? [$expediente->delito => $expediente->delito] : [];

        return view('Expedientes.EditarExpediente',compact('expediente','empaque','tproceso','asuntarchivo','sedes','delitos','cajas'));

    }

    public function ajaxBuscarCajas(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 30;

        $query = EstadoExpediente::select('no_caja')
            ->whereNotNull('no_caja')
            ->where('no_caja', '!=', '')
            ->distinct();

        if ($q !== '') {
            $query->where('no_caja', 'LIKE', "%{$q}%");
        }

        $cajas = $query->orderBy('no_caja', 'asc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage + 1)
            ->pluck('no_caja');

        $hasMore = $cajas->count() > $perPage;
        $items = $cajas->slice(0, $perPage);

        $results = [];
        if ($q !== '' && !$items->contains(function ($val) use ($q) {
            return strcasecmp($val, $q) === 0;
        })) {
            $results[] = [
                'id' => $q,
                'text' => $q . ' (Nuevo valor)'
            ];
        }

        foreach ($items as $caja) {
            $results[] = [
                'id' => $caja,
                'text' => $caja
            ];
        }

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $hasMore]
        ]);
    }

    public function ajaxBuscarDelitos(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $page = max(1, (int) $request->get('page', 1));
        $perPage = 30;

        $query = EstadoExpediente::select('delito')
            ->whereNotNull('delito')
            ->where('delito', '!=', '')
            ->distinct();

        if ($q !== '') {
            $query->where('delito', 'LIKE', "%{$q}%");
        }

        $delitos = $query->orderBy('delito', 'asc')
            ->skip(($page - 1) * $perPage)
            ->take($perPage + 1)
            ->pluck('delito');

        $hasMore = $delitos->count() > $perPage;
        $items = $delitos->slice(0, $perPage);

        $results = [];
        if ($q !== '' && !$items->contains(function ($val) use ($q) {
            return strcasecmp($val, $q) === 0;
        })) {
            $results[] = [
                'id' => $q,
                'text' => $q . ' (Nuevo valor)'
            ];
        }

        foreach ($items as $delito) {
            $results[] = [
                'id' => $delito,
                'text' => $delito
            ];
        }

        return response()->json([
            'results' => $results,
            'pagination' => ['more' => $hasMore]
        ]);
    }


    public function update_registro_expedientes(Request $request,$id)
    {
        $this->validate($request, [
            'radicado'=> 'required|string|max:50',
            'ni' => 'required|max:30',
            'cedula_procesado' => 'required|max:20',
            'nombre_procesado' => 'required',
            'delito' => 'required|max:200',
            'sede' => 'required|string|max:50',
            'almacenado_en' => 'required|max:50',
            'cuadernos' => 'nullable|string|max:100',
            'folios' => 'required',
            'tipo_expediente' => 'required|max:100',
            'no_caja'=> 'required',
            //'fecha_digitalizado' => 'required|date',
            'asunto_archivo' => 'nullable|string|max:200',
            'fecha_archivo' => 'nullable|date',
            'observaciones'=>'nullable|string'
        ]);
        //dd($request->all());
        $expediente = EstadoExpediente::findOrFail($id);

        $user = auth()->user();
        $nombreUsuario = $user ? trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')) : 'SISTEMA';
        if (empty($nombreUsuario) && $user) {
            $nombreUsuario = $user->email ?? 'SISTEMA';
        }

        // Obtener estado original antes de modificaciones
        $original = $expediente->getOriginal();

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
        if ($request->has('fecha_archivo')) {
            $expediente->fecha_archivo = $request->fecha_archivo;
        }
        $expediente->observaciones= $request->observaciones;
        $expediente->editado_por= $nombreUsuario;
        $expediente->editado_por_id= $user?->id;

        // Detectar cambios realizados
        $dirty = $expediente->getDirty();
        $cambios = [];
        foreach ($dirty as $campo => $nuevoValor) {
            if (in_array($campo, ['updated_at', 'editado_por', 'editado_por_id'])) {
                continue;
            }
            $valorAnterior = $original[$campo] ?? null;
            if ((string)$valorAnterior !== (string)$nuevoValor) {
                $cambios[$campo] = [
                    'anterior' => $valorAnterior,
                    'nuevo'    => $nuevoValor,
                ];
            }
        }

        $expediente->save();

        // Registrar auditoría de edición si hubo cambios reales
        if (!empty($cambios)) {
            $expediente->registrarAuditoria('EDICION', $cambios, $user, $request);
        }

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
        // Evitar que la página colapse por timeout en archivos extensos
        set_time_limit(0);

        $validator = \Illuminate\Support\Facades\Validator::make($request->all(), [
            'archivo_excel' => 'required|file|max:15360', // 15MB
        ], [
            'archivo_excel.required' => 'Debe seleccionar un archivo de Excel o CSV para importar.',
            'archivo_excel.file'     => 'El elemento cargado no es un archivo válido.',
            'archivo_excel.max'      => 'El archivo seleccionado supera el límite máximo permitido de 15 MB.'
        ]);

        if ($validator->fails()) {
            $errorMsg = implode('<br>', $validator->errors()->all());
            $errorHtml = '<div style="text-align:left; color:#9f1239; background:#fff1f2; padding:12px; border-radius:6px; border:1px solid #fecdd3;"><i class="fa fa-warning"></i> ' . $errorMsg . '</div>';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'title'   => 'Archivo Requerido',
                    'html'    => $errorHtml,
                    'message' => $errorMsg,
                    'icon'    => 'warning'
                ], 422);
            }
            return view('Expedientes.import_swal', [
                'title'    => 'Archivo Requerido',
                'html'     => $errorHtml,
                'icon'     => 'warning',
                'redirect' => route('expediente.registrar.expediente')
            ]);
        }

        $extension = strtolower($request->file('archivo_excel')->getClientOriginalExtension());
        if (!in_array($extension, ['xls', 'xlsx', 'csv'])) {
            $errorMsg = 'El archivo debe tener una extensión válida: <strong>.xlsx, .xls o .csv</strong>.<br>El archivo subido tiene extensión <code>.' . htmlspecialchars($extension) . '</code>.';
            $errorHtml = '<div style="text-align:left; color:#9f1239; background:#fff1f2; padding:12px; border-radius:6px; border:1px solid #fecdd3;"><i class="fa fa-file-excel-o"></i> ' . $errorMsg . '</div>';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'title'   => 'Formato no Soportado',
                    'html'    => $errorHtml,
                    'message' => strip_tags($errorMsg),
                    'icon'    => 'error'
                ], 422);
            }
            return view('Expedientes.import_swal', [
                'title'    => 'Formato no Soportado',
                'html'     => $errorHtml,
                'icon'     => 'error',
                'redirect' => route('expediente.registrar.expediente')
            ]);
        }

        try {
            $userName = auth()->user()->name . " " . auth()->user()->lastname;

            // Crear el registro del historial
            $historial = \App\Models\HistorialImportacion::create([
                'nombre_archivo' => $request->file('archivo_excel')->getClientOriginalName(),
                'estado' => 'PROCESANDO',
                'user_id' => auth()->user()->id
            ]);

            // Desbloquear la sesión de inmediato para evitar session locking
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

            // Actualizar historial
            $historial->insertados = $import->insertados;
            $historial->omitidos = $import->omitidos;
            $historial->fallas = $import->fallas;
            $historial->ruta_reporte = 'reportes/' . $fileName;
            $historial->estado = ($import->insertados == 0 && $import->fallas > 0) ? 'FALLIDO' : 'COMPLETADO';
            $historial->save();

            // Determinar títulos e iconos según resultados
            if ($import->insertados > 0 && $import->fallas == 0) {
                $title = '¡Importación Completada!';
                $icon = 'success';
            } elseif ($import->insertados > 0 && $import->fallas > 0) {
                $title = 'Importación Finalizada con Advertencias';
                $icon = 'warning';
            } else {
                $title = 'No se pudo importar ningún registro';
                $icon = 'error';
            }

            // Construir resumen visual plano y moderno para SweetAlert
            $msg = '<div style="text-align: left; font-size: 14px;">';
            $msg .= '<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; margin-bottom: 15px; text-align: center;">';
            $msg .= '  <div style="background: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 8px; padding: 10px;">';
            $msg .= '    <div style="font-size: 18px; font-weight: 700; color: #047857;">' . $import->insertados . '</div>';
            $msg .= '    <div style="font-size: 11px; color: #065f46; font-weight: 600; text-transform: uppercase;">Insertados</div>';
            $msg .= '  </div>';
            $msg .= '  <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px;">';
            $msg .= '    <div style="font-size: 18px; font-weight: 700; color: #475569;">' . $import->omitidos . '</div>';
            $msg .= '    <div style="font-size: 11px; color: #64748b; font-weight: 600; text-transform: uppercase;">Omitidos</div>';
            $msg .= '  </div>';
            $msg .= '  <div style="background: ' . ($import->fallas > 0 ? '#fff1f2' : '#f8fafc') . '; border: 1px solid ' . ($import->fallas > 0 ? '#fecdd3' : '#e2e8f0') . '; border-radius: 8px; padding: 10px;">';
            $msg .= '    <div style="font-size: 18px; font-weight: 700; color: ' . ($import->fallas > 0 ? '#b91c1c' : '#475569') . ';">' . $import->fallas . '</div>';
            $msg .= '    <div style="font-size: 11px; color: ' . ($import->fallas > 0 ? '#991b1b' : '#64748b') . '; font-weight: 600; text-transform: uppercase;">Fallas</div>';
            $msg .= '  </div>';
            $msg .= '</div>';

            if (!empty($import->detalles_errores)) {
                $msg .= '<div style="margin-bottom: 15px;">';
                $msg .= '  <strong style="color: #991b1b; font-size: 12px; display: block; margin-bottom: 4px;"><i class="fa fa-exclamation-triangle"></i> Detalle de errores en filas:</strong>';
                $msg .= '  <div style="max-height: 140px; overflow-y: auto; background: #fff1f2; border: 1px solid #fecdd3; border-radius: 6px; padding: 8px 12px; font-size: 11px; color: #7f1d1d; line-height: 1.5; font-family: monospace;">';
                $mostrarErrores = array_slice($import->detalles_errores, 0, 50);
                foreach ($mostrarErrores as $errItem) {
                    $msg .= '• ' . htmlspecialchars($errItem) . '<br>';
                }
                if (count($import->detalles_errores) > 50) {
                    $msg .= '<em>... y ' . (count($import->detalles_errores) - 50) . ' errores adicionales (vea el reporte completo).</em><br>';
                }
                $msg .= '  </div>';
                $msg .= '</div>';
            }

            $msg .= '<div style="text-align: center; margin-top: 15px;">';
            $msg .= '  <a href="' . asset('reportes/' . $fileName) . '" class="btn btn-default" target="_blank" download style="background: #f1f5f9; border: 1px solid #cbd5e1; color: #1e293b; font-weight: 600; padding: 8px 16px; border-radius: 6px; text-decoration: none; display: inline-block;">';
            $msg .= '    <i class="fa fa-download"></i> Descargar Reporte Completo (.txt)';
            $msg .= '  </a>';
            $msg .= '</div>';
            $msg .= '</div>';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success'     => ($import->insertados > 0),
                    'title'       => $title,
                    'html'        => $msg,
                    'icon'        => $icon,
                    'stats'       => [
                        'insertados' => $import->insertados,
                        'omitidos'   => $import->omitidos,
                        'fallas'     => $import->fallas
                    ],
                    'reporte_url' => asset('reportes/' . $fileName),
                    'redirect'    => route('expediente.registrar.expediente')
                ]);
            }

            return view('Expedientes.import_swal', [
                'title'    => $title,
                'html'     => $msg,
                'icon'     => $icon,
                'redirect' => route('expediente.registrar.expediente')
            ]);

        } catch (\Throwable $e) {
            if (isset($historial)) {
                $historial->estado = 'FALLIDO';
                $historial->save();
            }

            $rawMsg = $e->getMessage();
            $userFriendlyMsg = $rawMsg;
            if (str_contains($rawMsg, 'SQLSTATE')) {
                $userFriendlyMsg = 'Error en base de datos al registrar los expedientes: ' . preg_replace('/\(Connection:.*?\)/s', '', $rawMsg);
            }

            $errorHtml = '<div style="text-align: left; font-size: 13px;">';
            $errorHtml .= '  <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 8px; padding: 14px; color: #9f1239; max-height: 220px; overflow-y: auto;">';
            $errorHtml .= '    <div style="font-weight: 700; margin-bottom: 6px;"><i class="fa fa-exclamation-circle"></i> Ocurrió un fallo durante la lectura del archivo:</div>';
            $errorHtml .= '    <div style="line-height: 1.5; font-family: monospace; font-size: 12px;">' . nl2br(htmlspecialchars($userFriendlyMsg)) . '</div>';
            $errorHtml .= '  </div>';
            $errorHtml .= '  <div style="margin-top: 12px; font-size: 12px; color: #64748b; line-height: 1.5;">';
            $errorHtml .= '    <i class="fa fa-info-circle"></i> <strong>Sugerencias para resolver el problema:</strong><br>';
            $errorHtml .= '    • Verifique que el archivo coincida con la plantilla oficial y contenga la columna <code>radicado</code>.<br>';
            $errorHtml .= '    • Asegúrese de que el archivo no contenga celdas combinadas en las cabeceras.<br>';
            $errorHtml .= '    • Verifique que las fechas sigan el formato <code>AAAA-MM-DD</code>.<br>';
            $errorHtml .= '    • Si el archivo está dañado o protegido, guárdelo de nuevo como <code>.xlsx</code> o <code>.csv</code>.';
            $errorHtml .= '  </div>';
            $errorHtml .= '</div>';

            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'title'   => 'Error en la Importación',
                    'html'    => $errorHtml,
                    'message' => $userFriendlyMsg,
                    'icon'    => 'error'
                ], 422);
            }

            return view('Expedientes.import_swal', [
                'title'    => 'Error en la Importación',
                'html'     => $errorHtml,
                'icon'     => 'error',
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
                'CAJA 1', 'ESTANTE A', '1', '100', 'FÍSICO',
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

    public function unificarExpedientes(Request $request)
    {
        $this->validate($request, [
            'expediente_principal_id' => 'required|exists:estado_expedientes,id',
            'expedientes_secundarios' => 'required|array|min:1',
            'sede'                    => 'required|string|max:50',
            'almacenado_en'           => 'required|string|max:50',
            'no_caja'                 => 'required|string|max:50',
            'motivo_unificacion'      => 'nullable|string'
        ]);

        DB::beginTransaction();
        try {
            $usuario = auth()->user() ? trim((auth()->user()->name ?? '') . ' ' . (auth()->user()->lastname ?? '')) : 'SISTEMA';
            if (empty($usuario)) {
                $usuario = auth()->user() ? (auth()->user()->email ?? 'SISTEMA') : 'SISTEMA';
            }
            $fechaActual = Carbon::now()->format('d/m/Y H:i');

            $principal = EstadoExpediente::findOrFail($request->expediente_principal_id);

            if (!empty($principal->expediente_padre_id)) {
                DB::rollBack();
                Session::flash('error', 'El expediente seleccionado como principal ya se encuentra unificado bajo otro expediente. No se permite anidar unificaciones.');
                return redirect()->back();
            }

            if ($principal->estado === 'EN PRESTAMO') {
                DB::rollBack();
                Session::flash('error', "El expediente principal radicado {$principal->radicado} se encuentra actualmente EN PRESTAMO. Realice la devolución antes de unificar.");
                return redirect()->back();
            }

            // Actualizar ubicación del principal
            $principal->sede = $request->sede;
            $principal->almacenado_en = $request->almacenado_en;
            $principal->no_caja = $request->no_caja;

            $radicadosSecundarios = [];
            $detallesSecundarios = [];

            foreach ($request->expedientes_secundarios as $secId) {
                if ($secId == $principal->id) continue;

                $sec = EstadoExpediente::findOrFail($secId);

                if ($sec->estado === 'EN PRESTAMO') {
                    DB::rollBack();
                    Session::flash('error', "El expediente radicado {$sec->radicado} se encuentra actualmente EN PRESTAMO. Realice la devolución antes de unificar.");
                    return redirect()->back();
                }

                $radicadosSecundarios[] = $sec->radicado;

                $detallesSecundarios[] = [
                    'radicado'   => $sec->radicado,
                    'procesado'  => $sec->nombre_procesado,
                    'cedula'     => $sec->cedula_procesado,
                    'delito'     => $sec->delito,
                    'sede'       => $sec->sede ?: 'NO REGISTRA',
                    'empaque'    => $sec->almacenado_en ?: 'NO REGISTRA',
                    'caja'       => $sec->no_caja ?: 'NO REGISTRA',
                    'cuadernos'  => $sec->cuadernos ?: 'NO REGISTRA',
                    'folios'     => $sec->folios ?: 'NO REGISTRA',
                ];

                // Concatenar en cuadernos y folios del expediente principal anteponiendo la palabra 'UNIFICADO'
                $cuadSec = trim($sec->cuadernos ?? '');
                if (!empty($cuadSec)) {
                    $cadenaCuadUnif = "UNIFICADO: {$cuadSec}";
                    $principal->cuadernos = !empty(trim($principal->cuadernos ?? ''))
                        ? (trim($principal->cuadernos) . " - " . $cadenaCuadUnif)
                        : $cadenaCuadUnif;
                }

                $folSec = trim($sec->folios ?? '');
                if (!empty($folSec)) {
                    $cadenaFolUnif = "UNIFICADO: {$folSec}";
                    $principal->folios = !empty(trim($principal->folios ?? ''))
                        ? (trim($principal->folios) . " - " . $cadenaFolUnif)
                        : $cadenaFolUnif;
                }

                // Marcar como INACTIVO y asignar padre SIN SOBREESCRIBIR su ubicación original (sede, empaque, caja, cuadernos, folios)
                // Se preserva intacto el historial de procedencia física de donde estaba en el sitio anterior
                $sec->estado = 'INACTIVO';
                $sec->expediente_padre_id = $principal->id;
                $sec->fecha_unificacion = Carbon::now();
                $sec->unificado_por = $usuario;

                $obsOriginalSec = trim($sec->observaciones ?? '');
                $obsAdicionSec = "[EXPEDIENTE UNIFICADO - {$fechaActual} por {$usuario}]:\n" .
                                 "Inactivado e incorporado como anexo bajo el radicado principal {$principal->radicado}.\n" .
                                 "• Historial de procedencia (Sitio anterior donde reposaba):\n" .
                                 "  - Sede: " . ($sec->sede ?: 'NO REGISTRA') . "\n" .
                                 "  - Empaque: " . ($sec->almacenado_en ?: 'NO REGISTRA') . "\n" .
                                 "  - No. Caja: " . ($sec->no_caja ?: 'NO REGISTRA') . "\n" .
                                 "  - Cuadernos: " . ($sec->cuadernos ?: 'NO REGISTRA') . "\n" .
                                 "  - Folios: " . ($sec->folios ?: 'NO REGISTRA') . "\n" .
                                 "• Ubicación unificada actual asignada:\n" .
                                 "  - Sede: {$request->sede} | Empaque: {$request->almacenado_en} | Caja: {$request->no_caja}";

                if (!empty($request->motivo_unificacion)) {
                    $obsAdicionSec .= "\n• Motivo / Justificación: " . trim($request->motivo_unificacion);
                }

                // Complementar a las observaciones existentes sin modificarlas ni sobreescribirlas
                $sec->observaciones = !empty($obsOriginalSec)
                    ? ($obsOriginalSec . "\n\n" . $obsAdicionSec)
                    : $obsAdicionSec;
                $sec->save();
                $sec->registrarAuditoria('UNIFICACION', [
                    'estado' => ['anterior' => 'DISPONIBLE', 'nuevo' => 'INACTIVO'],
                    'unificado_en' => ['nuevo' => $principal->radicado],
                ], auth()->user(), $request);
            }

            if (empty($radicadosSecundarios)) {
                DB::rollBack();
                Session::flash('error', 'Debe seleccionar al menos un expediente secundario diferente al principal.');
                return redirect()->back();
            }

            // Complementar observaciones del expediente principal con el detalle exhaustivo de cada unificado
            $obsOriginalPrin = trim($principal->observaciones ?? '');
            $obsAdicionPrin = "[EXPEDIENTES UNIFICADOS - {$fechaActual} por {$usuario}]:\n" .
                              "Se incorporaron e inactivaron como anexos bajo este expediente principal los siguientes radicados unificados:";

            foreach ($detallesSecundarios as $item) {
                $obsAdicionPrin .= "\n• UNIFICADO: Radicado {$item['radicado']} | Procesado: {$item['procesado']} (C.C. {$item['cedula']}) | Delito: {$item['delito']}\n" .
                                   "  - Procedencia Histórica (Sitio anterior): Sede: {$item['sede']} | Empaque: {$item['empaque']} | Caja: {$item['caja']} | Cuadernos: {$item['cuadernos']} | Folios: {$item['folios']}";
            }

            $obsAdicionPrin .= "\n• Ubicación unificada asignada: Sede: {$request->sede} | Empaque: {$request->almacenado_en} | Caja: {$request->no_caja}";
            if (!empty($request->motivo_unificacion)) {
                $obsAdicionPrin .= "\n• Motivo / Justificación: " . trim($request->motivo_unificacion);
            }

            $principal->observaciones = !empty($obsOriginalPrin)
                ? ($obsOriginalPrin . "\n\n" . $obsAdicionPrin)
                : $obsAdicionPrin;
            $principal->save();
            $principal->registrarAuditoria('UNIFICACION', [
                'anexados' => ['nuevo' => implode(', ', $radicadosSecundarios)],
                'sede' => ['nuevo' => $request->sede],
                'no_caja' => ['nuevo' => $request->no_caja],
                'almacenado_en' => ['nuevo' => $request->almacenado_en],
            ], auth()->user(), $request);

            DB::commit();

            Session::flash('success', "¡SE REALIZÓ LA UNIFICACIÓN EXITOSA! Se unificaron " . count($radicadosSecundarios) . " expediente(s) bajo el expediente principal Rad. {$principal->radicado}. Se conservó el historial de procedencia en cada expediente y se concatenó la información.");
            return redirect()->back();

        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('Error al unificar expedientes: ' . $e->getMessage() . ' en ' . $e->getFile() . ':' . $e->getLine());
            Session::flash('error', 'Ocurrió un error al procesar la unificación: ' . $e->getMessage());
            return redirect()->back();
        }
    }
}
