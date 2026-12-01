<?php

namespace App\Imports;

use App\Models\EstadoExpediente;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Auth;

class ExpedienteImport implements ToCollection, WithHeadingRow, WithChunkReading
{
    public $insertados = 0;
    public $omitidos = 0;
    public $fallas = 0;
    public $detalles_errores = [];
    public $detalles_exito = [];

    public $userName;
    public $historial;

    public function __construct($userName = 'Importación Excel', $historial = null)
    {
        $this->userName = $userName;
        $this->historial = $historial;
    }

    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
        $creado_por = $this->userName;

        if ($rows->isEmpty()) {
            throw new \Exception("El archivo Excel está vacío.");
        }

        $firstRow = $rows->first();
        $hasRadicado = false;
        if ($firstRow) {
            foreach ($firstRow->keys() as $key) {
                if (trim(strtolower($key)) === 'radicado') {
                    $hasRadicado = true;
                    break;
                }
            }
        }
        if (!$hasRadicado) {
            throw new \Exception("El archivo Excel no tiene el formato correcto. Falta la columna 'radicado' en la cabecera. Por favor descargue y utilice la plantilla oficial de expedientes.");
        }

        if ($this->historial) {
            $this->historial->total_filas = count($rows);
            $this->historial->save();
        }

        $fila = 1;
        foreach ($rows as $row) {
            $fila++;
            
            // Ignorar filas vacías
            if (!isset($row['radicado']) || trim($row['radicado']) === '') {
                continue;
            }

            $radicado = trim((string)$row['radicado']);

            // Se remueve la validación ctype_digit para permitir texto y caracteres especiales en el radicado
            $sede = $row['sede'] ?? '';

            $creado_por = !empty($row['creado_por']) ? substr($row['creado_por'], 0, 100) : $this->userName;
            $creado_por_id = Auth::id() ?? ($this->historial?->user_id ?? null);

            try {
                // Crear el expediente truncando las cadenas para evitar overflow en la BD
                EstadoExpediente::create([
                    'radicado'           => substr($radicado, 0, 100),
                    'ni'                 => substr($row['ni'] ?? '', 0, 30),
                    'cedula_procesado'   => substr($row['cedula_procesado'] ?? '', 0, 20),
                    'nombre_procesado'   => substr($row['nombre_procesado'] ?? '', 0, 255),
                    'delito'             => substr($row['delito'] ?? '', 0, 200),
                    'sede'               => substr($sede, 0, 50),
                    'no_caja'            => substr($row['no_caja'] ?? '', 0, 50),
                    'almacenado_en'      => substr($row['almacenado_en'] ?? '', 0, 50),
                    'cuadernos'          => is_numeric($row['cuadernos'] ?? 0) ? (int)$row['cuadernos'] : 0,
                    'folios'             => substr($row['folios'] ?? '', 0, 50),
                    'tipo_expediente'    => substr($row['tipo_expediente'] ?? '', 0, 100),
                    'fecha_digitalizado' => isset($row['fecha_digitalizado']) ? $this->transformDate($row['fecha_digitalizado']) : null,
                    'asunto_archivo'     => substr($row['asunto_archivo'] ?? '', 0, 100),
                    'fecha_archivo'      => isset($row['fecha_archivo']) ? $this->transformDate($row['fecha_archivo']) : null,
                    'observaciones'      => $row['observaciones'] ?? '',
                    'creado_por'         => $creado_por,
                    'creado_por_id'      => $creado_por_id,
                    'estado'             => 'DISPONIBLE'
                ]);

                $this->insertados++;
                $this->detalles_exito[] = "Fila {$fila}: Radicado '{$radicado}' insertado correctamente.";
            } catch (\Throwable $eRow) {
                $this->fallas++;
                $errClean = $eRow->getMessage();
                if (str_contains($errClean, 'SQLSTATE')) {
                    $errClean = preg_replace('/\(Connection:.*?\)/s', '', $errClean);
                }
                $this->detalles_errores[] = "Fila {$fila} (Radicado '{$radicado}'): " . trim($errClean);
            }

            // Actualizar el progreso cada 100 filas
            if ($this->historial && $fila % 100 == 0) {
                $this->historial->insertados = $this->insertados;
                $this->historial->omitidos = $this->omitidos;
                $this->historial->fallas = $this->fallas;
                $this->historial->save();
            }
        }
    }

    /**
     * Helper para transformar fecha de excel a string Y-m-d, si viene en formato serial numérico.
     */
    private function transformDate($value, $format = 'Y-m-d')
    {
        if (empty($value)) return null;

        try {
            if (is_numeric($value)) {
                return \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value))->format($format);
            } else {
                return \Carbon\Carbon::parse($value)->format($format);
            }
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function chunkSize(): int
    {
        return 500;
    }
}
