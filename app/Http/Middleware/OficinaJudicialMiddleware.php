<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OficinaJudicialMiddleware extends RoleMiddleware
{
    /**
     * Roles autorizados para el módulo de Oficina Judicial / Archivo / Britilana:
     * - 1: Administrador del sistema
     * - 15: Oficina de Reparto / Oficina Judicial
     * - 16: Oficina de Reparto
     * - 19: Registro y Archivo de Expedientes
     * - 29: Oficina Judicial
     *
     * @return array<int|string>
     */
    protected function allowedRoles(): array
    {
        return ['29'];
    }

    protected function deniedMessage(): string
    {
        return 'Acceso denegado. Este módulo es exclusivo para la Oficina Judicial / Archivo Central.';
    }

    /**
     * Maneja la solicitud entrante.
     * Permite el acceso si el rol está en allowedRoles() o si el usuario tiene tipo_rol == 'OFICINA'.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $this->auth->check()) {
            return redirect()->route('login');
        }

        $user = $this->auth->user();

        // Si tiene asignado tipo_rol == 'OFICINA', se le concede acceso
        if ($user && $user->tipo_rol === 'OFICINA') {
            return $next($request);
        }

        return parent::handle($request, $next);
    }
}
