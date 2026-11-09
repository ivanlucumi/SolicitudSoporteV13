<?php

namespace App\Http\Middleware;

use App\Support\RoleHome;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EstadoExpedienteMiddleware extends RoleMiddleware
{
    /**
     * Solo el rol 19 puede acceder al módulo de Estado de Expedientes.
     *
     * @return array<int|string>
     */
    protected function allowedRoles(): array
    {
        return ['19'];
    }

    protected function deniedMessage(): string
    {
        return 'Acceso denegado: Módulo exclusivo para usuarios con Rol 19 (Archivo de Expedientes).';
    }

    /**
     * Maneja la solicitud entrante.
     * - Rol 19: Accede a las rutas (en acciones POST/PUT/DELETE no se interrumpe por cambio de contraseña para que la unificación nunca falle).
     * - Otro rol con ruta asignada: Se redirige a la ruta de su rol.
     * - Rol desconocido o no mapeado: Se le cierra sesión y redirige al login.
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->auth->check()) {
            return redirect()->route('login');
        }

        $user = $this->auth->user();
        $rol = (string) ($user->rol ?? '');

        // 1. Acceso permitido ÚNICAMENTE al Rol 19
        if (in_array($rol, RoleHome::normalizeRoles($this->allowedRoles()), true)) {
            // Evitar interrupciones de cambio de contraseña en peticiones de acción (POST, PUT, DELETE como unificar)
            if ($request->isMethod('GET') && RoleHome::requiresPasswordChange($user)) {
                return redirect(RoleHome::changePasswordPath());
            }

            return $next($request);
        }

        // 2. Si otro rol intenta acceder a las rutas
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => false,
                'message' => $this->deniedMessage()
            ], 403);
        }

        session()->flash('message-error', $this->deniedMessage());
        session()->flash('error', $this->deniedMessage());

        // Si el rol tiene ruta asignada en RoleHome, lo redirige a la ruta de su rol
        if (RoleHome::has($rol)) {
            return redirect(RoleHome::pathFor($rol));
        }

        // Si el rol es desconocido o no tiene ruta definida, le cierra la sesión y lo redirige a login
        $this->auth->logout();
        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login');
    }
}
