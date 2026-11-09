<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;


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
        if (app()->environment('production') || str_starts_with((string) config('app.url'), 'https://')) {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        }

        // Validador global de captcha insensible a mayúsculas/minúsculas para el usuario
        \Illuminate\Support\Facades\Validator::extend('captcha', function ($attribute, $value, $parameters) {
            if (config('captcha.disable')) {
                return true;
            }
            if ($value === null || $value === '') {
                return false;
            }
            return captcha_check(trim((string) $value));
        });
    }
}
