<?php

namespace App\Services;

use App\Models\RegistroCorreo;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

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
     * @return RegistroCorreo
     */
    public static function encolar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos = [])
    {
        $destinatarioStr = is_array($destinatarios) ? implode(',', array_filter(array_map('trim', $destinatarios))) : trim((string)$destinatarios);
        $ccStr = is_array($cc) ? implode(',', array_filter(array_map('trim', $cc))) : ($cc ? trim((string)$cc) : null);

        return RegistroCorreo::create([
            'ficha_id' => $fichaId,
            'vista' => $vista,
            'datos_json' => json_encode($datos),
            'destinatario' => $destinatarioStr,
            'con_copia' => $ccStr,
            'asunto' => $asunto,
            'adjuntos_json' => json_encode($adjuntos ?: []),
            'estado' => 'PENDIENTE',
            'intentos' => 0
        ]);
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
     * @return RegistroCorreo
     */
    public static function encolarYEnviar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos = [])
    {
        $registro = self::encolar($fichaId, $vista, $datos, $destinatarios, $cc, $asunto, $adjuntos);

        try {
            self::enviarDesdeRegistro($registro);
        } catch (\Throwable $e) {
            Log::warning('Fallo al intentar envio inmediato de correo ID ' . $registro->id . ': ' . $e->getMessage());
        }

        return $registro;
    }

    /**
     * Intenta enviar el correo tomando la información de un modelo RegistroCorreo.
     * Actualiza el estado a ENVIADO o FALLIDO y registra el error de Amazon SES / SMTP.
     *
     * @param RegistroCorreo $registro
     * @return bool
     */
    public static function enviarDesdeRegistro(RegistroCorreo $registro)
    {
        try {
            // Si el registro corresponde a una notificación de Telegram en cola
            if (str_starts_with((string)$registro->destinatario, 'telegram:')) {
                return \App\Services\TelegramService::enviarDesdeRegistro($registro);
            }

            $registro->intentos = (int)$registro->intentos + 1;

            $datos = json_decode($registro->datos_json, true) ?? [];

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

            Mail::send($registro->vista, $datos, function ($mail) use ($destinatarios, $cc, $asunto, $adjuntos) {
                $mail->from('informacion@disajcali.gov.co', 'SIRISCALI');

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

            // Envío exitoso
            $registro->estado = 'ENVIADO';
            $registro->mensaje_error = null;
            $registro->save();

            Log::info("Correo ID {$registro->id} enviado exitosamente a: " . implode(', ', $destinatarios));
            return true;

        } catch (\Exception $e) {
            $registro->estado = 'FALLIDO';
            $registro->mensaje_error = 'Exception Amazon SES/SMTP: ' . $e->getMessage();
            $registro->save();

            Log::error("Error enviando correo ID {$registro->id}: " . $e->getMessage(), [
                'registro_id' => $registro->id,
                'destinatario' => $registro->destinatario
            ]);

            return false;

        } catch (\Throwable $t) {
            $registro->estado = 'FALLIDO';
            $registro->mensaje_error = 'Throwable Amazon SES/SMTP: ' . $t->getMessage();
            $registro->save();

            Log::error("Fallo crítico enviando correo ID {$registro->id}: " . $t->getMessage(), [
                'registro_id' => $registro->id
            ]);

            return false;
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
