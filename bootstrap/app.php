<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Confianza total en proxies inversos (Nginx/Apache/Cloudflare/AWS) para detección correcta de HTTPS, IP y puertos
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
            'administrador' => \App\Http\Middleware\AdministradorMiddleware::class,
            'usuario' => \App\Http\Middleware\usuarioMiddleware::class,
            'usuarios' => \App\Http\Middleware\usuarioMiddleware::class,
            'tecnico' => \App\Http\Middleware\TecnicoMiddleware::class,
            'checarsesion' => \App\Http\Middleware\ChecarSesion::class,
            'reservas'       => \App\Http\Middleware\ReservaMiddleware::class,
            'cambiopass'       => \App\Http\Middleware\VerificarCambioPass::class,
            'monitoreo'     =>  \App\Http\Middleware\MonitoreoMidelleware::class,
            'inpec'     =>  \App\Http\Middleware\InpecMiddleware::class,
            'parqueadero'     =>  \App\Http\Middleware\ParqueaderoMiddleware::class,
            'ingresoporteria'     =>  \App\Http\Middleware\IngresoPorteriaMiddleware::class,
            'salidaporteria'     =>  \App\Http\Middleware\SalidaPorteriaMiddleware::class,
            'CoordinadorIngreso'     =>  \App\Http\Middleware\CoordinadoIngresoMiddleware::class,
            'Digitalizacion'     =>  \App\Http\Middleware\DigitalizacionMiddleware::class,
            'Servisoft'     =>  \App\Http\Middleware\ServisoftMiddleware::class,
            'Mantenimiento'     =>  \App\Http\Middleware\ReporteIncidenteMiddleware::class,
            'Operario'     =>  \App\Http\Middleware\ReporteIncidenteOperarioMiddleware::class,
            'Reparto'   =>  \App\Http\Middleware\RepartoMiddleware::class,
            'Mesa.Ayuda'   =>  \App\Http\Middleware\TecnicoSoporteMiddleware::class,
            'adminSalas'   =>  \App\Http\Middleware\AdministracionSalaMiddleware::class,
            'fichas'   =>  \App\Http\Middleware\FichaMiddleware::class,
            'vigilancia'   =>  \App\Http\Middleware\VigilanciaJudicialMiddleware::class,
            'almacen'   =>  \App\Http\Middleware\AlmacenMiddleware::class,
            'conductor'   =>  \App\Http\Middleware\ConductorMiddleware::class,
            'encuesta'    =>  \App\Http\Middleware\EncuestaMiddleware::class,
            'oficina_judicial' => \App\Http\Middleware\OficinaJudicialMiddleware::class,
            'oficinaJudicial'  => \App\Http\Middleware\OficinaJudicialMiddleware::class,
            'estado.expediente' => \App\Http\Middleware\EstadoExpedienteMiddleware::class,
            'estadoExpediente'  => \App\Http\Middleware\EstadoExpedienteMiddleware::class,
            'expedientes'       => \App\Http\Middleware\EstadoExpedienteMiddleware::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\ChecarSesion::class,
        ]);

        $middleware->redirectGuestsTo(function (Request $request) {
            if ($request->expectsJson()) {
                return null;
            }

            $maxIdleMinutes = (int) config('session.lifetime', 60);
            session()->flash('warning', "Su sesión ha finalizado automáticamente por inactividad ({$maxIdleMinutes} minutos). Por favor, ingrese sus credenciales nuevamente.");

            return route('login', [], false);
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // Manejo controlado de expiración de sesión CSRF (TokenMismatchException) con diagnóstico
        $exceptions->render(function (\Illuminate\Session\TokenMismatchException $e, Request $request) {
            \App\Support\AuthDiagnosticLogger::logCsrfMismatch($request);

            if ($request->is('login')) {
                return redirect()->route('login')
                    ->withInput($request->except(['password', '_token', 'captcha']))
                    ->with('error', 'Su sesión de seguridad expiró por inactividad. Por favor, intente ingresar nuevamente.');
            }

            if ($request->is('firma/documento/soporte/*')) {
                $soporteId = (int) $request->segment(4);
                $savedUrl = $soporteId > 0 ? session("firma_pendiente_url_{$soporteId}") : null;

                return redirect($savedUrl ?: '/')
                    ->with('warning', 'La sesión de firma expiró por inactividad. Por favor verifique sus datos y envíe la firma nuevamente.');
            }

            if ($request->is('administrador/contrasenas-dispositivos/*/revelar') && ! $request->expectsJson()) {
                return redirect(route('contrasenas_dispositivos.index', [], false))
                    ->with('warning', 'Su sesión de seguridad expiró por inactividad. Por favor intente revelar la contraseña nuevamente.');
            }

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Su sesión de seguridad ha expirado por inactividad.',
                    'redirect' => route('login', [], false),
                ], 419);
            }

            // Para cualquier otra ruta protegida que experimente expiración de sesión/CSRF tras inactividad
            $maxIdleMinutes = (int) config('session.lifetime', 60);
            return redirect(route('login', [], false))
                ->with('warning', "Su sesión ha expirado por inactividad ({$maxIdleMinutes} minutos). Por favor, ingrese sus credenciales nuevamente.");
        });

        // Manejo controlado de expiración de sesión CSRF (HTTP 419) con diagnóstico
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\HttpException $e, Request $request) {
            if ($e->getStatusCode() === 419 || $e->getPrevious() instanceof \Illuminate\Session\TokenMismatchException) {
                \App\Support\AuthDiagnosticLogger::logCsrfMismatch($request);

                if ($request->is('login')) {
                    return redirect()->route('login')
                        ->withInput($request->except(['password', '_token', 'captcha']))
                        ->with('error', 'Su sesión de seguridad expiró por inactividad. Por favor, intente ingresar nuevamente.');
                }

                if ($request->is('firma/documento/soporte/*')) {
                    $soporteId = (int) $request->segment(4);
                    $savedUrl = $soporteId > 0 ? session("firma_pendiente_url_{$soporteId}") : null;

                    return redirect($savedUrl ?: '/')
                        ->with('warning', 'La sesión de firma expiró por inactividad. Por favor verifique sus datos y envíe la firma nuevamente.');
                }

                if ($request->is('administrador/contrasenas-dispositivos/*/revelar') && ! $request->expectsJson()) {
                    return redirect(route('contrasenas_dispositivos.index', [], false))
                        ->with('warning', 'Su sesión de seguridad expiró por inactividad. Por favor intente revelar la contraseña nuevamente.');
                }

                if ($request->expectsJson()) {
                    return response()->json([
                        'message' => 'Su sesión de seguridad ha expirado por inactividad.',
                        'redirect' => route('login', [], false),
                    ], 419);
                }

                // Para cualquier otra ruta protegida que experimente expiración de sesión/CSRF tras inactividad
                $maxIdleMinutes = (int) config('session.lifetime', 60);
                return redirect(route('login', [], false))
                    ->with('warning', "Su sesión ha expirado por inactividad ({$maxIdleMinutes} minutos). Por favor, ingrese sus credenciales nuevamente.");
            }

            return null;
        });

        // Manejo controlado de MethodNotAllowedHttpException (HTTP 405) para prevenir pantallas de error en firmas externas
        $exceptions->render(function (\Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException $e, Request $request) {
            if ($request->is('firma/documento/soporte/*')) {
                $soporteId = (int) $request->segment(4);
                if ($soporteId > 0) {
                    $soporte = \App\Models\SoporteUsuario::find($soporteId);
                    if ($soporte) {
                        if ($soporte->estado_soporte === 'CERRADO' || ! empty($soporte->firma)) {
                            return redirect('/')->with('success', 'Este caso ya esta Cerrado, no se puede firmar!');
                        }

                        $urlCompleta = route('pendiente.firma.servicio.publico', [
                            'id' => $soporte->id,
                            'numcaso' => $soporte->num_caso,
                            'tecnico' => $soporte->tecnico_id,
                            'fecha' => $soporte->fecha_atencion,
                        ], false);

                        return redirect($urlCompleta)->with('warning', 'Redireccionado al formulario de firma del caso.');
                    }
                }

                return redirect('/')->with('warning', 'El enlace de soporte solicitado no es válido o ha expirado.');
            }

            return null;
        });
    })->create();
