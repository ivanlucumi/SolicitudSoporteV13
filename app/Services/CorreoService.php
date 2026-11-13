<?php

namespace App\Services;

use App\Models\RegistroCorreo;
use App\Services\Mail\MultiAccountMailService;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class CorreoService
{
    /**
     * Registra un correo en la tabla de salida (estado PENDIENTE) sin bloquear la petición HTTP.
     * Ideal para hosting compartido donde los envíos se procesan periódicamente.
     *
     * @param int|null $fichaId
     * @param string $vista
     * @param array $datos
     * @param string|array $destinatarios
     * @param string|array|null $cc
     * @param string $asunto
     * @param array|null $adjuntos
     * @param int|string|null $cuentaCorreo Cuenta explícita (ID, código o proveedor)
     * @return RegistroCorreo
     */
    public static function encolar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos = [], $cuentaCorreo = null)
    {
        $destinatarioStr = is_array($destinatarios) ? implode(',', array_filter(array_map('trim', $destinatarios))) : trim((string)$destinatarios);
        $ccStr = is_array($cc) ? implode(',', array_filter(array_map('trim', $cc))) : ($cc ? trim((string)$cc) : null);

        $datosArray = is_array($datos) ? $datos : [];
        if ($cuentaCorreo !== null && !is_numeric($cuentaCorreo)) {
            $datosArray['_mail_account'] = (string) $cuentaCorreo;
        }

        $payload = [
            'ficha_id' => $fichaId,
            'vista' => $vista,
            'datos_json' => json_encode($datosArray),
            'destinatario' => $destinatarioStr,
            'con_copia' => $ccStr,
            'asunto' => $asunto,
            'adjuntos_json' => json_encode($adjuntos ?: []),
            'estado' => 'PENDIENTE',
            'intentos' => 0
        ];

        if (is_numeric($cuentaCorreo) && Schema::hasColumn('registro_correos', 'cuenta_correo_id')) {
            $payload['cuenta_correo_id'] = (int) $cuentaCorreo;
        }

        return RegistroCorreo::create($payload);
    }

    /**
     * Encola el correo y lo intenta enviar inmediatamente.
     * Mantiene compatibilidad con módulos existentes. Si falla, queda en estado FALLIDO.
     *
     * @param int|null $fichaId
     * @param string $vista
     * @param array $datos
     * @param string|array $destinatarios
     * @param string|array|null $cc
     * @param string $asunto
     * @param array|null $adjuntos
     * @param int|string|null $cuentaCorreo
     * @return RegistroCorreo
     */
    public static function encolarYEnviar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos = [], $cuentaCorreo = null)
    {
        $registro = self::encolar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos, $cuentaCorreo);

        try {
            self::enviarDesdeRegistro($registro);
        } catch (\Throwable $e) {
            Log::warning('Fallo al intentar envio inmediato de correo ID ' . $registro->id . ': ' . $e->getMessage());
        }

        return $registro;
    }

    /**
     * Intenta enviar el correo tomando la información de un modelo RegistroCorreo.
     * Soporta múltiples cuentas/canales (Amazon SES, Hosting directo, Office 365) y respaldo automático.
     *
     * @param RegistroCorreo $registro
     * @param string|null $cuentaPreferida ID, código o proveedor para forzar canal
     * @param bool $permitirRespaldo Conmutar automáticamente a cuentas de respaldo si falla la primaria
     * @return bool
     */
    public static function enviarDesdeRegistro(RegistroCorreo $registro, ?string $cuentaPreferida = null, bool $permitirRespaldo = true)
    {
        try {
            // Si el registro corresponde a una notificación de Telegram en cola
            if (str_starts_with((string)$registro->destinatario, 'telegram:')) {
                return \App\Services\TelegramService::enviarDesdeRegistro($registro);
            }

            $registro->intentos = (int)$registro->intentos + 1;

            $datos = json_decode($registro->datos_json, true) ?? [];
            $preferredFromDatos = $datos['_mail_account'] ?? null;
            unset($datos['_mail_account']);

            // Re-hidratar modelo si es un correo de siniestro
            if ($registro->vista === 'encuesta_siniestro.correo' && isset($datos['siniestro']['id'])) {
                $datos['siniestro'] = \App\Models\EncuestaSiniestro::with('elementos.fotos', 'user')->find($datos['siniestro']['id']);
            }

            $destinatarios = array_filter(array_map('trim', explode(',', (string)$registro->destinatario)));
            $cc = $registro->con_copia ? array_filter(array_map('trim', explode(',', (string)$registro->con_copia))) : [];
            $asunto = $registro->asunto;
            $adjuntos = $registro->adjuntos_json ? json_decode($registro->adjuntos_json, true) : [];

            if (empty($destinatarios)) {
                $registro->estado = 'FALLIDO';
                $registro->mensaje_error = 'No se especificaron destinatarios válidos.';
                $registro->save();
                return false;
            }

            $preferred = $cuentaPreferida
                ?: ($registro->cuenta_correo_id ? (string) $registro->cuenta_correo_id : ($preferredFromDatos ? (string) $preferredFromDatos : null));

            /** @var MultiAccountMailService $mailRouter */
            $mailRouter = app(MultiAccountMailService::class);
            $resultado = $mailRouter->sendWithFailover(
                function (string $mailerName, $mailer, array $meta) use ($registro, $datos, $destinatarios, $cc, $asunto, $adjuntos) {
                    $fromAddress = $meta['from_address'] ?: config('mail.from.address', 'informacion@disajcali.gov.co');
                    $fromName = $meta['from_name'] ?: config('mail.from.name', 'SIRISCALI');

                    $mailer->send($registro->vista, $datos, function ($mail) use ($destinatarios, $cc, $asunto, $adjuntos, $fromAddress, $fromName) {
                        $mail->from($fromAddress, $fromName);

                        foreach ($destinatarios as $to) {
                            $mail->to($to);
                        }

                        if ($archiveBcc = config('mail.archive_bcc')) {
                            $mail->bcc($archiveBcc);
                        }

                        foreach ($cc as $copia) {
                            $mail->cc($copia);
                        }

                        $mail->subject($asunto);
                        $mail->priority(1);

                        if (is_array($adjuntos)) {
                            foreach ($adjuntos as $adjunto) {
                                if (!empty($adjunto) && file_exists($adjunto) && is_readable($adjunto)) {
                                    $mail->attach($adjunto);
                                }
                            }
                        }
                    });
                },
                $preferred,
                $permitirRespaldo
            );

            if (! $resultado['ok']) {
                $registro->estado = 'FALLIDO';
                $registro->mensaje_error = 'Error SMTP/Multi-Cuenta: ' . ($resultado['error'] ?? 'Fallo desconocido');
                $registro->save();

                Log::error("Error enviando correo ID {$registro->id}: " . $registro->mensaje_error, [
                    'registro_id' => $registro->id,
                    'destinatario' => $registro->destinatario,
                ]);

                return false;
            }

            // Envío exitoso
            $registro->estado = 'ENVIADO';
            $registro->mensaje_error = null;
            self::registrarAuditoriaCanal($registro, $resultado);
            $registro->save();

            Log::info("Correo ID {$registro->id} enviado exitosamente vía [{$resultado['mailer']}] a: " . implode(', ', $destinatarios));
            return true;

        } catch (\Exception $e) {
            $registro->estado = 'FALLIDO';
            $registro->mensaje_error = 'Exception SMTP/Correo: ' . $e->getMessage();
            $registro->save();

            Log::error("Error enviando correo ID {$registro->id}: " . $e->getMessage(), [
                'registro_id' => $registro->id,
                'destinatario' => $registro->destinatario
            ]);

            return false;

        } catch (\Throwable $t) {
            $registro->estado = 'FALLIDO';
            $registro->mensaje_error = 'Throwable SMTP/Correo: ' . $t->getMessage();
            $registro->save();

            Log::error("Fallo crítico enviando correo ID {$registro->id}: " . $t->getMessage(), [
                'registro_id' => $registro->id
            ]);

            return false;
        }
    }

    /**
     * Registra trazabilidad de canal/remitente cuando la tabla posee las columnas extendidas.
     *
     * @param array<string, mixed> $resultado
     */
    private static function registrarAuditoriaCanal(RegistroCorreo $registro, array $resultado): void
    {
        try {
            if (! Schema::hasColumn('registro_correos', 'mailer_usado')) {
                return;
            }
            if (! empty($resultado['cuenta_id']) && Schema::hasColumn('registro_correos', 'cuenta_correo_id')) {
                $registro->cuenta_correo_id = (int) $resultado['cuenta_id'];
            }
            $registro->mailer_usado = $resultado['mailer'] ?? null;
            if (Schema::hasColumn('registro_correos', 'remitente_usado')) {
                $registro->remitente_usado = $resultado['from'] ?? null;
            }
        } catch (\Throwable) {
            // Ignorar si un entorno de prueba usa esquema legado mínimo
        }
    }

    /**
     * Procesa la cola de correos pendientes y fallidos de la tabla registro_correos.
     * Diseñado para ejecutarse periódicamente mediante Cron en hosting compartido.
     *
     * @param int $limite
     * @return array
     */
    public static function procesarCola($limite = 30)
    {
        $enviados = 0;
        $fallidos = 0;

        // 1. Prioridad: Correos PENDIENTES
        $pendientes = RegistroCorreo::where('estado', 'PENDIENTE')
            ->orderBy('id', 'asc')
            ->limit($limite)
            ->get();

        foreach ($pendientes as $registro) {
            $ok = self::enviarDesdeRegistro($registro);
            if ($ok) {
                $enviados++;
            } else {
                $fallidos++;
            }
            // Pequeña pausa (0.25 seg) para respetar cuotas de envío de Amazon SES
            usleep(250000);
        }

        // 2. Si queda cupo en el límite, reintentar FALLIDOS con menos de 3 intentos
        $cupoRestante = $limite - $pendientes->count();
        if ($cupoRestante > 0) {
            $reintentos = RegistroCorreo::where('estado', 'FALLIDO')
                ->where('intentos', '<', 3)
                ->orderBy('id', 'asc')
                ->limit($cupoRestante)
                ->get();

            foreach ($reintentos as $registro) {
                $ok = self::enviarDesdeRegistro($registro);
                if ($ok) {
                    $enviados++;
                } else {
                    $fallidos++;
                }
                usleep(250000);
            }
        }

        return [
            'procesados' => $enviados + $fallidos,
            'enviados' => $enviados,
            'fallidos' => $fallidos
        ];
    }
}
