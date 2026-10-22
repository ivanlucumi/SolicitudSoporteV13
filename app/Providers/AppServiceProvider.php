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
    }
}
