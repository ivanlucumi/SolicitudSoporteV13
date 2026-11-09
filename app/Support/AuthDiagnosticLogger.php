<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class AuthDiagnosticLogger
{
    /**
     * Obtiene o genera un Correlation ID único para la solicitud.
     */
    public static function getCorrelationId(Request $request): string
    {
        if ($request->attributes->has('auth_correlation_id')) {
            return (string) $request->attributes->get('auth_correlation_id');
        }

        $id = $request->header('X-Correlation-Id')
            ?? $request->header('X-Request-Id')
            ?? ('auth_' . Str::random(16));

        $request->attributes->set('auth_correlation_id', $id);

        return $id;
    }

    /**
     * Extrae información contextual segura del cliente (dispositivo, navegador, cookie, hash de sesión).
     * No almacena contraseñas, tokens completos ni cookies crudas.
     */
    public static function getClientContext(Request $request): array
    {
        $userAgent = (string) $request->header('User-Agent', 'Unknown');
        $os = 'Unknown OS';
        $browser = 'Unknown Browser';

        // Detección segura de Sistema Operativo
        if (stripos($userAgent, 'iPhone') !== false || stripos($userAgent, 'iPad') !== false || stripos($userAgent, 'iPod') !== false) {
            $os = 'iOS';
        } elseif (stripos($userAgent, 'Android') !== false) {
            $os = 'Android';
        } elseif (stripos($userAgent, 'Windows') !== false) {
            $os = 'Windows';
        } elseif (stripos($userAgent, 'Macintosh') !== false) {
            $os = 'macOS';
        } elseif (stripos($userAgent, 'Linux') !== false) {
            $os = 'Linux';
        }

        // Detección de Navegador
        if (stripos($userAgent, 'Edg/') !== false || stripos($userAgent, 'Edge/') !== false) {
            $browser = 'Microsoft Edge';
        } elseif (stripos($userAgent, 'Chrome') !== false || stripos($userAgent, 'CriOS') !== false) {
            $browser = 'Google Chrome';
        } elseif (stripos($userAgent, 'Safari') !== false && stripos($userAgent, 'Chrome') === false) {
            $browser = 'Apple Safari';
        } elseif (stripos($userAgent, 'Firefox') !== false || stripos($userAgent, 'FxiOS') !== false) {
            $browser = 'Mozilla Firefox';
        }

        $cookieName = (string) config('session.cookie');
        $hasSessionCookie = $request->cookies->has($cookieName);

        $sessionId = $request->hasSession() ? (string) $request->session()->getId() : '';
        $sessionHash = $sessionId !== '' ? substr(hash('sha256', $sessionId), 0, 16) : 'no_session';

        return [
            'correlation_id'     => self::getCorrelationId($request),
            'os'                 => $os,
            'browser'            => $browser,
            'is_mobile'          => in_array($os, ['iOS', 'Android']),
            'ip'                 => $request->ip(),
            'is_secure_https'    => $request->isSecure(),
            'scheme'             => $request->getScheme(),
            'has_session_cookie' => $hasSessionCookie,
            'session_hash'       => $sessionHash,
            'route'              => $request->path(),
        ];
    }

    /**
     * Registra el acceso al formulario de inicio de sesión.
     */
    public static function logPageView(Request $request, string $page = 'login'): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_PAGE_VIEW';
        $context['page'] = $page;
        $context['auth_before'] = auth()->check();

        Log::info('[AUTH DIAGNOSTIC] Vista de página de autenticación', $context);
    }

    /**
     * Registra una autenticación satisfactoria.
     */
    public static function logAttemptSuccess(Request $request, $user, string $redirectTarget): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_SUCCESS';
        $context['user_id'] = $user->id ?? null;
        $context['role'] = $user->rol ?? null;
        $context['redirect_target'] = $redirectTarget;
        $context['auth_before'] = false;
        $context['auth_after'] = true;

        Log::info('[AUTH DIAGNOSTIC] Autenticación exitosa', $context);
    }

    /**
     * Registra un intento fallido de autenticación (credenciales no válidas).
     */
    public static function logAttemptFailure(Request $request, ?string $email, string $reason = 'invalid_credentials'): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_FAILURE';
        $context['attempted_email'] = $email ? substr($email, 0, 3) . '***@' . (explode('@', $email)[1] ?? 'unknown') : null;
        $context['reason'] = $reason;
        $context['auth_before'] = auth()->check();
        $context['auth_after'] = false;

        Log::warning('[AUTH DIAGNOSTIC] Intento de autenticación fallido', $context);
    }

    /**
     * Registra un fallo en la validación de los datos (captcha, campos obligatorios).
     */
    public static function logValidationFailure(Request $request, array $failedFields): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_VALIDATION_ERROR';
        $context['failed_fields'] = $failedFields;
        $context['auth_before'] = auth()->check();

        Log::warning('[AUTH DIAGNOSTIC] Error de validación en inicio de sesión', $context);
    }

    /**
     * Registra un error 419 (Token CSRF mismatch / expirado).
     */
    public static function logCsrfMismatch(Request $request): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_CSRF_MISMATCH';
        $context['http_status'] = 419;
        $context['auth_before'] = auth()->check();

        Log::warning('[AUTH DIAGNOSTIC] Falla de verificación de token CSRF (419)', $context);
    }

    /**
     * Registra el cierre de sesión de un usuario.
     */
    public static function logLogout(Request $request, $userId = null): void
    {
        $context = self::getClientContext($request);
        $context['event'] = 'AUTH_LOGOUT';
        $context['user_id'] = $userId;
        $context['auth_after'] = false;

        Log::info('[AUTH DIAGNOSTIC] Cierre de sesión ejecutado', $context);
    }
}

