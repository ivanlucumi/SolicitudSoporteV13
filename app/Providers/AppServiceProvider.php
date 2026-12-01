<?php

namespace App\Providers;

use Illuminate\Mail\Events\MessageSending;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use App\Listeners\AlignOutgoingFromAddress;
use App\Services\Mail\MultiAccountMailService;


use SolicitudSoporte\Models\Ubicacion;
use SolicitudSoporte\Models\SalaAudiencia;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        // Administrador de contraseñas compatible con Laravel 8.5 y Laravel 13
        $this->app->singleton('auth.password', function ($app) {
            return new \App\Support\CompatiblePasswordBrokerManager($app);
        });
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        /* $this->app->bind('path.public', function(){
            return base_path().'/../../public_html';
        });*/
        
        \Illuminate\Pagination\Paginator::useBootstrap();
        \Carbon\Carbon::setLocale('es');
        setlocale(LC_TIME, 'es_ES.UTF-8', 'es_ES', 'Spanish_Spain', 'Spanish');

        // Forzar esquema HTTPS en producción o cuando APP_URL comience por https://
        // (sin romper peticiones HTTP locales en .test / localhost)
        $isLocalPlainHttp = !app()->runningInConsole()
            && !app()->runningUnitTests()
            && !request()->isSecure()
            && (
                in_array(request()->getHost(), ['localhost', '127.0.0.1', '::1'], true)
                || str_ends_with((string) request()->getHost(), '.test')
                || str_ends_with((string) request()->getHost(), '.local')
            );

        if ($isLocalPlainHttp && env('SESSION_SECURE_COOKIE') === null) {
            config(['session.secure' => false]);
        }

        if (!$isLocalPlainHttp && (app()->environment('production', 'produccion') || str_starts_with((string) config('app.url'), 'https://'))) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Sincronizar cuentas de correo configuradas y alinear remitente saliente cuando el proveedor lo exija
        Event::listen(MessageSending::class, AlignOutgoingFromAddress::class);
        try {
            app(MultiAccountMailService::class)->syncConfiguredMailers();
        } catch (\Throwable) {
            // No bloquear el arranque si las migraciones aún no han sido ejecutadas
        }

        // Directiva Blade @recaptchaV3('accion', 'id_formulario') para invocar reCAPTCHA v3 en cualquier vista
        \Illuminate\Support\Facades\Blade::directive('recaptchaV3', function ($expression) {
            return "<?php echo \\App\\Services\\RecaptchaV3Service::render({$expression}); ?>";
        });

        // Validador global de captcha: delega a Google reCAPTCHA v3 (inactivo en local, activo en producción)
        \Illuminate\Support\Facades\Validator::extend('captcha', function ($attribute, $value, $parameters) {
            $action = $parameters[0] ?? null;
            $result = app(\App\Services\RecaptchaV3Service::class)->verify(
                is_string($value) ? $value : null,
                $action,
                request()?->ip()
            );
            return $result['success'];
        });
    }
}
