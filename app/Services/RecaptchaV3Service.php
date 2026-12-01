<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RecaptchaV3Service
{
    /**
     * Determina si Google reCAPTCHA v3 debe estar activo.
     * Se inactiva automáticamente en entornos locales (.test, .local, localhost, 127.0.0.1)
     * o cuando RECAPTCHA_V3_ENABLED=false, y se activa únicamente en producción.
     */
    public static function isEnabled(): bool
    {
        if (!config('services.recaptcha_v3.enabled', true)) {
            return false;
        }

        if (config('services.recaptcha_v3.force_local', false)) {
            return true;
        }

        if (app()->environment('local', 'development', 'dev')) {
            return false;
        }

        if (!app()->runningInConsole() && !app()->runningUnitTests()) {
            $host = strtolower((string) request()->getHost());
            if (
                in_array($host, ['localhost', '127.0.0.1', '::1'], true)
                || str_ends_with($host, '.test')
                || str_ends_with($host, '.local')
                || str_ends_with($host, '.localhost')
            ) {
                return false;
            }
        }

        return true;
    }

    /**
     * Renderiza el parcial de Google reCAPTCHA v3 para ser llamado desde cualquier vista.
     */
    public static function render(string $action = 'submit', ?string $formId = null): string
    {
        return view('partials.recaptcha_v3', [
            'action' => $action,
            'formId' => $formId,
        ])->render();
    }

    /**
     * Verifica el token de Google reCAPTCHA v3 contra la API oficial de Google.
     *
     * @return array{success: bool, score: float|null, action: string|null, error: string|null}
     */
    public function verify(?string $token, ?string $expectedAction = null, ?string $ip = null): array
    {
        if (!self::isEnabled()) {
            return [
                'success' => true,
                'score'   => 1.0,
                'action'  => $expectedAction,
                'error'   => null,
            ];
        }

        $secretKey = trim((string) config('services.recaptcha_v3.secret_key', ''));
        if ($secretKey === '') {
            Log::warning('Google reCAPTCHA v3 habilitado pero RECAPTCHA_V3_SECRET_KEY está vacío en .env.');
            return [
                'success' => false,
                'score'   => null,
                'action'  => null,
                'error'   => 'Falta configurar RECAPTCHA_V3_SECRET_KEY en el archivo .env.',
            ];
        }

        $token = trim((string) $token);
        if ($token === '') {
            return [
                'success' => false,
                'score'   => null,
                'action'  => null,
                'error'   => 'Token de verificación reCAPTCHA v3 vacío.',
            ];
        }

        try {
            $payload = [
                'secret'   => $secretKey,
                'response' => $token,
            ];

            if (!empty($ip)) {
                $payload['remoteip'] = $ip;
            }

            $response = Http::asForm()
                ->timeout(8)
                ->post('https://www.google.com/recaptcha/api/siteverify', $payload);

            if (!$response->successful()) {
                Log::error('Error HTTP al validar reCAPTCHA v3.', ['status' => $response->status()]);
                return [
                    'success' => false,
                    'score'   => null,
                    'action'  => null,
                    'error'   => 'No fue posible comunicarse con el servicio de Google reCAPTCHA.',
                ];
            }

            $data = $response->json() ?? [];
            $success = (bool) ($data['success'] ?? false);
            $score = isset($data['score']) ? (float) $data['score'] : null;
            $action = $data['action'] ?? null;
            $minScore = (float) config('services.recaptcha_v3.min_score', 0.5);

            if (!$success) {
                Log::warning('Validación reCAPTCHA v3 rechazada por Google.', [
                    'error_codes' => $data['error-codes'] ?? [],
                    'ip'          => $ip,
                ]);
                return [
                    'success' => false,
                    'score'   => $score,
                    'action'  => $action,
                    'error'   => 'El token de seguridad reCAPTCHA v3 es inválido o ha expirado.',
                ];
            }

            if ($score !== null && $score < $minScore) {
                Log::warning('Puntuación reCAPTCHA v3 inferior al umbral permitido.', [
                    'score'     => $score,
                    'min_score' => $minScore,
                    'action'    => $action,
                    'ip'        => $ip,
                ]);
                return [
                    'success' => false,
                    'score'   => $score,
                    'action'  => $action,
                    'error'   => 'La verificación de seguridad detectó actividad inusual. Por favor intente nuevamente.',
                ];
            }

            if ($expectedAction !== null && $expectedAction !== '' && $action !== null && $action !== $expectedAction) {
                Log::warning('Acción de reCAPTCHA v3 no coincide.', [
                    'expected' => $expectedAction,
                    'actual'   => $action,
                    'ip'       => $ip,
                ]);
                return [
                    'success' => false,
                    'score'   => $score,
                    'action'  => $action,
                    'error'   => 'La acción de seguridad reCAPTCHA no corresponde al formulario enviado.',
                ];
            }

            return [
                'success' => true,
                'score'   => $score,
                'action'  => $action,
                'error'   => null,
            ];
        } catch (\Throwable $e) {
            Log::error('Excepción validando Google reCAPTCHA v3: ' . $e->getMessage());
            return [
                'success' => false,
                'score'   => null,
                'action'  => null,
                'error'   => 'Error al validar Google reCAPTCHA v3.',
            ];
        }
    }
}
