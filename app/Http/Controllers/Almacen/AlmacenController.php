<?php

namespace App\Http\Controllers\Almacen;

use Illuminate\Support\Facades\Response;
//use Illuminate\Support\Facades\Storage;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Storage;


use App\Imports\InventarioAlmacenImport;


use App\Exports\AlmacenExport;

use Auth;
use Illuminate\Support\Facades\Mail;
use App\Models\SolicitudAlmacen;
use App\Models\Despacho;
use App\Models\InventarioAlmacen;
use App\Models\InventarioCircuito;
use Maatwebsite\Excel\Facades\Excel;


use App\Mail\NotificacionAlmacen;
use App\Mail\NotificacionEntregaAlmacen;

class AlmacenController extends Controller
{
    //

     public function __construct(){
        $this->middleware('auth');
        //$this->middleware('cambiopass');
        $this->middleware('almacen');
        
    }

     /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
        //dd('hola');
        
        return view('Almacen.Index');

    }
    public function Solicitudes(Request $request)
    {
        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosUsuario = array_filter(array_map('trim', explode(',', $circuitosUpper)));

        $query = SolicitudAlmacen::where('estado_solicitud', 'ENVIADO')
            ->where('estado_solicitud', '!=', 'REALIZADO')
            ->whereNull('fecha_respuesta');

        // Validar estrictamente por circuito (ej: CALI solo ve CALI, BUGA solo BUGA)
        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $query->whereIn('circuito', $circuitosUsuario);
        }

        if (!empty($request->despacho)) {
            $query->where('id_despacho', $request->despacho);
            $despacho = $request->despacho;
        } else {
            $despacho = null;
        }

        $Solicitudes = $query->selectRaw(
            'id_despacho, 
            id_quien_atendio,
            MAX(quien_atendio) as quien_atendio,
            MAX(despacho) as despacho,
            num_seguimiento,
            fecha_solicitud,
            MAX(circuito) as circuito,
            COUNT(DISTINCT elemento) as total_elementos, 
            SUM(cantidad) as total_cantidad, 
            GROUP_CONCAT(observaciones SEPARATOR ", ") as observaciones_combinadas'
        )
        ->groupBy('id_despacho', 'num_seguimiento', 'id_quien_atendio', 'fecha_solicitud')
        ->orderBy('fecha_solicitud', 'asc')
        ->get();

        $despachosQuery = SolicitudAlmacen::where('estado_solicitud', 'ENVIADO')
            ->whereNull('fecha_respuesta');

        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $despachosQuery->whereIn('circuito', $circuitosUsuario);
        }

        $despachos = $despachosQuery->distinct('id_despacho')
            ->pluck('despacho', 'id_despacho');

        return view('Almacen.Solicitudes', compact('Solicitudes', 'despachos', 'despacho'));
    }

    /**
     * Tomar / Asignar una solicitud de almacén a la bandeja del usuario actual.
     * Valida obligatoriamente que la solicitud pertenezca al circuito del usuario.
     */
    public function tomarSolicitud(Request $request, $num_seguimiento)
    {
        $solicitudes = SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)
            ->where('estado_solicitud', 'ENVIADO')
            ->whereNull('fecha_respuesta')
            ->get();

        if ($solicitudes->isEmpty()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No se encontró la solicitud o ya fue finalizada.'
                ], 404);
            }
            return redirect()->route('almacen.Solicitudes')->with('error', 'No se encontró la solicitud o ya fue finalizada.');
        }

        $primera = $solicitudes->first();

        // 1. VALIDACIÓN ESTRICTA DE CIRCUITO
        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosUsuario = array_filter(array_map('trim', explode(',', $circuitosUpper)));

        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $circuitoSolicitud = mb_strtoupper(trim($primera->circuito ?? ''), 'UTF-8');
            if (!in_array($circuitoSolicitud, $circuitosUsuario)) {
                $msg = 'Acceso Denegado: Esta solicitud pertenece al circuito "' . ($primera->circuito ?: 'NO DEFINIDO') . '". Su usuario solo puede tomar solicitudes de su circuito asignado (' . $circuitosRaw . ').';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 403);
                }
                return redirect()->route('almacen.Solicitudes')->with('error', $msg);
            }
        }

        // 2. Validar si ya está siendo atendida por otro funcionario
        if (!empty($primera->id_quien_atendio) && $primera->id_quien_atendio != auth()->id()) {
            $msg = 'Esta solicitud ya está siendo atendida por: ' . ($primera->quien_atendio ?: 'otro funcionario');
            if ($request->ajax()) {
                return response()->json([
                    'success' => false, 
                    'message' => $msg
                ], 409);
            }
            return redirect()->route('almacen.Solicitudes')->with('warning', $msg);
        }

        // 3. Asignar al usuario autenticado
        $nombreCompleto = trim(auth()->user()->name . ' ' . (auth()->user()->lastname ?? ''));
        SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)
            ->where('estado_solicitud', 'ENVIADO')
            ->update([
                'id_quien_atendio' => auth()->id(),
                'quien_atendio' => $nombreCompleto,
            ]);

        $urlResolver = route('almacen.solicitudelemento.despacho', $num_seguimiento);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => '¡Solicitud asignada a su bandeja con éxito!',
                'quien_atendio' => $nombreCompleto,
                'url_resolver' => $urlResolver
            ]);
        }

        if ($request->has('tramitar') || $request->input('accion') === 'tramitar') {
            return redirect($urlResolver)->with('success', 'Ha tomado la solicitud N° ' . $num_seguimiento . ' con éxito. Ahora puede tramitarla.');
        }

        return redirect()->route('almacen.Solicitudes')->with('success', 'Ha tomado la solicitud N° ' . $num_seguimiento . ' con éxito. Ahora se encuentra en su bandeja de atención.');
    }

    /**
     * Liberar una solicitud de almacén para que quede disponible en el pool general.
     */
    public function liberarSolicitud(Request $request, $num_seguimiento)
    {
        $solicitudes = SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)
            ->where('estado_solicitud', 'ENVIADO')
            ->whereNull('fecha_respuesta')
            ->get();

        if ($solicitudes->isEmpty()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false, 
                    'message' => 'No se encontró la solicitud o ya fue finalizada.'
                ], 404);
            }
            return redirect()->route('almacen.Solicitudes')->with('error', 'No se encontró la solicitud o ya fue finalizada.');
        }

        $primera = $solicitudes->first();

        // Validar permisos de liberación
        $esAdminAlmacen = (auth()->user()->email === 'almacen@disajcali.gov.co' || (auth()->user()->id_rol ?? null) == 1);
        if ($primera->id_quien_atendio != auth()->id() && !$esAdminAlmacen) {
            $msg = 'Solo el funcionario asignado (' . ($primera->quien_atendio ?: 'quien la tomó') . ') o un administrador puede liberar esta solicitud.';
            if ($request->ajax()) {
                return response()->json([
                    'success' => false, 
                    'message' => $msg
                ], 403);
            }
            return redirect()->route('almacen.Solicitudes')->with('error', $msg);
        }

        SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)
            ->where('estado_solicitud', 'ENVIADO')
            ->update([
                'id_quien_atendio' => null,
                'quien_atendio' => null,
            ]);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Solicitud liberada exitosamente. Ahora cualquier funcionario puede tomarla.'
            ]);
        }

        return redirect()->route('almacen.Solicitudes')->with('success', 'Solicitud N° ' . $num_seguimiento . ' liberada. Ahora se encuentra disponible para cualquier funcionario.');
    }

    public function SolicitudDespacho(Request $request, $id)
    {
        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosUsuario = array_filter(array_map('trim', explode(',', $circuitosUpper)));

        $Solicitudes = SolicitudAlmacen::where('estado_solicitud', 'ENVIADO')
            ->where('num_seguimiento', $id)
            ->where('estado_solicitud', '!=', 'REALIZADO')
            ->select(
                'id_despacho',
                'num_seguimiento',
                'id',
                'elemento',
                'id_elemento',
                'cantidad',
                'fecha_solicitud',
                'observaciones',
                'cantidad_entregada',
                'cedula',
                'nombre',
                'apellido',
                'id_quien_atendio',
                'quien_atendio',
                'circuito',
                'despacho'
            )
            ->groupBy(
                'id_despacho',
                'num_seguimiento',
                'id',
                'elemento',
                'id_elemento',
                'cantidad',
                'fecha_solicitud',
                'observaciones',
                'cantidad_entregada',
                'cedula',
                'nombre',
                'apellido',
                'id_quien_atendio',
                'quien_atendio',
                'circuito',
                'despacho'
            )
            ->get();

        if ($Solicitudes->isEmpty()) {
            return redirect()->route('almacen.Solicitudes')->with('error', 'No se encontró la solicitud especificada o ya fue tramitada.');
        }

        $primera = $Solicitudes->first();

        // VALIDACIÓN ESTRICTA DE CIRCUITO
        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $circuitoSolicitud = mb_strtoupper(trim($primera->circuito ?? ''), 'UTF-8');
            if (!in_array($circuitoSolicitud, $circuitosUsuario)) {
                return redirect()->route('almacen.Solicitudes')->with('error', 'Acceso denegado: Esta solicitud pertenece al circuito "' . ($primera->circuito ?: 'NO DEFINIDO') . '". Su usuario solo puede atender solicitudes de su circuito asignado (' . $circuitosRaw . ').');
            }
        }

        // Verificar si puede atender la solicitud
        if (empty($primera->id_quien_atendio) || $primera->id_quien_atendio == auth()->user()->id) {
            $nombreCompleto = trim(auth()->user()->name . ' ' . (auth()->user()->lastname ?? ''));
            SolicitudAlmacen::where('num_seguimiento', $id)
                ->where('estado_solicitud', 'ENVIADO')
                ->update([
                    'id_quien_atendio' => auth()->user()->id,
                    'quien_atendio' => $nombreCompleto
                ]);
        } else {
            return redirect()->route('almacen.Solicitudes')->with('warning', 'ESTE REQUERIMIENTO YA ESTÁ SIENDO ATENDIDO POR: ' . ($primera->quien_atendio ?: 'OTRO FUNCIONARIO') . '.');
        }

        // Calcular disponibilidad si no es CALI
        if (auth()->user()->circuito_almacen != 'CALI') {
            $Solicitudes->each(function ($elemento) {
                $cantidadCircuito = InventarioCircuito::where('user_id', auth()->id())
                    ->where('inventario_general_id', $elemento->id_elemento)
                    ->sum('cantidad_disponible');

                $totalAsignado = SolicitudAlmacen::where('id_elemento', $elemento->id_elemento)
                    ->where('id_despacho', auth()->user()->codigo_oficina_apoyo)
                    ->sum('cantidad_entregada');

                $totalEntregado = SolicitudAlmacen::where('id_elemento', $elemento->id_elemento)
                    ->where('id_quien_atendio', auth()->id())
                    ->sum('cantidad_entregada');

                $elemento->disponible = max(0, ($cantidadCircuito + $totalAsignado) - $totalEntregado);
            });
        }

        $nombreDespacho = $Solicitudes->first()->NomDespacho?->nombreDespacho ?? ($Solicitudes->first()->despacho ?: 'Despacho No Identificado');

        return view('Almacen.Resolver', compact('Solicitudes', 'nombreDespacho'));
    }

    /**
     * MÓDULO DE SOLICITUD Y GASTO INTERNO DE ALMACÉN
     * Permite que el personal de almacén solicite insumos y registre su propio gasto interno.
     */
    public function gastoInternoIndex()
    {
        $circuitosRaw = auth()->user()->circuito_almacen ?? 'CALI';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosArray = array_filter(array_map('trim', explode(',', $circuitosUpper)));
        $circuito = $circuitosArray[0] ?? 'CALI';

        // Obtener inventario del circuito/almacén propio
        if ($circuito === 'CALI') {
            $inventario = InventarioAlmacen::where('status', 'Disponible')
                ->where('cantidad_final', '>', 0)
                ->orderBy('descripcion', 'ASC')
                ->get()
                ->map(function ($item) {
                    return (object) [
                        'inventario_id' => $item->inventario_id,
                        'descripcion' => $item->descripcion,
                        'stock' => $item->cantidad_final ?? 0,
                    ];
                });
        } else {
            $circuitosInv = InventarioCircuito::where('circuito', $circuito)
                ->where('status', 'Disponible')
                ->where('cantidad_disponible', '>', 0)
                ->with('almacen')
                ->get()
                ->map(function ($item) {
                    return (object) [
                        'inventario_id' => $item->inventario_general_id,
                        'descripcion' => $item->almacen->descripcion ?? ('Elemento #' . $item->inventario_general_id),
                        'stock' => $item->cantidad_disponible ?? 0,
                    ];
                });

            if ($circuitosInv->isEmpty()) {
                $inventario = InventarioAlmacen::where('status', 'Disponible')
                    ->where('cantidad_final', '>', 0)
                    ->orderBy('descripcion', 'ASC')
                    ->get()
                    ->map(function ($item) {
                        return (object) [
                            'inventario_id' => $item->inventario_id,
                            'descripcion' => $item->descripcion,
                            'stock' => $item->cantidad_final ?? 0,
                        ];
                    });
            } else {
                $inventario = $circuitosInv;
            }
        }

        $fecha = Carbon::now();
        $mes = $fecha->month;
        $userCedula = auth()->user()->cedula;

        // Ítems en borrador (pendientes por enviar) para este usuario en el mes actual
        $solicitudes = SolicitudAlmacen::where('id_despacho', $userCedula)
            ->where('mes_solicitud', $mes)
            ->whereNull('estado_solicitud')
            ->get();

        // Solicitudes / Gastos ya formalizados o en trámite este mes
        $gastosMes = SolicitudAlmacen::where('id_despacho', $userCedula)
            ->where('mes_solicitud', $mes)
            ->whereNotNull('num_seguimiento')
            ->orderBy('fecha_solicitud', 'desc')
            ->get();

        return view('Almacen.GastoInterno', compact('inventario', 'solicitudes', 'gastosMes', 'circuito'));
    }

    /**
     * Agregar elemento al borrador de gasto interno de almacén
     */
    public function gastoInternoSave(Request $request)
    {
        $this->validate($request, [
            'elemento' => 'required|string',
            'cantidad' => 'required|numeric|min:1',
        ]);

        $circuitosRaw = auth()->user()->circuito_almacen ?? 'CALI';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosArray = array_filter(array_map('trim', explode(',', $circuitosUpper)));
        $circuito = $circuitosArray[0] ?? 'CALI';

        $fecha = Carbon::now();
        $mes = $fecha->month;
        $userCedula = auth()->user()->cedula;

        $consulta = SolicitudAlmacen::where('elemento', $request->elemento)
            ->where('id_despacho', $userCedula)
            ->where('mes_solicitud', $mes)
            ->whereNull('estado_solicitud')
            ->first();

        if (!empty($consulta)) {
            return response()->json(['error' => 'Este elemento ya está agregado en el borrador de solicitud actual.']);
        }

        // Validar stock disponible en el inventario propio del almacén
        $stockDisponible = 0;
        $idElemento = 9999;

        if ($circuito === 'CALI') {
            $invItem = InventarioAlmacen::where('descripcion', $request->elemento)->first();
            if ($invItem) {
                $stockDisponible = $invItem->cantidad_final ?? 0;
                $idElemento = $invItem->inventario_id;
            }
        } else {
            $invCirc = InventarioCircuito::where('circuito', $circuito)
                ->whereHas('almacen', function($q) use ($request) {
                    $q->where('descripcion', $request->elemento);
                })
                ->first();
            if ($invCirc) {
                $stockDisponible = $invCirc->cantidad_disponible ?? 0;
                $idElemento = $invCirc->inventario_general_id;
            } else {
                $invItem = InventarioAlmacen::where('descripcion', $request->elemento)->first();
                if ($invItem) {
                    $stockDisponible = $invItem->cantidad_final ?? 0;
                    $idElemento = $invItem->inventario_id;
                }
            }
        }

        if ($request->elemento !== 'OTRO' && $stockDisponible > 0 && $request->cantidad > $stockDisponible) {
            return response()->json([
                'error' => "La cantidad solicitada ({$request->cantidad}) supera el stock disponible en el inventario de su almacén ({$stockDisponible})."
            ]);
        }

        $solicitud = new SolicitudAlmacen();
        $solicitud->id_elemento = $idElemento;
        $solicitud->elemento = $request->elemento;
        $solicitud->cantidad = $request->cantidad;
        $solicitud->observaciones = $request->observaciones ?: 'Gasto interno oficina de almacén';
        $solicitud->id_despacho = $userCedula;
        $solicitud->despacho = 'OFICINA ALMACÉN - ' . $circuito . ' (GASTO INTERNO)';
        $solicitud->circuito = $circuito;
        $solicitud->correo_despacho = auth()->user()->email;
        $solicitud->mes_solicitud = $mes;
        $solicitud->fecha_solicitud = $fecha;
        $solicitud->estado_solicitud = null; // Borrador
        $solicitud->save();

        return response()->json($solicitud);
    }

    /**
     * Eliminar ítem del borrador de gasto interno
     */
    public function gastoInternoDelete($id)
    {
        $item = SolicitudAlmacen::where('id', $id)
            ->where('id_despacho', auth()->user()->cedula)
            ->whereNull('estado_solicitud')
            ->first();

        if ($item) {
            $item->delete();
            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false, 'message' => 'No se encontró el elemento a eliminar.'], 404);
    }

    /**
     * Formalizar y registrar la solicitud de gasto interno
     */
    public function gastoInternoFinalizar(Request $request)
    {
        $this->validate($request, [
            'cedula' => 'required',
            'nombre' => 'required|string',
            'apellido' => 'required|string',
        ]);

        $userCedula = auth()->user()->cedula;
        $fechaActual = Carbon::now();
        $mes = $fechaActual->month;

        // Fecha de respuesta (columna oficial en la tabla solicitudes_almacen)
        $fechaRespuesta = $request->filled('fecha_respuesta')
            ? Carbon::parse($request->fecha_respuesta)
            : $fechaActual;

        $solicitudes = SolicitudAlmacen::where('id_despacho', $userCedula)
            ->where('mes_solicitud', $mes)
            ->whereNull('estado_solicitud')
            ->get();

        if ($solicitudes->isEmpty()) {
            return redirect()->back()->with('error', 'No tiene elementos en el borrador para registrar.');
        }

        $circuitosRaw = auth()->user()->circuito_almacen ?? 'CALI';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuitosArray = array_filter(array_map('trim', explode(',', $circuitosUpper)));
        $circuito = $circuitosArray[0] ?? 'CALI';

        // Generar código de seguimiento
        $key = 'GAS-' . strtoupper(substr($circuito, 0, 3)) . '-' . date('Ym') . '-' . mt_rand(1000, 9999);
        $tipoGasto = $request->input('tipo_gasto', 'inmediato');
        $cantidadesEntregadas = $request->input('cantidad_entregada', []);

        DB::beginTransaction();
        try {
            foreach ($solicitudes as $item) {
                // Cantidad entregada sugerida o personalizada
                $cantPedida = intval($item->cantidad);
                $cantEntregada = isset($cantidadesEntregadas[$item->id]) && is_numeric($cantidadesEntregadas[$item->id]) && intval($cantidadesEntregadas[$item->id]) > 0
                    ? intval($cantidadesEntregadas[$item->id])
                    : $cantPedida;

                if ($tipoGasto === 'inmediato') {
                    // Descontar del inventario del circuito/almacén correspondiente según la cantidad entregada
                    $cantADescontar = $cantEntregada;

                    if ($circuito === 'CALI') {
                        $invAlm = InventarioAlmacen::where('inventario_id', $item->id_elemento)
                            ->orWhere('descripcion', $item->elemento)
                            ->first();
                        if ($invAlm) {
                            $invAlm->cantidad_final = max(0, ($invAlm->cantidad_final ?? 0) - $cantADescontar);
                            if ($invAlm->cantidad_final <= 0) {
                                $invAlm->status = 'Agotado';
                            }
                            $invAlm->save();
                        }
                    } else {
                        $invCirc = InventarioCircuito::where('circuito', $circuito)
                            ->where(function ($q) use ($item) {
                                $q->where('inventario_general_id', $item->id_elemento)
                                  ->orWhere('user_id', auth()->id());
                            })
                            ->first();

                        if ($invCirc) {
                            $invCirc->cantidad_disponible = max(0, ($invCirc->cantidad_disponible ?? 0) - $cantADescontar);
                            if ($invCirc->cantidad_disponible <= 0) {
                                $invCirc->status = 'Agotado';
                            }
                            $invCirc->save();
                        } else {
                            $invAlm = InventarioAlmacen::where('inventario_id', $item->id_elemento)
                                ->orWhere('descripcion', $item->elemento)
                                ->first();
                            if ($invAlm) {
                                $invAlm->cantidad_final = max(0, ($invAlm->cantidad_final ?? 0) - $cantADescontar);
                                if ($invAlm->cantidad_final <= 0) {
                                    $invAlm->status = 'Agotado';
                                }
                                $invAlm->save();
                            }
                        }
                    }

                    // Registrar como gasto formalizado y legalizado con fecha_respuesta y demás datos sugeridos
                    $item->estado_solicitud = 'ENVIADO';
                    $item->num_seguimiento = $key;
                    $item->cedula = $request->cedula;
                    $item->nombre = $request->nombre;
                    $item->apellido = $request->apellido;
                    $item->cantidad_entregada = $cantEntregada;
                    $item->fecha_respuesta = $fechaRespuesta;
                    $item->id_quien_atendio = auth()->id();
                    $item->quien_atendio = trim(auth()->user()->name . ' ' . (auth()->user()->lastname ?? ''));
                    $item->correo_despacho = auth()->user()->email ?? $item->correo_despacho;
                    $item->circuito = $circuito;
                    $item->despacho = 'OFICINA ALMACÉN - ' . $circuito . ' (GASTO INTERNO)';
                    $item->observacion_cierre = $request->observaciones ?: ('Gasto interno de consumo de oficina de almacén ' . $circuito);
                    $item->save();
                } else {
                    // Enviar como solicitud interna pendiente en la bandeja del mismo circuito del almacén
                    $item->estado_solicitud = 'ENVIADO';
                    $item->num_seguimiento = $key;
                    $item->cedula = $request->cedula;
                    $item->nombre = $request->nombre;
                    $item->apellido = $request->apellido;
                    $item->circuito = $circuito;
                    $item->correo_despacho = auth()->user()->email ?? $item->correo_despacho;
                    $item->fecha_solicitud = Carbon::now()->toDateString();
                    $item->fecha_respuesta = null;
                    $item->id_quien_atendio = null;
                    $item->quien_atendio = null;
                    $item->cantidad_entregada = null;
                    if ($request->filled('observaciones')) {
                        $item->observaciones = $request->observaciones;
                    }
                    $item->despacho = 'OFICINA ALMACÉN - ' . $circuito . ' (PEDIDO INTERNO)';
                    $item->save();
                }
            }

            DB::commit();

            if ($tipoGasto === 'inmediato') {
                return redirect()->route('almacen.gasto.index')->with('success', 'Gasto interno de almacén registrado, descontado de inventario y legalizado exitosamente con el código: ' . $key);
            } else {
                return redirect()->route('almacen.Solicitudes')->with('success', 'Solicitud interna de insumos creada para el circuito ' . $circuito . ' con el N° de seguimiento: ' . $key . '. Ya se encuentra disponible en amarillo en Solicitudes Pendientes para ser gestionada.');
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Error al registrar el gasto de almacén: ' . $e->getMessage());
        }
    }

    /**
     * Historial de solicitudes y gastos internos de almacén
     */
    public function gastoInternoHistorico(Request $request)
    {
        $userCedula = auth()->user()->cedula;

        $solicitudes = SolicitudAlmacen::where('id_despacho', $userCedula)
            ->whereNotNull('num_seguimiento')
            ->orderBy('fecha_solicitud', 'desc')
            ->get()
            ->groupBy('num_seguimiento');

        return view('Almacen.HistoricoGasto', compact('solicitudes'));
    }

    
    
    public function Historial(Request $request)
    {
        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuito = array_filter(array_map('trim', explode(',', $circuitosUpper)));

        $meses = [
            '1' => 'ENERO', '2' => 'FEBRERO', '3' => 'MARZO', '4' => 'ABRIL',
            '5' => 'MAYO', '6' => 'JUNIO', '7' => 'JULIO', '8' => 'AGOSTO',
            '9' => 'SEPTIEMBRE', '10' => 'OCTUBRE', '11' => 'NOVIEMBRE', '12' => 'DICIEMBRE'
        ];

        // Obtener el año del primer registro y generar la secuencia consecutiva hasta el año actual
        $primerAnio = SolicitudAlmacen::whereNotNull('fecha_solicitud')
            ->selectRaw('MIN(YEAR(fecha_solicitud)) as min_anio')
            ->value('min_anio');

        if (!$primerAnio) {
            $primerAnio = 2024;
        }

        $anioActual = (int) date('Y');
        $minAnio = min((int) $primerAnio, $anioActual);
        $maxAnio = max((int) $primerAnio, $anioActual);

        // Rango de años consecutivos en orden descendente (ej: 2026, 2025, 2024)
        $anios = range($maxAnio, $minAnio);

        // Despachos disponibles para el usuario
        $despachosQuery = SolicitudAlmacen::where('estado_solicitud', 'ENVIADO')
            ->whereNotNull('num_seguimiento');

        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $despachosQuery->whereIn('circuito', $circuito);
        }

        $despachos = $despachosQuery->distinct('id_despacho')->pluck('despacho', 'id_despacho');

        // Construcción de la consulta para el listado de histórico
        $query = SolicitudAlmacen::where('estado_solicitud', 'ENVIADO')
            ->whereNotNull('num_seguimiento');

        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $query->whereIn('circuito', $circuito);
        }

        // Filtro por Despacho
        if ($request->filled('despacho')) {
            $query->where('id_despacho', $request->despacho);
        }

        // Filtro por Año
        if ($request->filled('anio')) {
            $query->whereYear('fecha_solicitud', $request->anio);
        }

        // Filtro por Mes
        if ($request->filled('mes')) {
            $query->where('mes_solicitud', $request->mes);
        }

        $despacho = $request->despacho;
        $mes = $request->mes;
        $anio = $request->anio;

        $totalRegistros = (clone $query)->count();

        $Solicitudes = $query->select(
            'id', 'id_despacho', 'despacho', 'num_seguimiento', 'elemento',
            'id_elemento', 'cantidad', 'fecha_solicitud', 'observaciones',
            'observacion_cierre', 'cantidad_entregada', 'quien_atendio',
            'fecha_respuesta', 'circuito'
        )
        ->orderBy('fecha_solicitud', 'desc')
        ->get()
        ->groupBy(['id_despacho', 'num_seguimiento']);

        return view('Almacen.Historico', compact(
            'Solicitudes', 'despachos', 'despacho', 'meses', 'mes', 'anios', 'anio', 'totalRegistros'
        ));
    }
    
    
    
     public function generateCsv($num_seguimiento)
    {
        // Filtrar las solicitudes por número de seguimiento
        $solicitudes = SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)->get();

        // Verificar si hay solicitudes
        if ($solicitudes->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron solicitudes con ese número de seguimiento.');
        }
        //dd($solicitudes);
        
        // Validar que todas las solicitudes tengan cantidad entregada
        foreach ($solicitudes as $solicitud) {
            if ($solicitud->cantidad_entregada === null || $solicitud->cantidad_entregada === '') {
                return redirect()->back()->with('error', 'Debe completarse todos los campos de cantidad entregada.');
            }
        }
        

        // Construir el contenido del archivo con formato tabulado
            $contenido = '';
            foreach ($solicitudes as $solicitud) {
                $contenido .= "{$solicitud->id_elemento}\t{$solicitud->cantidad_entregada}\t{$solicitud->id_despacho}\n";
            }
        
            // Nombre y ruta del archivo
            $fileName = "solicitudes_{$num_seguimiento}.txt";
            $filePath = storage_path("app/public/{$fileName}");
        
            // Guardar el contenido en el archivo
            file_put_contents($filePath, $contenido);
        
            // Retornar el archivo para su descarga y eliminarlo después del envío
            return Response::download($filePath)->deleteFileAfterSend(true);
    }
    
    public function generateCsvPedido($num_seguimiento)
    {
        // Obtener las solicitudes filtradas por número de seguimiento
        $solicitudes = SolicitudAlmacen::where('num_seguimiento', $num_seguimiento)
        ->where('estado_solicitud', "ENVIADO")
        ->get();
        //dd($solicitudes);

        // Verificar si hay solicitudes
        if ($solicitudes->isEmpty()) {
            return redirect()->back()->with('error', 'No se encontraron solicitudes con ese número de seguimiento.');
        }

        // Validar que todas las solicitudes tengan cantidad entregada
        foreach ($solicitudes as $solicitud) {
            if (empty($solicitud->cantidad_entregada)) {
                return redirect()->back()->with('error', 'Debe completarse todos los campos de cantidad entregada.');
            }
        }

        // Crear el contenido del archivo
        // Construir el contenido del archivo con formato tabulado
        $contenido = '';
        foreach ($solicitudes as $solicitud) {
            $contenido .= "{$solicitud->id_elemento}\t{$solicitud->cantidad_entregada}\t{$solicitud->id_despacho}\n";
        }
    
        // Nombre y ruta del archivo
        $fileName = "solicitudes_{$num_seguimiento}.txt";
        $filePath = storage_path("app/public/{$fileName}");
    
        // Guardar el contenido en el archivo
        file_put_contents($filePath, $contenido);
    
        // Retornar el archivo para su descarga y eliminarlo después del envío
        return Response::download($filePath)->deleteFileAfterSend(true);
    }
    
   
    
    
    
    public function Elementos()
    {
        $elementos= InventarioAlmacen::all();
       // ->get();
        //dd($elementos);
        return view('Almacen.Elementos',compact('elementos'));
    }
    
    public function cambiarEstado(Request $request)
        {
            $elemento = InventarioAlmacen::find($request->id);
            if ($elemento) {
                $elemento->status = $request->estado;
                $elemento->save();
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }
    
    
    // AlmacenController.php
    public function updateCantidad(Request $request)
    {
       /* if( auth()->user()->circuito_almacen != "CALI"){
          $solicitud = SolicitudAlmacen::find($request->id);  
          
          $elemento = InventarioCircuito::where('inventario_general_id', $solicitud->id_elemento)
            ->where('user_id',  auth()->user()->id)
            ->select('cantidad_disponible')
            ->first();
          
          //dd($solicitud,$elemento);
          if ($elemento && $elemento->cantidad_disponible < $request->cantidad_entregada) {
                return response()->json([
                    'success' => false,
                    'message' => 'No está disponible la cantidad solicitada de: ' . $solicitud->elemento. '.   Hay disponible '.$elemento->cantidad_disponible
                ]);
            }
            
        }*/
        
        
        $solicitud = SolicitudAlmacen::find($request->id);
        $solicitud->cantidad_entregada = $request->cantidad_entregada;
        $solicitud->save();
    
        return response()->json([
            'success' => true,
            'message' => 'Elemento Asignado']);
    }
    
    
    
    public function sendEmail(Request $request)
    {
        
        //dd($request->all());
        
        $fecha = Carbon::now();
        $mes = $fecha->month;
        $circuitos =  auth()->user()->circuito_almacen;
        
        $circuito = explode(',',$circuitos);
        
        //dd($circuito[0]);
        
        
        
        $validatedData = $request->validate([
            'despacho_id' => 'required',
            'seguimiento' => 'required',
            'observaciones' => 'required|string',
        ]);
        
        DB::beginTransaction();
        try{   

        $user =$request->despacho_id;
        $observaciones = $request->observaciones;
        
        
         
         
         /*$Solicitud = SolicitudAlmacen::where('id_despacho',$user)
           // ->where('mes_solicitud', $mes)
            ->where('estado_solicitud', 'ENVIADO')
            //->where('num_seguimiento',$request->id)
            ->where('fecha_respuesta',null)
            ->whereIn('num_seguimiento',$request->id)
            ->get();*/
            
        $Solicitud = SolicitudAlmacen::where('num_seguimiento',$request->id)
           // ->where('mes_solicitud', $mes)
            ->where('estado_solicitud', 'ENVIADO')
            ->get();
            
        //dd($Solicitud);
        
        if($Solicitud->isEmpty()){
           return redirect()->route('almacen.Solicitudes')->with('error', 'La Solicitud ya se soluciono.'); 
        }
         
            // Actualizar el estado de las solicitudes
            $solicitudFinal = SolicitudAlmacen::where('num_seguimiento',$request->id)
                //->where('mes_solicitud', $mes)
                ->where('estado_solicitud', 'ENVIADO')
                ->update(['fecha_respuesta' => $fecha,
                          'quien_atendio'=> auth()->user()->name,
                          'id_quien_atendio'=> auth()->user()->id,
                          'observacion_cierre'=>$request->observaciones]);

            // Descontar inventario si es solicitud o gasto interno propio de almacén
            foreach ($Solicitud as $itemSol) {
                $cantDesc = $itemSol->cantidad_entregada ?? $itemSol->cantidad;
                if ($cantDesc > 0 && (str_contains($itemSol->despacho ?? '', 'ALMACÉN') || str_starts_with($itemSol->num_seguimiento ?? '', 'GAS-'))) {
                    if (($itemSol->circuito ?? '') === 'CALI') {
                        $invAlm = InventarioAlmacen::where('inventario_id', $itemSol->id_elemento)
                            ->orWhere('descripcion', $itemSol->elemento)
                            ->first();
                        if ($invAlm) {
                            $invAlm->cantidad_final = max(0, ($invAlm->cantidad_final ?? 0) - $cantDesc);
                            if ($invAlm->cantidad_final <= 0) {
                                $invAlm->status = 'Agotado';
                            }
                            $invAlm->save();
                        }
                    } else {
                        $invCirc = InventarioCircuito::where('circuito', $itemSol->circuito)
                            ->where('inventario_general_id', $itemSol->id_elemento)
                            ->first();
                        if ($invCirc) {
                            $invCirc->cantidad_disponible = max(0, ($invCirc->cantidad_disponible ?? 0) - $cantDesc);
                            if ($invCirc->cantidad_disponible <= 0) {
                                $invCirc->status = 'Agotado';
                            }
                            $invCirc->save();
                        }
                    }
                }
            }
        
          
                
         $Solici = SolicitudAlmacen::where('id_despacho',$user)
           // ->where('mes_solicitud', $mes)
           // ->where('estado_solicitud', 'ENVIADO')
            ->first(); 
         // dd($solicitudFinal,$Solici);
            
         $nombreDespacho = $Solici?->NomDespacho?->nombreDespacho ?? ($Solici?->despacho ?? 'Oficina de Almacén');
        //$email = 'gmstdesajvalle3@cendoj.ramajudicial.gov.co';
        $email = $Solici?->correo_despacho ?? auth()->user()->email;
        $elementos = $Solicitud->toArray();
        
        //$mailOficina = SolicitudAlmacen::Oficinas($circuito[0]);
        $mailOficina ="gmstdesajvalle3@cendoj.ramajudicial.gov.co";
        
       //dd($mailOficina);
       
        // Enviar el correo utilizando un Mailable
      //  Mail::to([$email,$mailOficina])->send(new NotificacionEntregaAlmacen($elementos, $nombreDespacho,$observaciones));
        
        //
        
        DB::commit();
        
      return redirect()->route('almacen.Solicitudes')->with('success', 'Correo enviado exitosamente.');
         
        
        
        
        }catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', "Se presento un error, informe a soporte ".$e->getMessage())->withInput();
        } catch (\Throwable $e) {
            DB::rollback();
            return back()->with('error', "Se presento un error, informe a soporte ".$e->getMessage())->withInput();
        }
        
        
    }
    
    
    
    
      //DESCARGAR FACTURA DE CUMPLIMIENTO / EXCEL DE SOLICITUDES
    public function solicitudExcel(Request $request){
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuito = array_filter(array_map('trim', explode(',', $circuitosUpper)));
        
        $fecha = Carbon::now();
        $mes = $fecha->month;
        
        $solicitudes = SolicitudAlmacen::select(
            'id', 'num_seguimiento', 'id_despacho', 'despacho', 'circuito',
            'id_elemento', 'elemento', 'cantidad', 'cantidad_entregada',
            'fecha_solicitud', 'fecha_respuesta', 'observaciones',
            'observacion_cierre', 'cedula', 'nombre', 'apellido', 'quien_atendio'
        )
        ->whereNull('num_seguimiento')
        ->whereNull('fecha_respuesta')
        ->where('mes_solicitud', $mes);
         
        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $solicitudes->whereIn('circuito', $circuito);
        }

        if ($request->filled('despacho')) {
            $solicitudes->where('id_despacho', $request->despacho);
        }

        if (!$solicitudes->exists()) {
            return back()->with('error', 'No hay información para descargar.');  
        }

        return (new AlmacenExport($solicitudes))->download('Solicitud_Elementos_' . date('Ymd_His') . '.xlsx', \Maatwebsite\Excel\Excel::XLSX);
    }

    //DESCARGAR EXCEL DEL HISTORIAL (POR MES, POR AÑO O COMPLETO)
    public function solicitudExcelHistorial(Request $request){
        ini_set('memory_limit', '1024M');
        set_time_limit(300);

        $circuitosRaw = auth()->user()->circuito_almacen ?? '';
        $circuitosUpper = mb_strtoupper(trim($circuitosRaw), 'UTF-8');
        $circuito = array_filter(array_map('trim', explode(',', $circuitosUpper)));

        $query = SolicitudAlmacen::select(
            'id', 'num_seguimiento', 'id_despacho', 'despacho', 'circuito',
            'id_elemento', 'elemento', 'cantidad', 'cantidad_entregada',
            'fecha_solicitud', 'fecha_respuesta', 'observaciones',
            'observacion_cierre', 'cedula', 'nombre', 'apellido', 'quien_atendio'
        );

        $tipoDescarga = $request->input('tipo_descarga');

        // Si no es descarga absoluta de todo, priorizar solicitudes con seguimiento
        if ($tipoDescarga !== 'todo') {
            $query->whereNotNull('num_seguimiento');
        }

        // Restringir por circuito del usuario autenticado (ej: CALI solo descarga CALI)
        if (!empty($circuitosUpper) && $circuitosUpper !== 'TODOS') {
            $query->whereIn('circuito', $circuito);
        }

        if ($request->filled('despacho')) {
            $query->where('id_despacho', $request->despacho);
        }

        $nombrePartes = ['Historico_Almacen'];

        if ($tipoDescarga === 'todo') {
            $nombrePartes[] = 'Todos_Los_Registros';
        } elseif ($tipoDescarga === 'anio') {
            if ($request->filled('anio')) {
                $query->whereYear('fecha_solicitud', $request->anio);
                $nombrePartes[] = 'Anio_' . $request->anio;
            } else {
                $nombrePartes[] = 'Todos_Los_Registros';
            }
        } else {
            if ($request->filled('anio')) {
                $query->whereYear('fecha_solicitud', $request->anio);
                $nombrePartes[] = 'Anio_' . $request->anio;
            }

            if ($request->filled('mes')) {
                $query->where('mes_solicitud', $request->mes);
                $nombrePartes[] = 'Mes_' . $request->mes;
            }

            if (!$request->filled('anio') && !$request->filled('mes')) {
                $nombrePartes[] = 'Todos_Los_Registros';
            }
        }

        $nombrePartes[] = date('Ymd_His');
        $nombreArchivo = implode('_', $nombrePartes);

        if (!$query->exists()) {
            return back()->with('error', 'No se encontraron registros con los filtros seleccionados para descargar.');  
        }

        $query->orderBy('fecha_solicitud', 'desc');

        // Intentar exportación con Maatwebsite Excel
        try {
            if ($request->formato === 'csv') {
                return (new AlmacenExport($query))->download($nombreArchivo . '.csv', \Maatwebsite\Excel\Excel::CSV);
            }

            return (new AlmacenExport($query))->download($nombreArchivo . '.xlsx', \Maatwebsite\Excel\Excel::XLSX);
        } catch (\Throwable $e) {
            // Fallback directo con streaming CSV: 100% garantizado sin consumir memoria RAM ni depender de librerías externas
            return response()->streamDownload(function () use ($query) {
                $handle = fopen('php://output', 'w');
                // Agregar BOM UTF-8 para que Excel reconozca tildes y caracteres especiales directamente
                fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

                fputcsv($handle, [
                    "NUMERO SEGUIMIENTO",
                    "DESPACHO ID",
                    "DESPACHO",
                    "CIRCUITO",
                    "ID ELEMENTO",
                    "ELEMENTO",
                    "CANTIDAD SOLICITADA",
                    "CANTIDAD ENTREGADA",
                    "FECHA SOLICITUD",
                    "FECHA RESPUESTA",
                    "OBSERVACIONES",
                    "OBSERVACION CIERRE",
                    "TITULAR DESPACHO CEDULA",
                    "TITULAR DESPACHO NOMBRE",
                    "TITULAR DESPACHO APELLIDO",
                    "QUIEN ATENDIÓ"
                ], ';');

                $query->chunk(500, function ($filas) use ($handle) {
                    foreach ($filas as $row) {
                        fputcsv($handle, [
                            $row->num_seguimiento ?? 'S/N',
                            $row->id_despacho ?? '',
                            $row->despacho ?? '',
                            $row->circuito ?? '',
                            $row->id_elemento ?? '',
                            $row->elemento ?? '',
                            $row->cantidad ?? 0,
                            $row->cantidad_entregada ?? 0,
                            $row->fecha_solicitud ?? '',
                            $row->fecha_respuesta ?? '',
                            $row->observaciones ?? '',
                            $row->observacion_cierre ?? '',
                            $row->cedula ?? '',
                            $row->nombre ?? '',
                            $row->apellido ?? '',
                            $row->quien_atendio ?? '',
                        ], ';');
                    }
                });

                fclose($handle);
            }, $nombreArchivo . '.csv', [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$nombreArchivo}.csv\"",
            ]);
        }
    }
    
    public function indexExcel()
    {
        return view('Almacen.IndexExcel');
    }

    public function importarExcel(Request $request)
    {
         try {
            $request->validate([
                'archivo' => 'required|file|mimes:xlsx,xls,csv'
            ]);
    
            // Verifica que el archivo exista físicamente
            if (!$request->hasFile('archivo')) {
                return redirect()->back()->with('error', 'No se ha cargado ningún archivo.');
            }
            
            dd($request->hasFile('archivo'));
    
            Excel::import(new InventarioAlmacenImport, $request->file('archivo'));
    
            return redirect()->back()->with('success', 'Inventario actualizado correctamente.');
    
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            foreach ($failures as $failure) {
                Log::error('Error en importación Excel fila ' . $failure->row() . ': ' . implode(', ', $failure->errors()));
            }
            return redirect()->back()->with('error', 'Error de validación en el archivo Excel.');
    
        } catch (\Throwable $e) {
            Log::error('Error al importar Excel: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
    
            return redirect()->back()->with('error', 'Ocurrió un error durante la importación. Revisa el log.');
        }
    }
    
    
    
    //elementos de los circuito  
    public function ElementoCircuito(Request $request){
        // Obtener todos los inventarios ordenados
        $inventarios = InventarioAlmacen::orderBy('descripcion', 'ASC')->get();
        
        // Obtener elementos asignados al usuario actual
        $elementos = InventarioCircuito::where('user_id', auth()->id())
            ->whereHas('inventario')
            ->with('inventario')
            ->get();
            
        //dd($elementos);
            
         // Calcular disponibilidad para cada inventario
        $elementos->each(function ($elemento) {
            // Sumar todas las cantidades ASIGNADAS DESDE ALMACEN CALI para este elemento (de la tabla despachos)
            $totalAsignado = SolicitudAlmacen::where('id_elemento', $elemento->id)
            ->where('id_despacho', auth()->user()->codigo_oficina_apoyo)
                ->sum('cantidad_entregada');
                
            // Sumar todas las cantidades ENTREGADAS A LOS JUZGADOS DE LOS CIRCUITOS (de la tabla inventario_circuito)
            $totalEntregado = SolicitudAlmacen::where('id_elemento', $elemento->id)
            ->where('id_quien_atendio', auth()->id())
            ->sum('cantidad_entregada');
            
            
                
            // Calcular disponibilidad
            $elemento->disponible = max(0, ($elemento->cantidad_disponible + $totalAsignado) - $totalEntregado);
        });    
        
        //dd($elementos);
            
    //dd($elementos);
        return view('Almacen.ElementosCircuito', compact('inventarios','elementos'));
    }
    
     public function ElementoCircuitoSave(Request $request){
         
        $request->validate([
            'inventario_general_id' => 'nullable|exists:inventarios_almacen,inventario_id',
            'nuevo_codigo' => 'nullable|required_without:inventario_general_id',
            'nueva_descripcion' => 'nullable|required_with:nuevo_codigo',
            'cantidad_disponible' => 'required|integer|min:0',
            //'circuito' => 'required|string|max:100',
        ]);
        
        //dd($request->all(), auth()->user()->circuito);

        // Si el usuario seleccionó "otro", creamos un nuevo registro en inventarios_almacen
        if ($request->inventario_general_id == '1000000') {
            $nuevo = InventarioAlmacen::create([
                'inventario_id' => $request->nuevo_codigo,
                'codigo_interno' => $request->nuevo_codigo,
                'descripcion' => $request->nueva_descripcion,
                'cantidad_final' => $request->cantidad_disponible,
                'status' => 'No_Disponible',
            ]);
            $inventario_general_id = $nuevo->inventario_id;
        } else {
            $inventario_general_id = $request->inventario_general_id;
        }

        InventarioCircuito::updateOrCreate(
            [
                'inventario_general_id' => $inventario_general_id,
                'circuito' =>  auth()->user()->circuito,
            ],
            [
                'user_id' => auth()->id(),
                'cantidad_disponible' => $request->cantidad_disponible,
                'status' => 'Disponible'
            ]
        );

        return redirect()->back()->with('success', 'Inventario registrado correctamente.');
    }
     public function cambiarEstadoCircuito(Request $request)
        {
            $elemento = InventarioCircuito::find($request->id);
            if ($elemento) {
                $elemento->status = $request->estado;
                $elemento->save();
                return response()->json(['success' => true]);
            }
            return response()->json(['success' => false]);
        }
    
    
    
    public function dashboard(Request $request)
    {
        $query = SolicitudAlmacen::query();
        
        // Aplicar filtros
        $this->applyFilters($query, $request);
        
        $solicitudes = $query->orderBy('fecha_solicitud', 'desc')->paginate(20);
        
        // Obtener estadísticas
        $estadisticas = $this->getStatistics($request);
        
        // En el método dashboard, antes del return view, agregar:
        $despachos = SolicitudAlmacen::select('despacho')
            ->distinct()
            ->orderBy('despacho')
            ->pluck('despacho');
        
        $circuitos = SolicitudAlmacen::select('circuito')
            ->distinct()
            ->orderBy('circuito')
            ->pluck('circuito');
        
        return view('Almacen.dashboard', compact('solicitudes', 'estadisticas', 'despachos', 'circuitos'));
    }
    
    protected function applyFilters($query, $request)
    {
        // Filtro por fechas
        if ($request->filled('fecha_inicio')) {
            $query->where('fecha_solicitud', '>=', $request->fecha_inicio);
        }
        
        if ($request->filled('fecha_fin')) {
            $query->where('fecha_solicitud', '<=', $request->fecha_fin);
        }
        
        // Filtro por elemento
        if ($request->filled('elemento')) {
            $query->where('elemento', 'like', '%'.$request->elemento.'%');
        }
        
        // Filtro por estado (simplificado)
        if ($request->filled('estado')) {
            if ($request->estado == 'ENVIADO') {
                $query->where('estado_solicitud', 'ENVIADO');
            } elseif ($request->estado == 'NO_ENVIADO') {
                $query->whereNull('estado_solicitud');
            }
        }
        
        // Filtro por despacho
        if ($request->filled('despacho')) {
            $query->where('despacho', 'like', '%'.$request->despacho.'%');
        }
        
        // Filtro por mes
        if ($request->filled('mes')) {
            $query->where('mes_solicitud', $request->mes);
        }
        
        // Filtro por circuito
        if ($request->filled('circuito')) {
            $query->where('circuito', $request->circuito);
        }
        
        // Filtro por entrega
        if ($request->filled('entrega')) {
            if ($request->entrega == 'ENTREGADO') {
                $query->whereNotNull('quien_atendio');
            } elseif ($request->entrega == 'NO_ENTREGADO') {
                $query->whereNull('quien_atendio');
            }
        }
    }
    
    protected function getStatistics($request)
    {
        $baseQuery = SolicitudAlmacen::query();
        $this->applyFilters($baseQuery, $request);
        
        return [
            'total' => $baseQuery->count(),
            'enviadas' => $baseQuery->clone()->where('estado_solicitud', 'ENVIADO')->count(),
            'no_enviadas' => $baseQuery->clone()->whereNull('estado_solicitud')->count(),
            'entregadas' => $baseQuery->clone()->whereNotNull('quien_atendio')->count(),
            'no_entregadas' => $baseQuery->clone()->whereNull('quien_atendio')->count(),
            'por_mes' => $this->getSolicitudesPorMes($baseQuery),
            'por_elemento' => $this->getSolicitudesPorElemento($baseQuery),
            'por_despacho' => $this->getSolicitudesPorDespacho($baseQuery),
            'por_circuito' => $this->getSolicitudesPorCircuito($baseQuery),
        ];
    }
    
    protected function getSolicitudesPorMes($baseQuery)
    {
        return $baseQuery->clone()
            ->select(
                DB::raw('mes_solicitud as mes'),
                DB::raw('count(*) as total'),
                DB::raw('sum(case when estado_solicitud = "ENVIADO" then 1 else 0 end) as enviadas'),
                DB::raw('sum(case when estado_solicitud is null then 1 else 0 end) as no_enviadas'),
                DB::raw('sum(case when quien_atendio is not null then 1 else 0 end) as entregadas'),
                DB::raw('sum(case when quien_atendio is null then 1 else 0 end) as no_entregadas')
            )
            ->groupBy('mes_solicitud')
            ->orderBy('mes_solicitud')
            ->get();
    }
    
    protected function getSolicitudesPorElemento($baseQuery)
    {
        return $baseQuery->clone()
            ->select(
                'elemento',
                DB::raw('count(*) as total'),
                DB::raw('sum(cantidad) as cantidad_total'),
                DB::raw('sum(cantidad_entregada) as cantidad_entregada'),
                DB::raw('sum(case when estado_solicitud = "ENVIADO" then 1 else 0 end) as enviadas'),
                DB::raw('sum(case when estado_solicitud is null then 1 else 0 end) as no_enviadas'),
                DB::raw('sum(case when quien_atendio is not null then 1 else 0 end) as entregadas'),
                DB::raw('sum(case when quien_atendio is null then 1 else 0 end) as no_entregadas')
            )
            ->groupBy('elemento')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
    }
    
    protected function getSolicitudesPorDespacho($baseQuery)
    {
        return $baseQuery->clone()
            ->select(
                'despacho',
                'circuito',
                DB::raw('count(*) as total'),
                DB::raw('sum(case when estado_solicitud = "ENVIADO" then 1 else 0 end) as enviadas'),
                DB::raw('sum(case when estado_solicitud is null then 1 else 0 end) as no_enviadas'),
                DB::raw('sum(case when quien_atendio is not null then 1 else 0 end) as entregadas'),
                DB::raw('sum(case when quien_atendio is null then 1 else 0 end) as no_entregadas')
            )
            ->groupBy('despacho', 'circuito')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();
    }
    
    protected function getSolicitudesPorCircuito($baseQuery)
    {
        return $baseQuery->clone()
            ->select(
                'circuito',
                DB::raw('count(*) as total'),
                DB::raw('sum(case when estado_solicitud = "ENVIADO" then 1 else 0 end) as enviadas'),
                DB::raw('sum(case when estado_solicitud is null then 1 else 0 end) as no_enviadas'),
                DB::raw('sum(case when quien_atendio is not null then 1 else 0 end) as entregadas'),
                DB::raw('sum(case when quien_atendio is null then 1 else 0 end) as no_entregadas')
            )
            ->groupBy('circuito')
            ->orderBy('total', 'desc')
            ->get();
    }
    
    
    
    public function importarElementosDesdeExcelCircuito(Request $request)
    {
        //dd($request->all(),$request->file('archivo_excel'));
        
        $request->validate([
            'archivo_excel' => 'required|mimes:xlsx,xls,csv',
        ]);
    
        $archivo = $request->file('archivo_excel');
        $datos = Excel::toArray([], $archivo)[0]; // solo primera hoja
    
        // Quitar la primera fila si tiene encabezados
        if (strtolower($datos[0][0]) === 'codigo') {
            array_shift($datos);
        }
    
        $circuito =  auth()->user()->circuito;
    
        foreach ($datos as $fila) {
            
            //dd($fila);
            $codigo = trim($fila[0] ?? '');
            $descripcion = trim($fila[1] ?? '');
            $cantidad = intval($fila[2] ?? 0);
    
            if (empty($codigo)) continue; // Saltar si el código está vacío
    
            // Verificar si ya existe el elemento
            $inventario = InventarioAlmacen::where('inventario_id', $codigo)->first();
    
            if (!$inventario) {
                // Crear el elemento si no existe
                $inventario = InventarioAlmacen::create([
                    'inventario_id' => $codigo,
                    'codigo_interno' => $codigo,
                    'descripcion' => $descripcion ?: 'Sin descripción',
                    'cantidad_final' => 0,
                    'status' => 'No_Disponible',
                ]);
            }
    
            // Crear o actualizar el registro en inventario_circuito
            InventarioCircuito::updateOrCreate(
                [
                    'inventario_general_id' => $inventario->inventario_id,
                    'circuito' => $circuito,
                ],
                [
                    'user_id' => auth()->id(),
                    'cantidad_disponible' => $cantidad,
                    'status' => 'Disponible'
                ]
            );
        }
    
        return back()->with('success', 'Elementos cargados correctamente desde el Excel.');
    }
    
    public function misSolicitudes(Request $request){
        //dd($request->all());
        
         $user = auth()->user()->cedula;
           $fecha=Carbon::Now();
           // $dia_semana=$fecha->dayOfWeek;
           $mes = $fecha->month;
           
        $solicitudes=SolicitudAlmacen::where('mes_solicitud',$mes)
        ->where('fecha_respuesta',null)
        ->where('id_despacho',$user)
        ->get();
       
        $Estado=SolicitudAlmacen::where('mes_solicitud',$mes)
        ->where('id_despacho',$user)
        ->where('estado_solicitud','ENVIADO')
        ->where('cantidad_entregada','!=',null)
        ->count();
            
        $inventario =InventarioCircuito::InventarioAlmacenCircuito2( auth()->user()->circuito); 
        
        return view('Almacen.MisPedidos',compact('inventario','Estado','solicitudes'));
    }
   
}
