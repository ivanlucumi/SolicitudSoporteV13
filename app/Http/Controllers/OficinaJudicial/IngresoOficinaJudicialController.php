<?php

namespace App\Http\Controllers\OficinaJudicial;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\IngresoOficinaJudicialSolicitud;
use App\Models\IngresoOficinaJudicialExpediente;
use App\Models\IngresoOficinaJudicialSolicitud as IngresoBritilanaSolicitud;
use App\Models\IngresoOficinaJudicialExpediente as IngresoBritilanaExpediente;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class IngresoOficinaJudicialController extends Controller
{
    public function __construct()
    {
        // Except firmarPublico for direct mobile/remote link signing
        $this->middleware('auth')->except(['firmarPublico']);
    }

    /**
     * Verifica si el usuario actual tiene permisos de Oficina Judicial / Archivo / Administrador (Britilana).
     */
    protected function esOficinaJudicialOAdmin()
    {
        $user = Auth::user();
        if (!$user) return false;

        $rolesPermitidos = [29];
        return in_array($user->rol, $rolesPermitidos) || $user->tipo_rol === 'OFICINA';
    }

    /**
     * Dashboard / Panel independiente para Oficina Judicial (Rol 29 y autorizados).
     */
    public function dashboardOficina(Request $request)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso denegado. Este módulo es exclusivo para la Oficina Judicial / Archivo Central.');
        }

        IngresoOficinaJudicialSolicitud::verificarInasistenciasAutomaticas();

        $hoy = Carbon::today();

        // Métricas de Hoy
        $totalHoy = IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->count();
        $enSalaHoy = IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'EN_SALA')->count();
        $finalizadosHoy = IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'FINALIZADO')->count();
        $pendientesHoy = IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'SOLICITADO')->count();
        $noAsistioHoy = IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'NO_ASISTIO')->count();

        // Expedientes programados para hoy
        $totalExpedientesHoy = IngresoOficinaJudicialExpediente::whereHas('solicitud', function ($q) use ($hoy) {
            $q->whereDate('fecha_ingreso', $hoy);
        })->count();

        // Total del mes en curso
        $totalMes = IngresoOficinaJudicialSolicitud::whereMonth('fecha_ingreso', $hoy->month)
            ->whereYear('fecha_ingreso', $hoy->year)
            ->count();

        // Solicitudes programadas para el día de hoy ordenadas cronológicamente
        $solicitudesHoy = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])
            ->whereDate('fecha_ingreso', $hoy)
            ->orderByRaw("FIELD(estado, 'EN_SALA', 'SOLICITADO', 'FINALIZADO', 'NO_ASISTIO')")
            ->orderBy('created_at', 'asc')
            ->get();

        // Solicitudes pendientes globales ordenadas cronológicamente por fecha de visita y fecha de solicitud
        $pendientesGlobales = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])
            ->whereIn('estado', ['SOLICITADO', 'EN_SALA'])
            ->orderBy('fecha_ingreso', 'asc')
            ->orderBy('created_at', 'asc')
            ->take(15)
            ->get();

        // Últimas solicitudes registradas para vista rápida
        $ultimasSolicitudes = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();

        return view('oficinajudicial.index', compact(
            'totalHoy',
            'enSalaHoy',
            'finalizadosHoy',
            'pendientesHoy',
            'noAsistioHoy',
            'totalExpedientesHoy',
            'totalMes',
            'solicitudesHoy',
            'pendientesGlobales',
            'ultimasSolicitudes'
        ));
    }

    /**
     * Listado de solicitudes para el usuario del juzgado (Rol 3 u otros).
     */
    public function indexUsuario(Request $request)
    {
        $user = Auth::user();

        // Si es rol 29 (Oficina Judicial), redirigir directamente a su panel independiente
        if ($user && $user->rol == 29) {
            return redirect()->route('oficinajudicial.index');
        }

        IngresoOficinaJudicialSolicitud::verificarInasistenciasAutomaticas();

        $query = IngresoOficinaJudicialSolicitud::with('expedientes')
            ->where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('cedula_usuario', $user->cedula);
            });

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_ingreso', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_ingreso', '<=', $request->fecha_hasta);
        }

        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->where(function ($q) use ($buscar) {
                $q->where('codigo_solicitud', 'like', "%{$buscar}%")
                  ->orWhere('nombre_empleado', 'like', "%{$buscar}%")
                  ->orWhere('cedula_empleado', 'like', "%{$buscar}%")
                  ->orWhereHas('expedientes', function ($sub) use ($buscar) {
                      $sub->where('radicacion', 'like', "%{$buscar}%")
                          ->orWhere('demandante', 'like', "%{$buscar}%")
                          ->orWhere('demandado', 'like', "%{$buscar}%");
                  });
            });
        }

        $solicitudes = $query->orderBy('fecha_ingreso', 'desc')
                             ->orderBy('id', 'desc')
                             ->paginate(15);

        return view('britilana.usuario.index', compact('solicitudes'));
    }

    /**
     * Formulario de creación de solicitud de ingreso (Usuario).
     */
    public function create()
    {
        $user = Auth::user();

        $cedulaUsuario = $user->cedula ?? '';
        $juzgado = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));
        $emailUsuario = $user->email ?? '';

        $sedes = [
            'PALACIO DE JUSTICIA',
            'BRITILANA BODEGA',
            'BRITILANA EDIFICIO',
        ];

        if ($this->esOficinaJudicialOAdmin()) {
            return view('oficinajudicial.create', compact('cedulaUsuario', 'juzgado', 'emailUsuario', 'sedes'));
        }

        return view('britilana.usuario.create', compact('cedulaUsuario', 'juzgado', 'emailUsuario', 'sedes'));
    }

    /**
     * Guarda la solicitud de ingreso con sus múltiples expedientes.
     * MEJORA: El usuario de juzgado no ingresa la fecha de asistencia; esta es asignada
     * posteriormente por el personal de la Oficina Judicial / Archivo.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        $esOficina = $this->esOficinaJudicialOAdmin();

        $rules = [
            'sede' => 'required|in:PALACIO DE JUSTICIA,BRITILANA BODEGA,BRITILANA EDIFICIO',
            'cedula_empleado' => 'required|string|max:40',
            'nombre_empleado' => 'required|string|max:255',
            'expedientes' => 'required|array|min:1',
            'expedientes.*.radicacion' => [
                'required',
                'regex:/^[0-9]{23}$/'
            ],
            'expedientes.*.demandante' => 'nullable|string|max:255',
            'expedientes.*.demandado' => 'nullable|string|max:255',
            'expedientes.*.bodega' => 'nullable|string|max:100',
            'expedientes.*.caja_numero' => 'nullable|string|max:100',
            'expedientes.*.fecha_archivo' => 'nullable|date',
        ];

        // La fecha de ingreso es opcional o solo requerida si es personal de oficina judicial quien la especifica
        if ($esOficina && $request->filled('fecha_ingreso')) {
            $rules['fecha_ingreso'] = 'nullable|date';
        }

        $messages = [
            'sede.required' => 'Debe seleccionar la sede a la que ingresará.',
            'sede.in' => 'La sede seleccionada no es válida.',
            'cedula_empleado.required' => 'La cédula del empleado es obligatoria.',
            'nombre_empleado.required' => 'El nombre del empleado es obligatorio.',
            'expedientes.required' => 'Debe ingresar al menos un expediente.',
            'expedientes.min' => 'Debe ingresar al menos un expediente.',
            'expedientes.*.radicacion.required' => 'El número de radicación es obligatorio en todos los expedientes.',
            'expedientes.*.radicacion.regex' => 'El número de radicación debe contener exactamente 23 dígitos numéricos.',
        ];

        $request->validate($rules, $messages);

        $juzgado = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));
        $cedulaUsuario = $request->input('cedula_usuario', $user->cedula ?? '');
        $emailUsuario = $user->email ?? '';

        DB::beginTransaction();

        try {
            $solicitud = new IngresoOficinaJudicialSolicitud();
            $solicitud->codigo_solicitud = IngresoOficinaJudicialSolicitud::generarCodigo();
            $solicitud->token_firma = Str::random(48);
            $solicitud->user_id = $user->id;
            $solicitud->cedula_usuario = mb_strtoupper(trim($cedulaUsuario));
            $solicitud->juzgado = mb_strtoupper($juzgado);
            $solicitud->email_usuario = $emailUsuario;
            $solicitud->sede = $request->sede;

            // Si es personal de oficina quien registra y proporciona fecha directamente
            if ($esOficina && $request->filled('fecha_ingreso')) {
                $solicitud->fecha_ingreso = $request->fecha_ingreso;
                $solicitud->fecha_asignada_at = Carbon::now();
                $solicitud->fecha_asignada_por = trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')) ?: 'OFICINA JUDICIAL';
            } else {
                $solicitud->fecha_ingreso = null;
                $solicitud->fecha_asignada_at = null;
                $solicitud->fecha_asignada_por = null;
            }

            $solicitud->cedula_empleado = mb_strtoupper(trim($request->cedula_empleado));
            $solicitud->nombre_empleado = mb_strtoupper(trim($request->nombre_empleado));
            $solicitud->personal_requerido = $request->filled('personal_requerido') ? mb_strtoupper(trim($request->personal_requerido)) : null;
            $solicitud->estado = 'SOLICITADO';
            $solicitud->save();

            $item = 1;
            foreach ($request->expedientes as $expData) {
                $radicacion = trim($expData['radicacion'] ?? '');
                if (empty($radicacion)) continue;

                $exp = new IngresoOficinaJudicialExpediente();
                $exp->solicitud_id = $solicitud->id;
                $exp->item = $item++;
                $exp->radicacion = $radicacion;
                $exp->demandante = !empty($expData['demandante']) ? mb_strtoupper(trim($expData['demandante'])) : null;
                $exp->demandado = !empty($expData['demandado']) ? mb_strtoupper(trim($expData['demandado'])) : null;
                $exp->bodega = !empty($expData['bodega']) ? mb_strtoupper(trim($expData['bodega'])) : null;
                $exp->caja_numero = !empty($expData['caja_numero']) ? mb_strtoupper(trim($expData['caja_numero'])) : null;
                $exp->fecha_archivo = !empty($expData['fecha_archivo']) ? $expData['fecha_archivo'] : null;
                $exp->entregado = 'SI';
                $exp->save();
            }

            DB::commit();

            if ($esOficina) {
                return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')
                    ->with('success', "¡Solicitud de ingreso registrada exitosamente con código {$solicitud->codigo_solicitud}!");
            }

            return redirect()->route('usuario.solicitudexpedientes.usuario.index')
                ->with('success', "¡Solicitud de ingreso registrada exitosamente con código {$solicitud->codigo_solicitud}! La Oficina Judicial asignará la fecha de asistencia y recibirá la confirmación oficial en el correo de su despacho.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error al guardar la solicitud: ' . $e->getMessage()]);
        }
    }

    /**
     * Muestra el listado de todas las solicitudes pendientes por asignar fecha.
     * Enlazado desde el menú del layout: route('oficinajudicial.solicitudexpedientes.asignarFecha').
     */
    public function pendientesFecha(Request $request)
    {
        $request->merge(['sin_fecha' => 1]);
        return $this->indexOficina($request);
    }

    /**
     * Asigna o reprograma la fecha de ingreso/asistencia a una solicitud y envía
     * automáticamente la confirmación al correo electrónico del despacho.
     * Exclusivo para el rol Oficina Judicial (Rol 29) / Archivo.
     */
    public function asignarFecha(Request $request, $id)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso no autorizado. Solo el personal de Oficina Judicial / Archivo puede asignar fechas de ingreso.');
        }

        $solicitud = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])->findOrFail($id);

        if ($solicitud->firmasCompletadas() || $solicitud->estado === 'FINALIZADO') {
            $msg = 'La solicitud ya fue finalizada y cuenta con firmas registradas. No es posible reprogramar su fecha.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return back()->with('error', $msg);
        }

        $request->validate([
            'fecha_ingreso' => 'required|date',
            'observacion_fecha' => 'nullable|string|max:1000',
        ], [
            'fecha_ingreso.required' => 'Debe seleccionar la fecha de ingreso.',
            'fecha_ingreso.date' => 'La fecha de ingreso no tiene un formato válido.',
        ]);

        $user = Auth::user();
        $responsable = trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')) ?: 'OFICINA JUDICIAL';
        $nuevaFechaFmt = Carbon::parse($request->fecha_ingreso)->format('d/m/Y');

        $solicitud->fecha_ingreso = $request->fecha_ingreso;
        $solicitud->fecha_asignada_at = Carbon::now();
        $solicitud->fecha_asignada_por = $responsable;

        // Si estaba en estado NO_ASISTIO y se le asigna nueva fecha, reactivar a SOLICITADO
        if ($solicitud->estado === 'NO_ASISTIO') {
            $solicitud->estado = 'SOLICITADO';
        }

        $obsAdicional = trim((string) $request->input('observacion_fecha', ''));
        $notaRegistro = "[FECHA ASIGNADA {$nuevaFechaFmt} por {$responsable} el " . Carbon::now()->format('d/m/Y H:i') . "]";
        if (!empty($obsAdicional)) {
            $notaRegistro .= ": " . $obsAdicional;
        }

        $solicitud->observaciones = !empty($solicitud->observaciones)
            ? ($solicitud->observaciones . "\n" . $notaRegistro)
            : $notaRegistro;

        $solicitud->save();

        // Enviar correo de confirmación al despacho
        $correoDespacho = trim($solicitud->email_usuario ?: ($solicitud->user->email ?? ''));
        $envioCorreoExitoso = false;
        $mensajeCorreo = '';

        if (!empty($correoDespacho) && filter_var($correoDespacho, FILTER_VALIDATE_EMAIL)) {
            try {
                $datos = [
                    'solicitud' => $solicitud,
                    'expedientes' => $solicitud->expedientes,
                    'observacion_fecha' => $obsAdicional,
                    'responsable' => $responsable,
                ];

                $asunto = "Confirmación de Fecha de Ingreso - Solicitud {$solicitud->codigo_solicitud} - Archivo Central";

                Mail::send('emails.oficinajudicial.confirmacion_fecha', $datos, function ($mail) use ($correoDespacho, $asunto) {
                    $mail->from('informacion@disajcali.gov.co', 'OFICINA JUDICIAL / ARCHIVO - SIRISCALI');
                    $mail->to($correoDespacho);
                    $mail->subject($asunto);
                    $mail->priority(1);
                });

                $envioCorreoExitoso = true;
                $mensajeCorreo = " y se envió la confirmación oficial al correo del despacho ({$correoDespacho})";
                Log::info("Confirmación de fecha de ingreso enviada a {$correoDespacho} para la solicitud {$solicitud->codigo_solicitud}");
            } catch (\Throwable $e) {
                Log::error("Fallo al enviar correo de confirmación de fecha a {$correoDespacho}: " . $e->getMessage());
                $mensajeCorreo = ", pero ocurrió una novedad al enviar el correo automático ({$e->getMessage()})";
            }
        } else {
            $mensajeCorreo = " (el despacho no tiene un correo electrónico válido registrado)";
        }

        $mensajeFinal = "¡Fecha de ingreso asignada correctamente para el {$nuevaFechaFmt}{$mensajeCorreo}!";

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => $mensajeFinal,
                'fecha_ingreso' => $nuevaFechaFmt,
                'fecha_raw' => $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->toDateString() : '',
                'responsable' => $responsable,
                'correo_enviado' => $envioCorreoExitoso,
            ]);
        }

        return back()->with('success', $mensajeFinal);
    }

    /**
     * Muestra el detalle de una solicitud.
     */
    public function show($id)
    {
        $solicitud = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])->findOrFail($id);

        $user = Auth::user();
        $esOficina = $this->esOficinaJudicialOAdmin();

        if (!$esOficina && $solicitud->user_id !== $user->id && $solicitud->cedula_usuario !== $user->cedula) {
            abort(403, 'No tiene permiso para ver esta solicitud.');
        }

        $estaFinalizada = $solicitud->firmasCompletadas() || $solicitud->estado === 'FINALIZADO';
        $puedeEditar = $esOficina && !$estaFinalizada;

        // Si ingresa un usuario con rol Oficina Judicial y la solicitud no tiene responsable asignado, asignarlo automáticamente
        if ($esOficina && !$estaFinalizada && empty($solicitud->control_ofj_nombre)) {
            $nombreResponsable = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));
            $solicitud->control_ofj_user_id = $user->id;
            $solicitud->control_ofj_nombre = mb_strtoupper($nombreResponsable ?: 'OFICINA JUDICIAL');
            $solicitud->save();
        }

        if ($esOficina) {
            return view('oficinajudicial.show', compact('solicitud', 'esOficina', 'estaFinalizada', 'puedeEditar'));
        }

        return view('britilana.usuario.show', compact('solicitud', 'esOficina', 'estaFinalizada', 'puedeEditar'));
    }

    /**
     * Actualiza el estado de entrega de los expedientes, implementos de seguridad,
     * responsable OFJ y observaciones desde la vista de detalle.
     * RESTRICCIÓN: Solo el personal con rol de Oficina Judicial / Britilana / Archivo puede ejecutar esta acción.
     * REGLA DE INTEGRIDAD: Si la solicitud ya cuenta con todas sus firmas y está finalizada, se bloquea cualquier edición.
     */
    public function actualizarDetalle(Request $request, $id)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso denegado. Solo el rol de Oficina Judicial / Britilana / Archivo tiene permisos para modificar la solicitud.');
        }

        $solicitud = IngresoOficinaJudicialSolicitud::with('expedientes')->findOrFail($id);

        // Bloqueo total si la solicitud ya está firmada y finalizada
        if ($solicitud->firmasCompletadas() || $solicitud->estado === 'FINALIZADO') {
            return redirect()->route('oficinajudicial.solicitudexpedientes.show', $solicitud->id)
                ->with('error', 'Esta solicitud ya cuenta con todas sus firmas registradas y su visita fue finalizada. Por motivos de auditoría, trazabilidad y seguridad, no se permite realizar cambios ni guardar modificaciones.');
        }
        $user = Auth::user();
        $esOficina = true;

        $request->validate([
            'guantes' => 'nullable|in:SI,NO',
            'tapabocas' => 'nullable|in:SI,NO',
            'escalera' => 'nullable|in:SI,NO',
            'motivo_no_implementos' => 'nullable|string',
            'control_ofj_nombre' => 'nullable|string|max:255',
            'observaciones' => 'nullable|string',
            'expedientes' => 'nullable|array',
        ]);

        if ($request->has('guantes')) {
            $solicitud->guantes = $request->guantes;
        }
        if ($request->has('tapabocas')) {
            $solicitud->tapabocas = $request->tapabocas;
        }
        if ($request->has('escalera')) {
            $solicitud->escalera = $request->escalera;
        }

        // Si se especificó nombre de responsable OFJ o botón de asignarme
        if ($request->filled('control_ofj_nombre')) {
            $solicitud->control_ofj_nombre = mb_strtoupper(trim($request->control_ofj_nombre));
            if (empty($solicitud->control_ofj_user_id)) {
                $solicitud->control_ofj_user_id = $user->id;
            }
        } elseif (($request->has('asignar_usuario_actual') && $request->asignar_usuario_actual == '1') || empty($solicitud->control_ofj_nombre)) {
            $nombreActual = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));
            $solicitud->control_ofj_nombre = mb_strtoupper($nombreActual ?: 'OFICINA JUDICIAL');
            $solicitud->control_ofj_user_id = $user->id;
        }

        if ($request->has('motivo_no_implementos')) {
            $solicitud->motivo_no_implementos = $request->filled('motivo_no_implementos')
                ? mb_strtoupper(trim($request->motivo_no_implementos))
                : null;
        }

        if ($request->has('observaciones')) {
            $solicitud->observaciones = $request->filled('observaciones')
                ? mb_strtoupper(trim($request->observaciones))
                : null;
        }

        $solicitud->save();

        // Actualizar cada expediente (¿Se Llevó / Retiró? y observaciones)
        if ($request->has('expedientes') && is_array($request->expedientes)) {
            foreach ($request->expedientes as $expId => $expData) {
                $exp = IngresoOficinaJudicialExpediente::where('solicitud_id', $solicitud->id)->find($expId);
                if ($exp) {
                    if (isset($expData['entregado'])) {
                        $exp->entregado = in_array($expData['entregado'], ['SI', '1', 1], true) ? 'SI' : 'NO';
                    }
                    if (array_key_exists('observaciones', $expData)) {
                        $exp->observaciones = !empty(trim($expData['observaciones'] ?? ''))
                            ? mb_strtoupper(trim($expData['observaciones']))
                            : null;
                    }
                    $exp->save();
                }
            }
        }

        return redirect()->route('oficinajudicial.solicitudexpedientes.show', $solicitud->id)
            ->with('success', '¡Información actualizada exitosamente! Se guardaron los cambios de entrega de expedientes, implementos y responsable OFJ.');
    }

    /**
     * Panel de Control de Ingreso para Oficina Judicial / Archivo.
     */
    public function indexOficina(Request $request)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso no autorizado. Este módulo es exclusivo para la Oficina Judicial / Britilana.');
        }

        IngresoOficinaJudicialSolicitud::verificarInasistenciasAutomaticas();

        $query = IngresoOficinaJudicialSolicitud::with('expedientes');

        $fechaFiltro = $request->input('fecha', Carbon::today()->toDateString());
        if ($request->filled('sin_fecha') && $request->sin_fecha == '1') {
            $fechaFiltro = null;
            $query->whereNull('fecha_ingreso')->where('estado', 'SOLICITADO');
        } elseif ($request->filled('ver_todos') && $request->ver_todos == '1') {
            $fechaFiltro = null;
        } elseif ($fechaFiltro) {
            $query->whereDate('fecha_ingreso', $fechaFiltro);
        }

        if ($request->filled('sede')) {
            $query->where('sede', $request->sede);
        }

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('buscar')) {
            $buscar = trim($request->buscar);
            $query->where(function ($q) use ($buscar) {
                $q->where('codigo_solicitud', 'like', "%{$buscar}%")
                  ->orWhere('juzgado', 'like', "%{$buscar}%")
                  ->orWhere('nombre_empleado', 'like', "%{$buscar}%")
                  ->orWhere('cedula_empleado', 'like', "%{$buscar}%")
                  ->orWhereHas('expedientes', function ($sub) use ($buscar) {
                      $sub->where('radicacion', 'like', "%{$buscar}%")
                          ->orWhere('demandante', 'like', "%{$buscar}%")
                          ->orWhere('demandado', 'like', "%{$buscar}%");
                  });
            });
        }

        $solicitudes = $query->orderByRaw("FIELD(estado, 'EN_SALA', 'SOLICITADO', 'FINALIZADO', 'NO_ASISTIO')")
                             ->orderByRaw("CASE WHEN fecha_ingreso IS NULL THEN 0 ELSE 1 END")
                             ->orderBy('fecha_ingreso', 'asc')
                             ->orderBy('created_at', 'asc')
                             ->paginate(40);

        $hoy = Carbon::today()->toDateString();
        $stats = [
            'total_hoy' => IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->count(),
            'solicitados' => IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'SOLICITADO')->count(),
            'en_sala' => IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'EN_SALA')->count(),
            'finalizados' => IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'FINALIZADO')->count(),
            'no_asistio' => IngresoOficinaJudicialSolicitud::whereDate('fecha_ingreso', $hoy)->where('estado', 'NO_ASISTIO')->count(),
            'sin_fecha' => IngresoOficinaJudicialSolicitud::whereNull('fecha_ingreso')->where('estado', 'SOLICITADO')->count(),
        ];

        $sedes = [
            'PALACIO DE JUSTICIA',
            'BRITILANA BODEGA',
            'BRITILANA EDIFICIO',
        ];

        return view('oficinajudicial.control', compact('solicitudes', 'stats', 'fechaFiltro', 'sedes'));
    }

    /**
     * Registra la entrada del funcionario, checklist de seguridad, entrega de expedientes y firma digital.
     * Exclusivo para rol de Oficina Judicial / Britilana.
     */
    public function registrarEntrada(Request $request, $id)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'No autorizado. Solo el rol de Oficina Judicial / Britilana puede registrar entradas.');
        }

        $solicitud = IngresoOficinaJudicialSolicitud::with('expedientes')
            ->where('token_firma', $id)
            ->orWhere('id', is_numeric($id) ? (int)$id : 0)
            ->firstOrFail();

        // 1. Validación de fecha: Solo se permite registrar el mismo día de la visita
        if (!$solicitud->esMismaFechaHoy()) {
            $fechaFmt = $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('d/m/Y') : 'programada';
            $msg = "No es posible registrar la entrada: La visita está programada para el día {$fechaFmt} y hoy es " . Carbon::today()->format('d/m/Y') . ". Las firmas y registros solo pueden realizarse el día de la visita.";
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('error', $msg);
        }

        // 2. Validación: Una vez firmada la entrada, no permitir firmar nuevamente
        if (!empty($solicitud->firma_entrada) || in_array($solicitud->estado, ['EN_SALA', 'FINALIZADO'])) {
            $msg = 'La entrada y su firma digital ya fueron registradas previamente para esta solicitud.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('error', $msg);
        }

        if ($request->isMethod('get')) {
            return view('oficinajudicial.registrar_entrada', compact('solicitud'));
        }

        $request->validate([
            'guantes' => 'required|in:SI,NO',
            'tapabocas' => 'required|in:SI,NO',
            'escalera' => 'required|in:SI,NO',
            'motivo_no_implementos' => 'nullable|string',
            'hora_entrada' => 'required|string',
            'firma_entrada' => 'required|string',
            'observaciones' => 'nullable|string',
        ], [
            'firma_entrada.required' => 'La firma digital de entrada es obligatoria.',
            'hora_entrada.required' => 'La hora de entrada es obligatoria.',
        ]);

        if (($request->guantes === 'NO' || $request->tapabocas === 'NO' || $request->escalera === 'NO') && empty(trim($request->motivo_no_implementos ?? ''))) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Debe registrar el motivo por el cual no usa los implementos de seguridad requeridos.'
                ], 422);
            }
            return back()->withInput()->with('error', 'Debe registrar el motivo por el cual no usa los implementos de seguridad requeridos.');
        }

        $user = Auth::user();
        $nombreResponsable = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));

        $solicitud->control_ofj_user_id = $user->id;
        $solicitud->control_ofj_nombre = mb_strtoupper($nombreResponsable);
        $solicitud->guantes = $request->guantes;
        $solicitud->tapabocas = $request->tapabocas;
        $solicitud->escalera = $request->escalera;
        $solicitud->motivo_no_implementos = $request->filled('motivo_no_implementos') ? mb_strtoupper(trim($request->motivo_no_implementos)) : null;
        $solicitud->hora_entrada = $request->hora_entrada;
        $solicitud->firma_entrada = $request->firma_entrada;
        $solicitud->fecha_registro_entrada = Carbon::now();
        $solicitud->estado = 'EN_SALA';

        if ($request->filled('observaciones')) {
            $solicitud->observaciones = ($solicitud->observaciones ? $solicitud->observaciones . "\n" : "") . mb_strtoupper(trim($request->observaciones));
        }

        $solicitud->save();

        if ($request->has('expedientes_entrega') && is_array($request->expedientes_entrega)) {
            foreach ($request->expedientes_entrega as $expId => $expData) {
                $exp = IngresoOficinaJudicialExpediente::where('solicitud_id', $solicitud->id)->find($expId);
                if ($exp) {
                    $exp->entregado = isset($expData['entregado']) && $expData['entregado'] == '1' ? 'SI' : 'NO';
                    if (!empty($expData['observaciones'])) {
                        $exp->observaciones = mb_strtoupper(trim($expData['observaciones']));
                    }
                    $exp->save();
                }
            }
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Entrada registrada exitosamente.',
                'solicitud' => $solicitud
            ]);
        }

        return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('success', 'Entrada registrada exitosamente.');
    }

    /**
     * Registra la salida del funcionario, hora y firma digital de salida.
     * Exclusivo para rol de Oficina Judicial / Britilana.
     */
    public function registrarSalida(Request $request, $id)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'No autorizado.');
        }

        $solicitud = IngresoOficinaJudicialSolicitud::with('expedientes')
            ->where('token_firma', $id)
            ->orWhere('id', is_numeric($id) ? (int)$id : 0)
            ->firstOrFail();

        // 1. Validación de fecha: Solo se permite registrar el mismo día de la visita
        if (!$solicitud->esMismaFechaHoy()) {
            $fechaFmt = $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('d/m/Y') : 'programada';
            $msg = "No es posible registrar la salida: La visita está programada para el día {$fechaFmt} y hoy es " . Carbon::today()->format('d/m/Y') . ". Las firmas y registros solo pueden realizarse el día de la visita.";
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('error', $msg);
        }

        // 2. Validación: Debe haber registrado entrada previamente
        if (empty($solicitud->firma_entrada) && $solicitud->estado === 'SOLICITADO') {
            $msg = 'No es posible registrar la salida sin antes haber registrado la entrada.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('error', $msg);
        }

        // 3. Validación: Una vez firmada la salida, no permitir firmar nuevamente
        if (!empty($solicitud->firma_salida) || $solicitud->estado === 'FINALIZADO') {
            $msg = 'La salida ya fue registrada previamente y la visita se encuentra finalizada.';
            if ($request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('error', $msg);
        }

        if ($request->isMethod('get')) {
            return view('oficinajudicial.registrar_salida', compact('solicitud'));
        }

        $request->validate([
            'hora_salida' => 'required|string',
            'firma_salida' => 'required|string',
            'observaciones' => 'nullable|string',
        ], [
            'firma_salida.required' => 'La firma digital de salida es obligatoria.',
            'hora_salida.required' => 'La hora de salida es obligatoria.',
        ]);

        $solicitud->hora_salida = $request->hora_salida;
        $solicitud->firma_salida = $request->firma_salida;
        $solicitud->fecha_registro_salida = Carbon::now();
        $solicitud->estado = 'FINALIZADO';

        if ($request->filled('observaciones')) {
            $solicitud->observaciones = ($solicitud->observaciones ? $solicitud->observaciones . "\n" : "") . mb_strtoupper(trim($request->observaciones));
        }

        $solicitud->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Salida registrada exitosamente.',
                'solicitud' => $solicitud
            ]);
        }

        return redirect()->route('oficinajudicial.solicitudexpedientes.oficina.control')->with('success', 'Salida registrada y visita finalizada con éxito.');
    }

    /**
     * Histórico de Expedientes Llevados / Consultados.
     * - Si el usuario es de rol Usuario/Juzgado: SOLO puede ver sus propias solicitudes y expedientes.
     * - Si el usuario es de rol Oficina Judicial / Britilana / Admin: Puede ver TODOS los expedientes.
     */
    public function historicoExpedientes(Request $request)
    {
        $user = Auth::user();
        $esOficina = $this->esOficinaJudicialOAdmin();

        $query = IngresoOficinaJudicialExpediente::with('solicitud');

        // RESTRICCIÓN CLAVE: El usuario normal solo puede consultar los expedientes de sus propias solicitudes
        if (!$esOficina) {
            $query->whereHas('solicitud', function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('cedula_usuario', $user->cedula);
            });
        }

        // Búsqueda por radicación (23 dígitos)
        if ($request->filled('radicacion')) {
            $rad = trim($request->radicacion);
            $query->where('radicacion', 'like', "%{$rad}%");
        }

        // Búsqueda por demandante
        if ($request->filled('demandante')) {
            $dem = trim($request->demandante);
            $query->where('demandante', 'like', "%{$dem}%");
        }

        // Búsqueda por demandado
        if ($request->filled('demandado')) {
            $dem = trim($request->demandado);
            $query->where('demandado', 'like', "%{$dem}%");
        }

        // Filtro por si fue entregado/llevado o no
        if ($request->filled('entregado')) {
            $query->where('entregado', $request->entregado);
        }

        // Filtro por sede
        if ($request->filled('sede')) {
            $sede = $request->sede;
            $query->whereHas('solicitud', function ($q) use ($sede) {
                $q->where('sede', $sede);
            });
        }

        // Filtro por juzgado / despacho (solo para rol de Oficina Judicial / Britilana)
        if ($esOficina && $request->filled('juzgado')) {
            $juz = trim($request->juzgado);
            $query->whereHas('solicitud', function ($q) use ($juz) {
                $q->where('juzgado', 'like', "%{$juz}%");
            });
        }

        // Filtro por fecha de ingreso
        if ($request->filled('fecha_desde')) {
            $desde = $request->fecha_desde;
            $query->whereHas('solicitud', function ($q) use ($desde) {
                $q->whereDate('fecha_ingreso', '>=', $desde);
            });
        }
        if ($request->filled('fecha_hasta')) {
            $hasta = $request->fecha_hasta;
            $query->whereHas('solicitud', function ($q) use ($hasta) {
                $q->whereDate('fecha_ingreso', '<=', $hasta);
            });
        }

        $expedientes = $query->orderBy('id', 'desc')->paginate(25);

        $sedes = [
            'PALACIO DE JUSTICIA',
            'BRITILANA BODEGA',
            'BRITILANA EDIFICIO',
        ];

        if ($esOficina) {
            return view('oficinajudicial.historico', compact('expedientes', 'sedes', 'esOficina'));
        }

        return view('britilana.usuario.historico', compact('expedientes', 'sedes', 'esOficina'));
    }

    /**
     * Enlace directo para firma desde celular o computador (enviando el link por WhatsApp/correo).
     * Seguridad reforzada:
     * - Únicamente accesible mediante token aleatorio criptográfico (se rechazan IDs numéricos para evitar ataques).
     * - Restringido a la misma fecha programada de la visita.
     * - Una vez firmada la visita o su etapa, no permite firmar nuevamente.
     */
    public function firmarPublico(Request $request, $token)
    {
        // 1. El rol de usuario no puede firmar ni administrar opciones desde su sesión o perfil
        if (Auth::check() && !$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso denegado. El rol de usuario únicamente puede registrar la solicitud y consultar su histórico. La firma y control de ingreso es administrado exclusivamente por el rol de Oficina Judicial / Archivo.');
        }

        // 2. Seguridad estricta: Se prohíbe el acceso por ID numérico directo para evitar ataques y enumeración
        if (empty($token) || is_numeric($token) || strlen($token) < 20) {
            abort(404, 'Enlace de firma digital no válido o no encontrado.');
        }

        $solicitud = IngresoOficinaJudicialSolicitud::with('expedientes')
            ->where('token_firma', $token)
            ->firstOrFail();

        // 3. Validación de fecha: Solo se permite firmar el mismo día de la visita
        if (!$solicitud->esMismaFechaHoy()) {
            $fechaFmt = $solicitud->fecha_ingreso ? $solicitud->fecha_ingreso->format('d/m/Y') : 'programada';
            $msg = "No es posible firmar: La visita está programada para el día {$fechaFmt} y hoy es " . Carbon::today()->format('d/m/Y') . ". Las firmas digitales únicamente pueden realizarse el día de la visita.";
            if ($request->ajax() || $request->isMethod('post')) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return view('britilana.firmar_movil', [
                'solicitud' => $solicitud,
                'bloqueado' => true,
                'motivoBloqueo' => $msg,
            ]);
        }

        // 4. Validación: Una vez completada la visita (o finalizada), no permitir firmar más
        if ($solicitud->firmasCompletadas()) {
            $msg = 'Esta solicitud ya cuenta con todas sus firmas registradas (Entrada y Salida) y ha sido finalizada con éxito. No se permiten nuevas firmas.';
            if ($request->ajax() || $request->isMethod('post')) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return view('britilana.firmar_movil', [
                'solicitud' => $solicitud,
                'bloqueado' => true,
                'motivoBloqueo' => $msg,
            ]);
        }

        if ($request->isMethod('get')) {
            return view('britilana.firmar_movil', compact('solicitud'));
        }

        $request->validate([
            'tipo_firma' => 'required|in:entrada,salida',
            'firma' => 'required|string',
        ]);

        if ($request->tipo_firma === 'entrada') {
            // No permitir firmar entrada si ya fue firmada
            if (!empty($solicitud->firma_entrada) || in_array($solicitud->estado, ['EN_SALA', 'FINALIZADO'])) {
                $msg = 'La firma de entrada ya fue capturada y registrada previamente. No se permite volver a firmar la entrada.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $solicitud->firma_entrada = $request->firma;
            $solicitud->hora_entrada = $solicitud->hora_entrada ?: Carbon::now()->format('H:i');
            $solicitud->fecha_registro_entrada = Carbon::now();
            $solicitud->estado = 'EN_SALA';
        } else {
            // Salida
            if (empty($solicitud->firma_entrada) && $solicitud->estado === 'SOLICITADO') {
                $msg = 'No es posible registrar la firma de salida sin antes haber registrado el ingreso.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            if (!empty($solicitud->firma_salida) || $solicitud->estado === 'FINALIZADO') {
                $msg = 'La firma de salida ya fue capturada previamente y la visita se encuentra finalizada.';
                if ($request->ajax()) {
                    return response()->json(['success' => false, 'message' => $msg], 422);
                }
                return back()->with('error', $msg);
            }

            $solicitud->firma_salida = $request->firma;
            $solicitud->hora_salida = $solicitud->hora_salida ?: Carbon::now()->format('H:i');
            $solicitud->fecha_registro_salida = Carbon::now();
            $solicitud->estado = 'FINALIZADO';
        }

        $solicitud->save();

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Firma registrada con éxito.',
                'solicitud' => $solicitud
            ]);
        }

        return redirect()->route('oficinajudicial.solicitudexpedientes.firmar', $solicitud->token_firma)
            ->with('success', '¡Firma digital registrada con éxito! El funcionario de archivo ya puede visualizarla.');
    }

    /**
     * Genera y descarga el PDF oficial con el formato FSP004 y control de seguridad.
     */
    public function descargarPdf($id)
    {
        $solicitud = IngresoOficinaJudicialSolicitud::with(['expedientes', 'user'])->findOrFail($id);

        $user = Auth::user();
        $esOficina = $this->esOficinaJudicialOAdmin();

        if (!$esOficina && $solicitud->user_id !== $user->id && $solicitud->cedula_usuario !== $user->cedula) {
            abort(403, 'No tiene permiso para descargar este documento.');
        }

        // Si la solicitud aún no tiene responsable OFJ y la está generando/descargando un funcionario de Oficina Judicial
        if ($esOficina && empty($solicitud->control_ofj_nombre)) {
            $nombreResponsable = trim(($user->name ?? '') . ' ' . ($user->lastname ?? ''));
            $solicitud->control_ofj_user_id = $user->id;
            $solicitud->control_ofj_nombre = mb_strtoupper($nombreResponsable ?: 'OFICINA JUDICIAL');
            $solicitud->save();
        }

        $pdf = Pdf::loadView('britilana.pdf.formato_fsp004', compact('solicitud'))
            ->setPaper('letter', 'landscape')
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'dpi' => 150,
            ]);

        $nombreArchivo = 'Formato_FSP004_' . $solicitud->codigo_solicitud . '.pdf';

        return $pdf->stream($nombreArchivo);
    }

    /**
     * Exporta el registro de ingresos y expedientes a Excel.
     */
    public function exportarExcel(Request $request)
    {
        if (!$this->esOficinaJudicialOAdmin()) {
            abort(403, 'Acceso denegado');
        }

        $query = IngresoOficinaJudicialSolicitud::with('expedientes');

        if ($request->filled('fecha_desde')) {
            $query->whereDate('fecha_ingreso', '>=', $request->fecha_desde);
        }
        if ($request->filled('fecha_hasta')) {
            $query->whereDate('fecha_ingreso', '<=', $request->fecha_hasta);
        }
        if ($request->filled('sede')) {
            $query->where('sede', $request->sede);
        }
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        $solicitudes = $query->orderBy('fecha_ingreso', 'desc')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Registro Solicitud Expedientes');

        $headers = [
            'CÓDIGO',
            'FECHA INGRESO',
            'SEDE',
            'ESTADO',
            'JUZGADO / DESPACHO',
            'CÉDULA USUARIO',
            'CORREO USUARIO',
            'EMPLEADO DEL JUZGADO',
            'CÉDULA EMPLEADO',
            'RESPONSABLE OFJ',
            'GUANTES',
            'TAPABOCAS',
            'ESCALERA',
            'MOTIVO NO IMPLEMENTOS',
            'HORA ENTRADA',
            'HORA SALIDA',
            'ITEM EXP',
            'RADICACIÓN (23 DÍGITOS)',
            'DEMANDANTE',
            'DEMANDADO',
            'BODEGA',
            'CAJA NÚMERO',
            'FECHA ARCHIVO',
            '¿SE LLEVA/RETIRA?',
            'OBSERVACIÓN EXPEDIENTE',
            'OBSERVACIONES GENERALES'
        ];

        $col = 1;
        foreach ($headers as $h) {
            $sheet->setCellValueByColumnAndRow($col++, 1, $h);
        }

        $sheet->getStyle('A1:Z1')->getFont()->setBold(true);
        $sheet->getStyle('A1:Z1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setARGB('FFE2E8F0');

        $row = 2;
        foreach ($solicitudes as $sol) {
            $tieneFirmaEntrada = !empty($sol->firma_entrada);
            $tieneFirmaSalida = !empty($sol->firma_salida);
            $tieneHoraEntrada = !empty($sol->hora_entrada);
            $tieneHoraSalida = !empty($sol->hora_salida);

            $tieneIngreso = ($tieneFirmaEntrada || $tieneHoraEntrada) && !in_array($sol->estado, ['SOLICITADO', 'NO_ASISTIO']);
            $tieneSalida = ($tieneFirmaSalida || $tieneHoraSalida) || $sol->estado === 'FINALIZADO';

            $horaEntrada = ($tieneIngreso && $tieneHoraEntrada) ? $sol->hora_entrada : 'SIN REGISTRO';
            $horaSalida = ($tieneSalida && $tieneHoraSalida) ? $sol->hora_salida : 'SIN REGISTRO';

            $responsableOfj = $sol->control_ofj_nombre ?: 'SIN REGISTRO';
            $guantes = $tieneIngreso ? ($sol->guantes ?: 'NO') : 'SIN REGISTRO';
            $tapabocas = $tieneIngreso ? ($sol->tapabocas ?: 'NO') : 'SIN REGISTRO';
            $escalera = $tieneIngreso ? ($sol->escalera ?: 'NO') : 'SIN REGISTRO';
            $motivoNoImplementos = $tieneIngreso ? ($sol->motivo_no_implementos ?: '-') : 'SIN REGISTRO';

            if ($sol->expedientes->count() > 0) {
                foreach ($sol->expedientes as $exp) {
                    // Si no hay registro de ingreso o no hay firma o registro de ingreso y salida, poner 'SIN REGISTRO'
                    if (!$tieneIngreso || !$tieneSalida) {
                        $seLlevaRetira = 'SIN REGISTRO';
                    } else {
                        $seLlevaRetira = $exp->entregado ?: 'SI';
                    }

                    $sheet->setCellValueByColumnAndRow(1, $row, $sol->codigo_solicitud);
                    $sheet->setCellValueByColumnAndRow(2, $row, $sol->fecha_ingreso ? $sol->fecha_ingreso->format('Y-m-d') : '');
                    $sheet->setCellValueByColumnAndRow(3, $row, $sol->sede);
                    $sheet->setCellValueByColumnAndRow(4, $row, $sol->estado);
                    $sheet->setCellValueByColumnAndRow(5, $row, $sol->juzgado);
                    $sheet->setCellValueByColumnAndRow(6, $row, $sol->cedula_usuario);
                    $sheet->setCellValueByColumnAndRow(7, $row, $sol->email_usuario);
                    $sheet->setCellValueByColumnAndRow(8, $row, $sol->nombre_empleado);
                    $sheet->setCellValueByColumnAndRow(9, $row, $sol->cedula_empleado);
                    $sheet->setCellValueByColumnAndRow(10, $row, $responsableOfj);
                    $sheet->setCellValueByColumnAndRow(11, $row, $guantes);
                    $sheet->setCellValueByColumnAndRow(12, $row, $tapabocas);
                    $sheet->setCellValueByColumnAndRow(13, $row, $escalera);
                    $sheet->setCellValueByColumnAndRow(14, $row, $motivoNoImplementos);
                    $sheet->setCellValueByColumnAndRow(15, $row, $horaEntrada);
                    $sheet->setCellValueByColumnAndRow(16, $row, $horaSalida);
                    $sheet->setCellValueByColumnAndRow(17, $row, $exp->item);
                    $sheet->setCellValueExplicitByColumnAndRow(18, $row, (string)$exp->radicacion, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
                    $sheet->setCellValueByColumnAndRow(19, $row, $exp->demandante ?: '-');
                    $sheet->setCellValueByColumnAndRow(20, $row, $exp->demandado ?: '-');
                    $sheet->setCellValueByColumnAndRow(21, $row, $exp->bodega ?: '-');
                    $sheet->setCellValueByColumnAndRow(22, $row, $exp->caja_numero ?: '-');
                    $sheet->setCellValueByColumnAndRow(23, $row, $exp->fecha_archivo ? $exp->fecha_archivo->format('Y-m-d') : '-');
                    $sheet->setCellValueByColumnAndRow(24, $row, $seLlevaRetira);
                    $sheet->setCellValueByColumnAndRow(25, $row, $exp->observaciones ?: '-');
                    $sheet->setCellValueByColumnAndRow(26, $row, $sol->observaciones ?: '-');
                    $row++;
                }
            } else {
                $sheet->setCellValueByColumnAndRow(1, $row, $sol->codigo_solicitud);
                $sheet->setCellValueByColumnAndRow(2, $row, $sol->fecha_ingreso ? $sol->fecha_ingreso->format('Y-m-d') : '');
                $sheet->setCellValueByColumnAndRow(3, $row, $sol->sede);
                $sheet->setCellValueByColumnAndRow(4, $row, $sol->estado);
                $sheet->setCellValueByColumnAndRow(5, $row, $sol->juzgado);
                $sheet->setCellValueByColumnAndRow(6, $row, $sol->cedula_usuario);
                $sheet->setCellValueByColumnAndRow(7, $row, $sol->email_usuario);
                $sheet->setCellValueByColumnAndRow(8, $row, $sol->nombre_empleado);
                $sheet->setCellValueByColumnAndRow(9, $row, $sol->cedula_empleado);
                $sheet->setCellValueByColumnAndRow(10, $row, $responsableOfj);
                $sheet->setCellValueByColumnAndRow(11, $row, $guantes);
                $sheet->setCellValueByColumnAndRow(12, $row, $tapabocas);
                $sheet->setCellValueByColumnAndRow(13, $row, $escalera);
                $sheet->setCellValueByColumnAndRow(14, $row, $motivoNoImplementos);
                $sheet->setCellValueByColumnAndRow(15, $row, $horaEntrada);
                $sheet->setCellValueByColumnAndRow(16, $row, $horaSalida);
                $sheet->setCellValueByColumnAndRow(17, $row, '-');
                $sheet->setCellValueByColumnAndRow(18, $row, '-');
                $sheet->setCellValueByColumnAndRow(19, $row, '-');
                $sheet->setCellValueByColumnAndRow(20, $row, '-');
                $sheet->setCellValueByColumnAndRow(21, $row, '-');
                $sheet->setCellValueByColumnAndRow(22, $row, '-');
                $sheet->setCellValueByColumnAndRow(23, $row, '-');
                $sheet->setCellValueByColumnAndRow(24, $row, 'SIN REGISTRO');
                $sheet->setCellValueByColumnAndRow(25, $row, '-');
                $sheet->setCellValueByColumnAndRow(26, $row, $sol->observaciones ?: '-');
                $row++;
            }
        }

        foreach (range(1, 26) as $colIndex) {
            $sheet->getColumnDimensionByColumn($colIndex)->setAutoSize(true);
        }

        $writer = new Xlsx($spreadsheet);
        $fileName = 'Registro_Solicitud_Expedientes_' . Carbon::now()->format('Ymd_His') . '.xlsx';

        return new StreamedResponse(function () use ($writer) {
            $writer->save('php://output');
        }, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'max-age=0',
        ]);
    }
}

if (!class_exists('SolicitudSoporte\Http\Controllers\OficinaJudicial\IngresoOficinaJudicialController', false)) {
    class_alias(\App\Http\Controllers\OficinaJudicial\IngresoOficinaJudicialController::class, 'SolicitudSoporte\Http\Controllers\OficinaJudicial\IngresoOficinaJudicialController');
}

