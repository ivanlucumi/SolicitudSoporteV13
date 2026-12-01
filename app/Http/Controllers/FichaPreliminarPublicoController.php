<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\FichaPreliminar;
use App\Models\Despacho;
use App\Models\User;

use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Barryvdh\DomPDF\Facade\Pdf;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use Telegram\Bot\Laravel\Facades\Telegram;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\RegistroCorreo;
use App\Services\CorreoService;
use App\Services\TelegramService;

class FichaPreliminarPublicoController extends Controller
{
    /**
     * Determina si el horario actual permite el envío a despachos de turno.
     *
     * @return bool
     */
    public static function permiteEnvioAhora(): bool
    {
        $now = Carbon::now();
        $dia = (int) $now->isoWeekday(); // 1 = Lunes ... 7 = Domingo

        // Marcas de tiempo base
        $inicioNocturno = $now->copy()->setTime(20, 0, 0); // 20:00
        $finManana      = $now->copy()->setTime(8, 0, 0);  // 08:00

        // Lunes a Jueves: [20:00-24:00) y [00:00-08:00)
        if ($dia >= 1 && $dia <= 4) {
            $esNoche = $now->greaterThanOrEqualTo($inicioNocturno);
            $esMadrugada = $now->lessThan($finManana);
            return $esNoche || $esMadrugada;
        }

        // Viernes: 00:00 - 07:59 y 20:00 - 23:59
        if ($dia === 5) {
            $esMadrugada = $now->lessThan($finManana);
            $esNoche     = $now->greaterThanOrEqualTo($inicioNocturno);
            return $esMadrugada || $esNoche;
        }

        // Sábado: [00:00-08:00) y [20:00-24:00)
        if ($dia === 6) {
            $esMadrugada = $now->lessThan($finManana);
            $esNoche = $now->greaterThanOrEqualTo($inicioNocturno);
            return $esMadrugada || $esNoche;
        }

        // Domingo: [00:00-08:00)
        if ($dia === 7) {
            return $now->lessThan($finManana);
        }

        return false;
    }

    /**
     * Genera un código único alfanumérico para el seguimiento del trámite.
     *
     * @param int $longitud
     * @return string
     */
    protected function generarCodigoUnico(int $longitud = 12): string
    {
        do {
            $codigo = Str::upper(Str::random($longitud));
        } while (FichaPreliminar::where('seguimiento', $codigo)->exists());

        return $codigo;
    }

    /**
     * Vista pública del formulario de solicitud de ficha preliminar.
     */
    public function index()
    {
        if (self::permiteEnvioAhora()) {
            $despachoActivo = Despacho::where('notificacion_ficha_remision', true)->first();
        } else {
            $despachoActivo = null;
        }

        $tipoAudiencia = FichaPreliminar::tipoAudiencia();
        return view('externo.ArchivoPublico.Formulario', compact('tipoAudiencia', 'despachoActivo'));
    }

    /**
     * Encola los correos necesarios para la ficha en la tabla registro_correos.
     *
     * @param FichaPreliminar $reporte
     * @param string $documento
     * @param string $key
     * @return void
     */
    protected function encolarCorreosFicha(FichaPreliminar $reporte, string $documento, string $key): void
    {
        $correoNotificacion = strtolower($reporte->email_notificacion);
        try {
            $data = json_decode(json_encode($reporte), true);
            $asunto = "SOLICITUD  " . $reporte->tipo_solicitud . " " . $key;

            // Correo 1: Notificación general de control
            CorreoService::encolar(
                $reporte->id,
                'emails/fichas/CorreoFicha',
                $data,
                'avargasmo@cendoj.ramajudicial.gov.co',
                'soportesiris@outlook.com',
                $asunto,
                []
            );

            // Correo 2: Despacho activo de turno si aplica ventana horaria
            if (self::permiteEnvioAhora()) {
                try {
                    $despachoActivo = Despacho::where('notificacion_ficha_remision', true)->first();

                    if ($despachoActivo) {
                        $DespachoTurno = str_replace(" ", "", $despachoActivo->correoD);

                        if ($reporte->tipo_solicitud == 'AUDIENCIA GARANTIAS ACTOS URGENTES') {
                            CorreoService::encolar(
                                $reporte->id,
                                'emails/fichas/CorreoFicha',
                                $data,
                                $DespachoTurno,
                                'soportesiris@outlook.com',
                                $asunto,
                                []
                            );

                            $despachoTexto = "Esta recibiendo este correo porque su solicitud ha sido asignada al Juzgado " 
                                . ($despachoActivo->nombreDespacho ?? 'no informado') 
                                . " (correo: " . ($despachoActivo->correoD ?? 'no informado') . "), conforme al turno vigente.";

                            $data['despacho_turno'] = $despachoTexto;

                            CorreoService::encolar(
                                $reporte->id,
                                'emails/fichas/CorreoFichaDespachoTurno',
                                $data,
                                $correoNotificacion,
                                null,
                                $asunto,
                                []
                            );

                            $reporte->update([
                                'despacho_turno' => $despachoTexto,
                            ]);
                        }
                    } else {
                        Log::warning('No se encontró un despacho activo configurado para la notificación.');
                    }
                } catch (\Throwable $e) {
                    Log::error('Aviso: Error configurando despacho activo de turno: ' . $e->getMessage());
                }
            }

            // Correo 3: Envíos específicos según tipo de solicitud
            if ($reporte->tipo_solicitud == 'AUDIENCIA GARANTIAS ACTOS URGENTES') {
                CorreoService::encolar(
                    $reporte->id,
                    'emails/fichas/CorreoFicha',
                    $data,
                    'saspacali@cendoj.ramajudicial.gov.co',
                    null,
                    $asunto,
                    []
                );
            } elseif ($reporte->tipo_solicitud == 'AUDIENCIA GARANTIAS PROGRAMADAS') {
                CorreoService::encolar(
                    $reporte->id,
                    'emails/fichas/CorreoFicha',
                    $data,
                    'reprograspacali@cendoj.ramajudicial.gov.co',
                    'soportesiris@outlook.com',
                    $asunto,
                    []
                );
            } else {
                CorreoService::encolar(
                    $reporte->id,
                    'emails/fichas/CorreoFicha',
                    $data,
                    'auxrecospa02cali@cendoj.ramajudicial.gov.co',
                    null,
                    $asunto,
                    []
                );
            }

            // Correo 4: Copia de confirmación al solicitante si fue fuera de horario
            if (!self::permiteEnvioAhora()) {
                CorreoService::encolar(
                    $reporte->id,
                    'emails/fichas/CorreoFicha',
                    $data,
                    $correoNotificacion,
                    null,
                    $asunto,
                    []
                );
            }

            // Correo 5: Copia de respaldo con adjunto
            $adjuntoRuta = "/home/disajcal/public_html/fichaPreliminar/" . $documento;
            if (!file_exists($adjuntoRuta)) {
                $storageRuta = storage_path('app/fichapreliminar/' . $documento);
                if (file_exists($storageRuta)) {
                    $adjuntoRuta = $storageRuta;
                }
            }

            CorreoService::encolar(
                $reporte->id,
                'emails/fichas/CorreoFicha',
                $data,
                'soportesiris@outlook.com',
                null,
                $asunto,
                [$adjuntoRuta]
            );

        } catch (\Throwable $e) {
            Log::error('Error registrando cola de correos para ficha ID ' . $reporte->id . ': ' . $e->getMessage());
        }
    }

    /**
     * Almacenamiento seguro de la ficha preliminar en base de datos.
     * Retorna inmediatamente los datos del trámite radicado para mostrar el modal al usuario
     * y desacopla el envío de correos evitando bloqueos en hosting compartido.
     */
    public function Ficha_Preliminar_store(Request $request)
    {
        if (!$request->filled('captcha') && $request->filled('g-recaptcha-response')) {
            $request->merge(['captcha' => $request->input('g-recaptcha-response')]);
        }

        $validator = Validator::make($request->all(), [
            'captcha'                 => 'required|captcha',
            'procesado'               => 'required',
            'cedula_procesado'        => 'required',
            'tipo_solicitud'          => 'required|max:50',
            'telefono'                => 'required|max:13',
            'numero_radicado_proceso' => 'required|numeric|digits:23',
            'email_notificacion'      => 'required|max:120|email',
            'quien_solicita'          => 'required|max:100',
            'cedula_quien_solicita'   => 'required|max:13',
        ], [
            'captcha.captcha'                 => 'El código de seguridad de la imagen no coincide o ha expirado.',
            'numero_radicado_proceso.digits' => 'El número de radicado debe tener exactamente 23 dígitos.',
            'email_notificacion.email'        => 'Debe ingresar un correo electrónico válido.',
        ]);

        if ($validator->fails()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Por favor verifique los campos señalados en el formulario.',
                    'errors'  => $validator->errors()
                ], 422);
            }
            return Redirect::back()->withErrors($validator)->withInput();
        }

        // 1. Validar que se haya subido un archivo PDF válido
        if (!$request->hasFile('anexos') && !isset($_FILES['anexos'])) {
            $msg = 'Debe adjuntar un documento de solicitud en formato PDF!';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            Session::flash('error', $msg);
            return Redirect::back()->withInput();
        }

        $archivo = $request->file('anexos');
        $extension = strtolower($archivo ? $archivo->getClientOriginalExtension() : pathinfo($_FILES['anexos']['name'] ?? '', PATHINFO_EXTENSION));
        if ($extension !== 'pdf') {
            $msg = 'El Documento Cargado Debe Ser en Formato Pdf!';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            Session::flash('error', $msg);
            return Redirect::back()->withInput();
        }

        // Validar tamaño máximo (17 MB)
        $tamBytes = $archivo ? $archivo->getSize() : intval($_FILES['anexos']['size'] ?? 0);
        $tamDemanda = $tamBytes / (1024 * 1024);
        if ($tamDemanda <= 0 || $tamDemanda > 17) {
            $msg = 'Verifique el tamaño del documento (máximo 17 MB)!';
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            Session::flash('error', $msg);
            return Redirect::back()->withInput();
        }

        $shortCode = Str::random(6);
        $documento = $request->numero_radicado_proceso . strtoupper($request->tipo_solicitud) . $shortCode . Carbon::now()->format('Ymd_His') . ".pdf";

        // Guardar archivo en disco (con soporte para hosting compartido y almacenamiento local)
        try {
            $guardado = false;
            try {
                $contenido = file_get_contents($archivo->getRealPath());
                $guardado = \Storage::disk('fichapreliminar')->put($documento, $contenido);
            } catch (\Throwable $exDisk) {
                Log::warning('Aviso al guardar en disco fichapreliminar: ' . $exDisk->getMessage());
            }

            if (!$guardado) {
                $dirDestino = storage_path('app/fichapreliminar');
                if (!file_exists($dirDestino)) {
                    @mkdir($dirDestino, 0775, true);
                }
                $guardado = @copy($archivo->getRealPath(), $dirDestino . DIRECTORY_SEPARATOR . $documento);
            }
        } catch (\Throwable $e) {
            Log::error('Error almacenando archivo de ficha preliminar: ' . $e->getMessage());
            $msg = 'Error al guardar el archivo adjunto: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 500);
            }
            Session::flash('error', $msg);
            return Redirect::back()->withInput();
        }

        $key = $this->generarCodigoUnico(12);

        // 2. GUARDAR Y ASEGURAR EL REGISTRO DE LA SOLICITUD EN BASE DE DATOS
        DB::beginTransaction();
        try {
            $reporte = FichaPreliminar::create([
                'numero_radicado_proceso' => $request['numero_radicado_proceso'],
                'procesado'               => strtoupper($request->procesado),
                'cedula_procesado'        => $request->cedula_procesado,
                'tipo_solicitud'          => strtoupper($request->tipo_solicitud),
                'anexos'                  => $documento,
                'email_notificacion'      => strtolower($request['email_notificacion']),
                'telefono'                => $request['telefono'],
                'despacho_remite'         => "Solicitud Externa ",
                'quien_solicita'          => $request['quien_solicita'],
                'cedula_quien_solicita'   => $request['cedula_quien_solicita'],
                'fecha_solicitud'         => Carbon::now()->toDateTimeString(),
                'ip'                      => $request->ip(),
                'seguimiento'             => $key,
            ]);

            // Encolar correos en la base de datos (relacionados con $reporte->id)
            $this->encolarCorreosFicha($reporte, $documento, $key);

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollback();
            Log::error('Fallo al guardar FichaPreliminar en base de datos: ' . $e->getMessage());
            $errorMsg = 'Se presentó un error al almacenar la solicitud en la base de datos: ' . $e->getMessage();
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => $errorMsg], 500);
            }
            return back()->with('error', $errorMsg)->withInput();
        }

        // Datos del trámite para el modal y respuesta al usuario
        $correoNotificacion = strtolower($reporte->email_notificacion);
        $fechaSolicitud     = $reporte->fecha_solicitud;

        $solicitudData = [
            'success'                 => true,
            'message'                 => 'Solicitud registrada correctamente en la base de datos.',
            'id'                      => $reporte->id,
            'numero_radicado_proceso' => $reporte->numero_radicado_proceso,
            'seguimiento'             => $key,
            'fecha_solicitud'         => $fechaSolicitud,
            'email_notificacion'      => $correoNotificacion,
            'procesado'               => $reporte->procesado,
            'cedula_procesado'        => $reporte->cedula_procesado,
            'quien_solicita'          => $reporte->quien_solicita,
            'cedula_quien_solicita'   => $reporte->cedula_quien_solicita,
            'tipo_solicitud'          => $reporte->tipo_solicitud,
            'despacho_turno'          => $reporte->despacho_turno ?? null,
            'url_notificacion'        => route('publico.ficha.preliminar.enviarNotificacion', ['id' => $reporte->id]),
        ];

        // Si la petición es AJAX/JSON (comportamiento desacoplado con modal inmediato)
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($solicitudData);
        }

        // Fallback para envíos estándar no-AJAX
        $mensaje = "Solicitud Realizada Con Éxito!!<br>
                    <strong>Código de seguimiento:</strong> {$key}<br>
                    <strong>Radicado:</strong> {$reporte->numero_radicado_proceso}<br>
                    <strong>Fecha Solicitud:</strong> {$fechaSolicitud}<br>
                    <strong>Se remitió respuesta a:</strong> {$correoNotificacion}";

        return redirect()->back()
            ->with('solicitud_exitosa', $solicitudData)
            ->with('success', $mensaje);
    }

    /**
     * Envía las notificaciones por correo de la ficha de forma desacoplada y asíncrona.
     * Diseñado para hosting compartido: valida timeouts, cuotas de correo y retorna
     * el estado real (éxito o error) para informar al usuario sin comprometer el registro BD.
     *
     * @param Request $request
     * @param int $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function enviarNotificacionCorreo(Request $request, int $id)
    {
        $validator = Validator::make(array_merge($request->all(), ['id' => $id]), [
            'id'          => 'required|integer',
            'seguimiento' => 'required|string|max:30',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'estado'  => 'ERROR_VALIDACION',
                'message' => 'Parámetros de verificación inválidos.',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Validación de seguridad IDOR: El código de seguimiento debe coincidir exactamente
        $ficha = FichaPreliminar::where('id', $id)
            ->where('seguimiento', $request->seguimiento)
            ->first();

        if (!$ficha) {
            return response()->json([
                'success' => false,
                'estado'  => 'NO_AUTORIZADO',
                'message' => 'Solicitud no encontrada o código de seguimiento no autorizado.'
            ], 404);
        }

        // Prevención de timeouts en hosting compartido (limitar ejecución de script)
        if (function_exists('set_time_limit')) {
            @set_time_limit(45);
        }

        // 1. Consultar y despachar correos pendientes para notificar al solicitante y despachos
        $correosPendientes = RegistroCorreo::where('ficha_id', $ficha->id)
            ->where('estado', 'PENDIENTE')
            ->where('destinatario', 'NOT LIKE', 'telegram:%')
            ->get();

        $totalEnviados = 0;
        $totalFallidos = 0;
        $errores = [];

        foreach ($correosPendientes as $correo) {
            try {
                $enviado = CorreoService::enviarDesdeRegistro($correo);
                if ($enviado) {
                    $totalEnviados++;
                } else {
                    $totalFallidos++;
                    $correo->refresh();
                    $errores[] = $correo->mensaje_error ?? 'Error de conexión con servidor de correo.';
                }
            } catch (\Throwable $e) {
                $totalFallidos++;
                $errores[] = $e->getMessage();
                Log::error("Fallo enviando correo ID {$correo->id} para ficha ID {$ficha->id}: " . $e->getMessage());
            }
        }

        // 2. DESPUÉS DE NOTIFICAR AL USUARIO: Enviar notificación a Telegram con reintentos
        // En caso de microcortes o fallo, reintenta de inmediato y persiste en cola para reintento automático
        $resultadoTelegram = TelegramService::enviarNotificacionFichaConReintentos($ficha, 3);

        if ($correosPendientes->isEmpty()) {
            $enviadosPrevios = RegistroCorreo::where('ficha_id', $ficha->id)
                ->where('estado', 'ENVIADO')
                ->where('destinatario', 'NOT LIKE', 'telegram:%')
                ->count();

            return response()->json([
                'success'        => true,
                'estado'         => 'ENVIADO',
                'message'        => $enviadosPrevios > 0 
                    ? 'La notificación ya fue enviada satisfactoriamente a los destinatarios.' 
                    : 'No hay correos pendientes de envío para esta solicitud.',
                'destinatario'   => $ficha->email_notificacion,
                'total_enviados' => $enviadosPrevios,
                'total_fallidos' => 0,
                'telegram'       => $resultadoTelegram,
            ]);
        }

        // Si todos los correos pendientes se enviaron exitosamente
        if ($totalFallidos === 0) {
            return response()->json([
                'success'        => true,
                'estado'         => 'ENVIADO',
                'message'        => 'Notificación enviada exitosamente a ' . $ficha->email_notificacion . ' y despachos judiciales asignados.',
                'destinatario'   => $ficha->email_notificacion,
                'total_enviados' => $totalEnviados,
                'total_fallidos' => 0,
                'telegram'       => $resultadoTelegram,
            ]);
        }

        // Si se enviaron algunos pero fallaron otros
        if ($totalEnviados > 0 && $totalFallidos > 0) {
            return response()->json([
                'success'        => true,
                'estado'         => 'PARCIAL',
                'message'        => 'Su trámite está registrado en el sistema. Se enviaron ' . $totalEnviados . ' correos con éxito; los correos restantes quedaron en cola de reintento automático.',
                'destinatario'   => $ficha->email_notificacion,
                'total_enviados' => $totalEnviados,
                'total_fallidos' => $totalFallidos,
                'errores'        => $errores,
                'telegram'       => $resultadoTelegram,
            ]);
        }

        // Si todos los envíos fallaron (latencia SMTP / cuota hosting compartido)
        return response()->json([
            'success'        => false,
            'estado'         => 'FALLIDO',
            'message'        => 'Su solicitud fue radicada con el número ' . $ficha->numero_radicado_proceso . '. El servidor de correo del hosting compartido presentó una demora temporal. La notificación quedó guardada en cola y se enviará automáticamente.',
            'destinatario'   => $ficha->email_notificacion,
            'total_enviados' => 0,
            'total_fallidos' => $totalFallidos,
            'errores'        => $errores,
            'telegram'       => $resultadoTelegram,
        ]);
    }

    /**
     * Formulario de consulta de estado por número de radicado y seguimiento.
     */
    public function Ficha_Preliminar_consulta(Request $request)
    {
        return view('fichaRemision.Preliminar.FormConsulta');
    }

    /**
     * Resultado de la consulta de estado de ficha preliminar.
     */
    public function Ficha_Preliminar_consulta_resultado(Request $request)
    {
        if (!$request->filled('captcha') && $request->filled('g-recaptcha-response')) {
            $request->merge(['captcha' => $request->input('g-recaptcha-response')]);
        }

        $this->validate($request, [
            'captcha'                 => 'required|captcha',
            'numero_radicado_proceso' => 'required|numeric|digits:23',
            'num_seguimiento'         => 'required',
        ]);

        $consulta = FichaPreliminar::where('seguimiento', $request->num_seguimiento)
            ->where('numero_radicado_proceso', $request->numero_radicado_proceso)
            ->first();

        $tipoAudiencia = FichaPreliminar::tipoAudiencia();

        return view('fichaRemision.Preliminar.Consulta', compact('consulta', 'tipoAudiencia'));
    }
}
