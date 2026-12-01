<?php

namespace App\Http\Middleware;

use App\Support\RoleHome;
use Closure;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

abstract class RoleMiddleware
{
    public function __construct(
        protected Guard $auth
    ) {}

    /**
     * @return array<int|string>
     */
    abstract protected function allowedRoles(): array;

    protected function deniedMessage(): string
    {
        return 'Sin privilegios para Ingresar';
    }

    protected function unknownRoleMessage(): string
    {
        return 'Sin privilegios de administrador';
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->auth->check()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Su sesión ha expirado por inactividad.',
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect(route('login', [], false))
                ->with('warning', 'Su sesión ha finalizado automáticamente por inactividad (60 minutos). Por favor, ingrese sus credenciales nuevamente.');
        }

        // Control de inactividad de sesión para rutas protegidas por rol (60 minutos)
        $maxIdleMinutes = (int) config('session.lifetime', 60);
        $maxIdleSeconds = $maxIdleMinutes * 60;
        $lastActivity = $request->session()->get('last_user_activity_time');

        if ($lastActivity && (time() - $lastActivity) > $maxIdleSeconds) {
            $this->auth->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => "Su sesión ha finalizado automáticamente por inactividad ({$maxIdleMinutes} minutos).",
                    'redirect' => route('login', [], false),
                ], 401);
            }

            return redirect(route('login', [], false))
                ->with('warning', "Su sesión ha finalizado automáticamente por inactividad ({$maxIdleMinutes} minutos). Por favor, ingrese sus credenciales nuevamente.");
        }

        if (! $request->is('popup/activo') && ! $request->is('popup/activo/*')) {
            $request->session()->put('last_user_activity_time', time());
        }

        $user = $this->auth->user();
        $rol = (string) $user->rol;

        if (in_array($rol, RoleHome::normalizeRoles($this->allowedRoles()), true)) {
            if (RoleHome::requiresPasswordChange($user)) {
                return redirect(RoleHome::changePasswordPath());
            }

            return $next($request);
        }

        session()->flash('message-error', $this->deniedMessage());

        if (RoleHome::requiresPasswordChange($user)) {
            return redirect(RoleHome::changePasswordPath());
        }

        if (RoleHome::has($rol)) {
            return redirect(RoleHome::pathFor($rol));
        }

        session()->flash('message-error', $this->unknownRoleMessage());

        return redirect()->route('login');
    }
}
