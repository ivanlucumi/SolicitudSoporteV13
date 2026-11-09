<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\CorreoService;

class ProcesarColaCorreos extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'correos:procesar-cola {--limit=30 : Cantidad máxima de correos a procesar}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Procesa y envía los correos en estado PENDIENTE y reintenta FALLIDOS en hosting compartido';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $limite = (int)$this->option('limit') ?: 30;
        $this->info('[' . now()->toDateTimeString() . '] Iniciando procesamiento de cola de correos (Límite: ' . $limite . ')...');

        $resultado = CorreoService::procesarCola($limite);

        $this->info('[' . now()->toDateTimeString() . '] Proceso finalizado. Total procesados: ' . $resultado['procesados'] . ' (Enviados: ' . $resultado['enviados'] . ', Fallidos: ' . $resultado['fallidos'] . ').');

        return 0;
    }
}
