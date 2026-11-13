<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChecarSesion
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Su sesión ha expirado por inactividad.',
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect(route('login', [], false))
                ->with('warning', 'Su sesión ha finalizado automáticamente por inactividad (60 minutos). Por favor, ingrese sus credenciales nuevamente.');
        }

        // Control de inactividad de sesión en el servidor (60 minutos por defecto)
        $maxIdleMinutes = (int) config('session.lifetime', 60);
        $maxIdleSeconds = $maxIdleMinutes * 60;
        $lastActivity = $request->session()->get('last_user_activity_time');

        if ($lastActivity && (time() - $lastActivity) > $maxIdleSeconds) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Su sesión ha finalizado automáticamente por inactividad (60 minutos).',
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect(route('login', [], false))
                ->with('warning', 'Su sesión ha finalizado automáticamente tras 60 minutos de inactividad. Por favor, ingrese sus credenciales nuevamente.');
        }

        $request->session()->put('last_user_activity_time', time());

        return $next($request);
    }
}
