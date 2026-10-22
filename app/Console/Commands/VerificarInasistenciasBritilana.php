<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\IngresoOficinaJudicialSolicitud as IngresoBritilanaSolicitud;
use Carbon\Carbon;

class VerificarInasistenciasBritilana extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'britilana:verificar-inasistencias';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verifica solicitudes de ingreso a Britilana donde el usuario no asistió a la fecha programada y las marca como NO ASISTIÓ';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Iniciando verificación de inasistencias en Britilana...');

        $actualizadas = IngresoBritilanaSolicitud::verificarInasistenciasAutomaticas();

        $this->info("Verificación completada. Solicitudes marcadas como NO ASISTIÓ: {$actualizadas}");

        return Command::SUCCESS;
    }
}
