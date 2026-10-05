<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\HistorialImportacion;
use App\Imports\ExpedienteImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class ProcesarImportacionJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $historialId;
    protected $filePath;
    protected $userName;

    public $timeout = 3600; // 1 hour max

    public function __construct($historialId, $filePath, $userName)
    {
        $this->historialId = $historialId;
        $this->filePath = $filePath;
        $this->userName = $userName;
    }

    public function handle()
    {
        $historial = HistorialImportacion::find($this->historialId);
        if (!$historial) return;

        $historial->estado = 'PROCESANDO';
        $historial->save();

        try {
            // Pasamos el usuario a la importación
            $import = new ExpedienteImport($this->userName, $historial);
            Excel::import($import, $this->filePath);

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

            // Actualizar historial
            $historial->insertados = $import->insertados;
            $historial->omitidos = $import->omitidos;
            $historial->fallas = $import->fallas;
            $historial->ruta_reporte = 'reportes/' . $fileName;
            $historial->estado = 'COMPLETADO';
            $historial->save();

        } catch (\Throwable $e) {
            Log::error("Error en importacion: " . $e->getMessage());
            $historial->estado = 'ERROR';
            $historial->mensaje_error = $e->getMessage() . " (Línea " . $e->getLine() . ")";
            $historial->save();
        }
    }
}
