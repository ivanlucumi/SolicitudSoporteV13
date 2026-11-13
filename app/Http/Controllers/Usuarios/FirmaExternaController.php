<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;

use App\Services\Mail\MultiAccountMailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Barryvdh\DomPDF\Facade\Pdf;   // ✅ v3.x — antes era: use Barryvdh\DomPDF\Facade;
use Dompdf\Dompdf;
use Illuminate\Support\Facades\DB;
use Auth;
use Illuminate\Support\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\SoporteUsuario;
use App\Models\Despacho;
use App\Models\Ciudad;
use App\Models\Inventario;
use App\Models\Siniestro;

use App\Models\User;

use App\Models\Empleado;

class FirmaExternaController extends Controller
{
    //
    public function __construct(){
         //$this->middleware('auth');
        // $this->middleware('Reparto');

     }

   
    
    public function PendienteFirma(Request $request, $id, $numcaso, $tecnico, $fecha)
    {
        $soporte = SoporteUsuario::where('id', $id)
            ->where('num_caso', $numcaso)
            ->where('tecnico_id', $tecnico)
            ->where('fecha_atencion', $fecha)
            ->first();

        if (! $soporte || $soporte->estado_soporte !== 'PENDIENTE_FIRMA' || ! empty($soporte->firma)) {
            Session::flash('success', 'Este caso ya esta Cerrado, no se puede firmar!');
            return Redirect::to('/');
        }

        // Guardar en sesión la URL autorizada relativa para recuperarla ante recargas o validaciones fallidas
        session([
            "firma_pendiente_url_{$soporte->id}" => route('pendiente.firma.servicio.publico', [
                'id' => $soporte->id,
                'numcaso' => $soporte->num_caso,
                'tecnico' => $soporte->tecnico_id,
                'fecha' => $soporte->fecha_atencion,
            ], false),
        ]);

        return view('externo.Formulario.FirmaExternaPublico', compact('soporte'));
    }

    /**
     * Evita MethodNotAllowedHttpException (GET no permitido en /firma/documento/soporte/{id})
     * cuando ocurre una recarga del navegador, retroceso o redirección HTTP->HTTPS / www.
     */
    public function resolverGetDirecto(Request $request, $id)
    {
        $soporte = SoporteUsuario::find($id);

        if (! $soporte) {
            return Redirect::to('/')->with('warning', 'El documento de soporte solicitado no existe o el enlace está incompleto.');
        }

        if ($soporte->estado_soporte === 'CERRADO' || ! empty($soporte->firma)) {
            session()->forget("firma_pendiente_url_{$soporte->id}");
            return Redirect::to('/')->with('success', 'Este caso ya esta Cerrado, no se puede firmar!');
        }

        $authorizedUrl = session("firma_pendiente_url_{$soporte->id}");
        if (empty($authorizedUrl)) {
            $authorizedUrl = route('pendiente.firma.servicio.publico', [
                'id' => $soporte->id,
                'numcaso' => $soporte->num_caso,
                'tecnico' => $soporte->tecnico_id,
                'fecha' => $soporte->fecha_atencion,
            ], false);
            session(["firma_pendiente_url_{$soporte->id}" => $authorizedUrl]);
        }

        return redirect($authorizedUrl)->with(
            'warning',
            'No se completó el envío anterior de la firma o se recargó la página. Por favor verifique sus respuestas y confirme su firma.'
        );
    }

    public function FirmaPublico(Request $request, $id)
    {
        $fallbackUrl = session("firma_pendiente_url_{$id}") ?: url()->previous('/');

        // 1) Validación explícita con mensajes claros
        $validator = Validator::make($request->all(), [
            'disposicion'          => 'required|integer|between:1,5',
            'conocimiento_tec'     => 'required|integer|between:1,5',
            'tiempo_aten'          => 'required|integer|between:1,5',
            'avance_caso'          => 'required|integer|between:1,5',
            'observacion_cliente'  => 'required|string|max:2000',
            'firma'                => 'required|string',
        ], [
            'observacion_cliente.required' => 'Por favor escriba sus comentarios u observaciones sobre el servicio recibido.',
            'disposicion.required'         => 'Debe calificar la disposición de atención del ingeniero.',
            'conocimiento_tec.required'    => 'Debe calificar el conocimiento técnico del ingeniero.',
            'tiempo_aten.required'         => 'Debe calificar el tiempo de atención y solución.',
            'avance_caso.required'         => 'Debe calificar la información del avance del caso.',
            'firma.required'               => 'Debe registrar su firma en el recuadro antes de enviar.',
        ]);

        if ($validator->fails()) {
            return redirect($fallbackUrl)
                ->withErrors($validator)
                ->withInput($request->except('firma'));
        }

        // 2) Verificar que el soporte existe y NO esté ya cerrado
        $soporte = SoporteUsuario::findOrFail($id);

        if ($soporte->estado_soporte === 'CERRADO' || ! empty($soporte->firma)) {
            session()->forget("firma_pendiente_url_{$soporte->id}");
            Session::flash('success', 'El documento ya está firmado.');
            return Redirect::to('/');
        }

        DB::beginTransaction();
        try {
            $despacho   = Despacho::where('codigoDespacho', $soporte->despacho_id)->firstOrFail();
            $firma_tec  = User::findOrFail($soporte->tecnico_id);

            // 3) Actualizar únicamente los campos permitidos de firma y calificación
            $soporte->observacion_cliente = trim((string) $request->input('observacion_cliente'));
            $soporte->disposicion         = (int) $request->input('disposicion');
            $soporte->conocimiento_tec    = (int) $request->input('conocimiento_tec');
            $soporte->tiempo_aten         = (int) $request->input('tiempo_aten');
            $soporte->avance_caso         = (int) $request->input('avance_caso');
            $soporte->estado_soporte      = 'CERRADO';
            $soporte->despacho            = $despacho->nombreDespacho;
            $soporte->firma               = (string) $request->input('firma'); // firma cliente (base64)
            $soporte->firma_tecnico       = $firma_tec->firma;
            $soporte->ip_firma            = $request->ip();
            $soporte->save();

            // 4) Datos adicionales para el PDF
            $soporte->cedula_tec = $firma_tec->cedula;

            // 5) Generar PDF
            $pdf = Pdf::loadView('emails/soporte/PdfOnsiteV3', compact('soporte'))
                      ->setPaper('legal', 'portrait')
                      ->setOptions([
                          'isRemoteEnabled' => true,
                          'dpi'             => 150,
                      ]);

            // 6) Preparar datos del correo
            $nombrePdf = $soporte->num_caso
                       . '-' . $soporte->fecha_solicitud
                       . '-' . $soporte->ciudad
                       . '-' . $soporte->seccional
                       . '.pdf';

            $asunto    = $soporte->num_caso . '-' . $soporte->ciudad . '-' . $soporte->gestion;
            $correoTec = $firma_tec->email;
            $pdfOutput = $pdf->output();
            $datosMail = json_decode(json_encode($soporte), true);

            // 7) Enviar correo con PDF adjunto usando enrutador multicuentas y respaldo automático
            /** @var MultiAccountMailService $mailRouter */
            $mailRouter = app(MultiAccountMailService::class);
            $resultadoEnvio = $mailRouter->sendWithFailover(
                function (string $mailerName, $mailer, array $meta) use ($datosMail, $pdfOutput, $nombrePdf, $correoTec, $asunto) {
                    $fromAddress = $meta['from_address'] ?: config('mail.from.address', 'informacion@disajcali.gov.co');
                    $fromName = $meta['from_name'] ?: config('mail.from.name', 'SIRISCALI');

                    $mailer->send(
                        'emails/soporte/comprobantePdf',
                        $datosMail,
                        function ($mail) use ($pdfOutput, $nombrePdf, $correoTec, $asunto, $fromAddress, $fromName) {
                            $mail->from($fromAddress, $fromName);
                            $mail->to($correoTec);
                            $mail->cc('teccoorseccali@cendoj.ramajudicial.gov.co');
                            $mail->subject($asunto);
                            $mail->attachData($pdfOutput, $nombrePdf, ['mime' => 'application/pdf']);
                        }
                    );
                }
            );

            if (! $resultadoEnvio['ok']) {
                throw new \RuntimeException($resultadoEnvio['error'] ?? 'No se pudo enviar el correo de confirmación del PDF firmado.');
            }

            DB::commit();
            session()->forget("firma_pendiente_url_{$soporte->id}");

            Session::flash('success', 'Se remite PDF firmado correctamente.');
            return Redirect::to('/');
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect($fallbackUrl)
                ->with('error', 'Se presentó un error al procesar la firma, informe a soporte: ' . $e->getMessage())
                ->withInput($request->except('firma'));
        }
    }
    

}
