<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\HistorialImportacion;
use App\Imports\ExpedienteImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ProcesarImportacionCommand extends Command
{
    protected $signature = 'importar:expedientes {historial_id} {filePath} {userName}';
    protected $description = 'Procesa la importación de expedientes en segundo plano';

    public function handle()
    {
        $historialId = $this->argument('historial_id');
        $filePath = $this->argument('filePath');
        $userName = $this->argument('userName');

        $historial = HistorialImportacion::find($historialId);
        if (!$historial) return;

        $historial->estado = 'PROCESANDO';
        $historial->save();

        try {
            $import = new ExpedienteImport($userName, $historial);
            Excel::import($import, $filePath);

            // Generar reporte
            $reporte = "REPORTE DE IMPORTACIÓN DE EXPEDIENTES\n";
            $reporte .= "Archivo: {$historial->nombre_archivo}\n";
            $reporte .= "Fecha: " . now()->format('Y-m-d H:i:s') . "\n";
            $reporte .= str_repeat("=", 50) . "\n\n";
            $reporte .= "TOTAL INSERTADOS: {$import->insertados}\n";
            $reporte .= "TOTAL OMITIDOS (Duplicados): {$import->omitidos}\n";
            $reporte .= "TOTAL FALLAS (Errores de validación): {$import->fallas}\n\n";
            
            $reporte .= "--- DETALLE DE ÉXITOS ---\n";
            if (!empty($import->detalles_exito)) {
                $reporte .= implode("\n", $import->detalles_exito) . "\n";
            } else {
                $reporte .= "Ninguno.\n";
            }
            
            $reporte .= "\n--- DETALLE DE OMITIDOS / ERRORES ---\n";
            if (!empty($import->detalles_errores)) {
                $reporte .= implode("\n", $import->detalles_errores) . "\n";
            } else {
                $reporte .= "Ninguno.\n";
            }

            $fileName = 'reporte_importacion_' . $historial->id . '_' . time() . '.txt';
            $filePathReport = public_path('reportes/' . $fileName);
            if(!file_exists(public_path('reportes'))) {
                mkdir(public_path('reportes'), 0777, true);
            }
            file_put_contents($filePathReport, $reporte);

            $historial->insertados = $import->insertados;
            $historial->omitidos = $import->omitidos;
            $historial->fallas = $import->fallas;
            $historial->ruta_reporte = 'reportes/' . $fileName;
            $historial->estado = 'COMPLETADO';
            $historial->save();

            // Borrar el archivo temporal de excel si se desea
            if (file_exists($filePath)) {
                @unlink($filePath);
            }

        } catch (\Throwable $e) {
            Log::error("Error en importacion (Command): " . $e->getMessage());
            $historial->estado = 'ERROR';
            $historial->mensaje_error = $e->getMessage() . " (Línea " . $e->getLine() . ")";
            $historial->save();
        }
    }
}
