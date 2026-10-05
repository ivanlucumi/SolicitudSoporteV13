<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Throwable;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            // Registramos de forma explícita el error con toda la información de contexto útil
            Log::error('Excepción Crítica en la Aplicación: ' . $e->getMessage(), [
                'url' => request()->fullUrl(),
                'ip' => request()->ip(),
                'archivo' => $e->getFile(),
                'linea' => $e->getLine(),
                'traza' => $e->getTraceAsString(),
            ]);
        });
    }

    /**
     * Render an exception into an HTTP response.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Throwable  $e
     * @return \Symfony\Component\HttpFoundation\Response
     *
     * @throws \Throwable
     */
    public function render($request, Throwable $e)
    {
        if ($e instanceof \Illuminate\Http\Exceptions\PostTooLargeException) {
            return redirect()->route('expediente.registrar.expediente')->with('error', 'El archivo que intenta subir es demasiado grande y excede el límite de configuración del servidor en producción (post_max_size).');
        }

        if ($e instanceof \Illuminate\Session\TokenMismatchException || ($e instanceof \Symfony\Component\HttpKernel\Exception\HttpException && $e->getStatusCode() === 419)) {
            
            // PREVENIR LOGOUT SI ES LA RUTA DE IMPORTACIÓN
            if ($request->is('*importar*')) {
                return redirect()->route('expediente.registrar.expediente')->with('error', 'El servidor rechazó el archivo (probablemente por su tamaño) o la petición caducó. Por favor intente dividir el archivo.');
            }

            // Ya NO cerramos la sesión globalmente (Auth::logout()) ni invalidamos la sesión.
            // Hacerlo causaba que si una petición AJAX fallaba por CSRF durante la importación, 
            // el usuario perdiera su sesión en toda la plataforma.
            
            return redirect()->back()->with('error', 'Su petición expiró por inactividad de la página. Por favor, intente la acción nuevamente.');
        }

        return parent::render($request, $e);
    }
}
