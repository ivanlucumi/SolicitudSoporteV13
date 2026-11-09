<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Verificación automática de inasistencias al finalizar el día (23:59)
\Illuminate\Support\Facades\Schedule::command('britilana:verificar-inasistencias')
    ->dailyAt('23:59')
    ->name('britilana_verificar_inasistencias')
    ->withoutOverlapping();

// Procesamiento de cola de correos cada minuto (para hosting compartido y Amazon SES)
\Illuminate\Support\Facades\Schedule::command('correos:procesar-cola')
    ->everyMinute()
    ->name('procesar_cola_correos')
    ->withoutOverlapping(5)
    ->runInBackground();

