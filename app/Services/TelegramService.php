<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Telegram\Bot\Laravel\Facades\Telegram;
use App\Models\FichaPreliminar;
use App\Models\RegistroCorreo;

class TelegramService
{
    protected $botToken;
    protected $chatId;

    public function __construct()
    {
        $this->botToken = env('TELEGRAM_BOT_TOKEN_5');
        $this->chatId   = env('TELEGRAM_CHANNEL_ID_5');
    }

    public function enviarNotificacion($notificacion)
    {
        $mensaje =
            "<b>🔔 NUEVA NOVEDAD REGISTRADA</b>\n\n"
            . "👤 <b>Usuario:</b> {$notificacion->usuario}\n"
            . "🏙️ <b>Ciudad:</b> {$notificacion->ciudad}\n"
            . "🏢 <b>Edificio:</b> {$notificacion->edificio}\n"
            . "📍 <b>Dirección:</b> {$notificacion->direccion}\n"
            . "📝 <b>Descripción:</b> {$notificacion->descripcion}\n"
            . "📅 <b>Fecha:</b> " . $notificacion->created_at->format('d/m/Y H:i:s');

        try {
            Telegram::sendMessage([
                'chat_id'    => env('TELEGRAM_CHANNEL_ID', $this->chatId),
                'parse_mode' => 'HTML',
                'text'       => $mensaje
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Error al enviar notificación a Telegram: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Callback para pruebas automatizadas (evita limitaciones de clases final en Mockery).
     *
     * @var callable|null
     */
    public static $telegramSender = null;

    /**
     * Despacha el mensaje a Telegram o al interceptor de pruebas si está configurado.
     *
     * @param array $params
     * @return mixed
     */
    public static function despacharMensaje(array $params)
    {
        if (is_callable(self::$telegramSender)) {
            return call_user_func(self::$telegramSender, $params);
        }

        return Telegram::sendMessage($params);
    }

    /**
     * Formatea el mensaje institucional para el canal judicial de Telegram.
     *
     * @param FichaPreliminar $ficha
     * @return string
     */
    public static function formatearMensajeFicha(FichaPreliminar $ficha): string
    {
        $esActoUrgente = ($ficha->tipo_solicitud === 'AUDIENCIA GARANTIAS ACTOS URGENTES');
        $encabezado = $esActoUrgente
            ? "⚠️ <b>SOLICITUD DE AUDIENCIA - ACTOS URGENTES (36 HORAS)</b>"
            : "🔔 <b>SOLICITUD DE AUDIENCIA PRELIMINAR</b>";

        return $encabezado . "\n\n"
            . "👤 <b>Quien Solicita:</b> " . htmlspecialchars($ficha->quien_solicita ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "🆔 <b>Cédula Solicitante:</b> " . htmlspecialchars($ficha->cedula_quien_solicita ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "⚖️ <b>Radicación (23 Dígitos):</b> " . htmlspecialchars($ficha->numero_radicado_proceso ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "📋 <b>Tipo Solicitud:</b> " . htmlspecialchars($ficha->tipo_solicitud ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "🧑‍⚖️ <b>Procesado:</b> " . htmlspecialchars($ficha->procesado ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "🔑 <b>Código Seguimiento:</b> " . htmlspecialchars($ficha->seguimiento ?? 'No informado', ENT_QUOTES, 'UTF-8') . "\n"
            . "📅 <b>Fecha Solicitud:</b> " . ($ficha->fecha_solicitud ?? now()->toDateTimeString()) . "\n"
            . "📧 <b>Correo Notificación:</b> " . htmlspecialchars($ficha->email_notificacion ?? 'No informado', ENT_QUOTES, 'UTF-8');
    }

    /**
     * Envía la notificación de la Ficha a Telegram con reintentos inmediatos y persistencia en cola si falla.
     * Diseñado para hosting compartido: absorbe microcortes y si no llega, lo encola para reintento automático.
     *
     * @param FichaPreliminar $ficha
     * @param int $maxIntentosInmediatos
     * @return array
     */
    public static function enviarNotificacionFichaConReintentos(FichaPreliminar $ficha, int $maxIntentosInmediatos = 3): array
    {
        $chatId = env('TELEGRAM_CHANNEL_ID', '-1001666229135');
        $mensaje = self::formatearMensajeFicha($ficha);
        $ultimoError = null;
        $exito = false;
        $intentos = 0;

        for ($i = 1; $i <= $maxIntentosInmediatos; $i++) {
            $intentos = $i;
            try {
                self::despacharMensaje([
                    'chat_id'    => $chatId,
                    'parse_mode' => 'HTML',
                    'text'       => $mensaje,
                ]);

                $exito = true;
                Log::info("Notificación Telegram enviada exitosamente para ficha ID {$ficha->id} en el intento {$i}.");
                break;
            } catch (\Throwable $e) {
                $ultimoError = $e->getMessage();
                Log::warning("Intento {$i}/{$maxIntentosInmediatos} fallido al enviar Telegram para ficha ID {$ficha->id}: {$ultimoError}");

                // Retroceso exponencial entre intentos (0.5s, 1s...)
                if ($i < $maxIntentosInmediatos) {
                    usleep(500000 * $i);
                }
            }
        }

        // Si se envió exitosamente en los intentos inmediatos
        if ($exito) {
            // Actualizar si existía un registro en cola previo
            try {
                RegistroCorreo::where('ficha_id', $ficha->id)
                    ->where('destinatario', 'LIKE', 'telegram:%')
                    ->update([
                        'estado'        => 'ENVIADO',
                        'intentos'      => $intentos,
                        'mensaje_error' => null,
                    ]);
            } catch (\Throwable $t) {
                Log::warning("No se pudo actualizar registro_correos para Telegram ficha ID {$ficha->id}: " . $t->getMessage());
            }

            return [
                'success'  => true,
                'estado'   => 'ENVIADO',
                'intentos' => $intentos,
                'mensaje'  => 'Notificación a Telegram entregada exitosamente.',
                'error'    => null,
            ];
        }

        // Si fallaron todos los intentos inmediatos: REGISTRAR EN COLA PARA REINTENTO AUTOMÁTICO
        Log::error("Todos los intentos inmediatos ({$maxIntentosInmediatos}) a Telegram fallaron para ficha ID {$ficha->id}. Registrando en cola para reintento automático.");

        self::encolarReintentoTelegram($ficha, $chatId, $mensaje, $intentos, $ultimoError);

        return [
            'success'  => false,
            'estado'   => 'REINTENTANDO',
            'intentos' => $intentos,
            'mensaje'  => 'La notificación de Telegram no pudo entregarse de inmediato tras ' . $intentos . ' intentos. Ha quedado guardada en cola para reintento automático.',
            'error'    => $ultimoError,
        ];
    }

    /**
     * Guarda o actualiza la notificación en la cola de registro_correos para reintento por cron/worker.
     */
    public static function encolarReintentoTelegram(FichaPreliminar $ficha, string $chatId, string $mensaje, int $intentosPrevios, ?string $error): void
    {
        try {
            $registro = RegistroCorreo::where('ficha_id', $ficha->id)
                ->where('destinatario', 'telegram:' . $chatId)
                ->first();

            if (!$registro) {
                RegistroCorreo::create([
                    'ficha_id'      => $ficha->id,
                    'destinatario'  => 'telegram:' . $chatId,
                    'asunto'        => 'TELEGRAM SOLICITUD ' . $ficha->tipo_solicitud . ' ' . $ficha->seguimiento,
                    'vista'         => 'telegram.notificacion',
                    'datos_json'    => json_encode([
                        'chat_id'  => $chatId,
                        'mensaje'  => $mensaje,
                        'ficha_id' => $ficha->id
                    ]),
                    'estado'        => 'FALLIDO', // Para que el cron de cola de correos lo reintente
                    'intentos'      => $intentosPrevios,
                    'mensaje_error' => 'Reintento pendiente: ' . ($error ?? 'Error de conexión con Telegram API'),
                ]);
            } else {
                $registro->update([
                    'estado'        => 'FALLIDO',
                    'intentos'      => $intentosPrevios,
                    'mensaje_error' => 'Reintento pendiente: ' . ($error ?? 'Error de conexión con Telegram API'),
                ]);
            }
        } catch (\Throwable $t) {
            Log::error("Error registrando cola de reintento Telegram para ficha ID {$ficha->id}: " . $t->getMessage());
        }
    }

    /**
     * Envía un registro de Telegram desde la cola de reintentos (ejecutado por CorreoService::procesarCola).
     */
    public static function enviarDesdeRegistro(RegistroCorreo $registro): bool
    {
        try {
            $registro->intentos = (int)$registro->intentos + 1;
            $datos = json_decode($registro->datos_json, true) ?? [];
            $chatId = $datos['chat_id'] ?? env('TELEGRAM_CHANNEL_ID', '-1001666229135');
            $mensaje = $datos['mensaje'] ?? ($registro->asunto ?? 'Notificación Ficha');

            self::despacharMensaje([
                'chat_id'    => $chatId,
                'parse_mode' => 'HTML',
                'text'       => $mensaje,
            ]);

            $registro->estado = 'ENVIADO';
            $registro->mensaje_error = null;
            $registro->save();

            Log::info("Reintento de notificación Telegram exitoso para registro ID {$registro->id}.");
            return true;
        } catch (\Throwable $e) {
            $registro->estado = 'FALLIDO';
            $registro->mensaje_error = 'Error en reintento Telegram: ' . $e->getMessage();
            $registro->save();

            Log::warning("Reintento de notificación Telegram fallido para registro ID {$registro->id}: " . $e->getMessage());
            return false;
        }
    }
}
