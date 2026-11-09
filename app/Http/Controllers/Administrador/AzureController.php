<?php

namespace App\Http\Controllers\Administrador;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Response;
use App\Http\Controllers\Controller;
use MicrosoftAzure\Storage\Blob\BlobRestProxy;
use MicrosoftAzure\Storage\Common\Exceptions\ServiceException;
use Carbon\Carbon;

use App\Models\BiometriaIngreso;

class AzureController extends Controller
{
    protected $blobClient;
    protected $containerName;
    protected $accountName;
    protected $accountKey;
    protected string $backupPath;
    protected $maxRetries = 3;
    protected $retryDelay = 100; // milisegundos

    public function __construct()
    {
       $connectionString = env('AZURE_STORAGE_CONNECTION_STRING');
        $this->containerName = env('AZURE_STORAGE_CONTAINER') ?? throw new \RuntimeException('Azure storage container name not configured');
        $this->accountName   = env('AZURE_STORAGE_ACCOUNT');
        $this->accountKey    = env('AZURE_STORAGE_KEY');
        
        // Si no están definidos explícitamente, extraerlos del string de conexión
        if (!$this->accountName || !$this->accountKey) {
            if (preg_match('/AccountName=([^;]+)/', $connectionString, $matches)) {
                $this->accountName = $matches[1];
            }
            if (preg_match('/AccountKey=([^;]+)/', $connectionString, $matches)) {
                $this->accountKey = $matches[1];
            }
        }
        $this->backupPath = config('backup.path', storage_path('../../backups'));
        
        $this->blobClient = BlobRestProxy::createBlobService($connectionString);
    }

    /**
     * Sube un archivo de backup a Azure Blob Storage
     * 
     * @param string|null $filename Nombre específico del archivo (opcional)
     * @return JsonResponse
     */
    public function subirBackup(string $filename = null): JsonResponse
    {
        try {
            $filename = $filename ?? $this->getLatestBackupFile();
            $localFilePath = $this->backupPath . '/' . $filename;
            
            $this->validateBackupFile($localFilePath);
            $fileSize = file_exists($localFilePath) ? filesize($localFilePath) : 0;
            
            // Generar nombre único para el blob
            $blobPath = $this->generateUniqueBlobPath($filename);
            
            $this->uploadToAzure($localFilePath, $blobPath);
            $this->cleanUpLocalFile($localFilePath);

            return response()->json([
                'ok' => true,
                'mensaje' => 'Backup subido exitosamente',
                'data' => [
                    'path' => $blobPath,
                    'filename' => basename($blobPath),
                    'size' => $fileSize,
                    'deleted_local' => !file_exists($localFilePath)
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error("Error en subirBackup: " . $e->getMessage());
            
            // Garantizar la eliminación del archivo si hubo un fallo subiéndolo a Azure
            if (isset($localFilePath) && file_exists($localFilePath)) {
                @unlink($localFilePath);
                Log::info("Archivo local eliminado tras error en subida: {$localFilePath}");
            }

            return response()->json([
                'ok' => false,
                'mensaje' => $e->getMessage()
            ], $e->getCode() > 0 ? $e->getCode() : 500);
        }
    }

    /**
     * Genera un backup completo de la base de datos sin bloquear la aplicación y lo sube a Azure.
     * 
     * @param Request|null $request
     * @return JsonResponse
     */
    public function generarYSubirBackup(): JsonResponse
    {
        // 1. Liberar inmediatamente el bloqueo de sesión de PHP para que otras pestañas
        // y peticiones de los usuarios no se queden colgadas durante el backup.
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_write_close();
        }

        // 2. Extender tiempos de ejecución y memoria de forma segura
        @set_time_limit(0);
        @ini_set('max_execution_time', '0');
        @ini_set('memory_limit', '1024M');

        $tInicio = microtime(true);
        $localFilePathCompleto = null;

        try {
            // Asegurar que el directorio de backups existe
            if (!file_exists($this->backupPath)) {
                @mkdir($this->backupPath, 0755, true);
            }

            // Datos de conexión de base de datos
            $connection = config('database.default', 'mysql');
            $dbConfig   = config("database.connections.{$connection}", []);
            $dbHost     = $dbConfig['host'] ?? env('DB_HOST', '127.0.0.1');
            $dbPort     = $dbConfig['port'] ?? env('DB_PORT', '3306');
            $dbUser     = $dbConfig['username'] ?? env('DB_USERNAME', 'root');
            $dbPass     = $dbConfig['password'] ?? env('DB_PASSWORD', '');
            $dbName     = $dbConfig['database'] ?? env('DB_DATABASE', 'disajcal_solicitud_soporte');

            // Nombre estático de archivo completo
            $filenameCompleto = "backup_completo_{$dbName}.sql";
            $localFilePathCompleto = $this->backupPath . '/' . $filenameCompleto;

            // Limpieza de cualquier archivo previo interrumpido
            if (file_exists($localFilePathCompleto)) {
                @unlink($localFilePathCompleto);
            }

            // ── GENERACIÓN DEL DUMP COMPLETO ────────────────────────────────
            // Intentar primero con mysqldump nativo (streaming C++, --single-transaction,
            // no bloquea lecturas/escrituras en InnoDB, no tumba la aplicación y toma ~5s).
            $mysqldumpBin = $this->findMysqldumpBinary();
            $dumpExitoso = false;
            $metodoUsado = 'PHP Dumper';

            if ($mysqldumpBin) {
                Log::info("Iniciando volcado completo con mysqldump: {$mysqldumpBin}");
                $dumpExitoso = $this->ejecutarMysqldump($mysqldumpBin, $dbHost, $dbPort, $dbUser, $dbPass, $dbName, $localFilePathCompleto);
                if ($dumpExitoso) {
                    $metodoUsado = 'mysqldump nativo (--single-transaction)';
                }
            }

            // Si mysqldump no estaba disponible o falló, usar dumper optimizado en PHP
            if (!$dumpExitoso) {
                Log::info("Ejecutando volcado completo optimizado con PHP Dumper (sin bloqueo global)");
                $this->dumpDatabasePhp($localFilePathCompleto);
                $metodoUsado = 'PHP Dumper optimizado';
            }

            // Validar que el archivo se haya generado y no esté vacío
            if (!file_exists($localFilePathCompleto) || filesize($localFilePathCompleto) === 0) {
                if (file_exists($localFilePathCompleto)) @unlink($localFilePathCompleto);
                throw new \Exception("El archivo de backup completo generado está vacío o falló la creación en el servidor.");
            }

            $sizeBytes = filesize($localFilePathCompleto);
            $sizeMb = round($sizeBytes / 1024 / 1024, 2);

            // ── SUBIDA A AZURE BLOB STORAGE ─────────────────────────────────
            // Contenedor preferido: siriscali (o env AZURE_STORAGE_CONTAINER)
            $this->containerName = env('AZURE_STORAGE_CONTAINER', 'siriscali');

            // Generar la ruta en Azure
            $blobPath = $this->generateUniqueBlobPath($filenameCompleto);

            // Subir usando streaming de archivo para no cargar 280MB a la memoria RAM
            $this->uploadToAzure($localFilePathCompleto, $blobPath);

            // Eliminar copia local temporal para no consumir disco del servidor
            @unlink($localFilePathCompleto);

            $tFin = microtime(true);
            $tiempoTotal = round($tFin - $tInicio, 2);

            // ── REGISTRO EN LA BITÁCORA (CopiaSeguridad) ────────────────────
            try {
                $user = auth()->user();
                $nombreUsuario = $user ? trim(($user->name ?? '') . ' ' . ($user->lastname ?? '')) : 'ADMINISTRADOR';

                $registroData = [
                    'fecha_copia'          => \Carbon\Carbon::today()->toDateString(),
                    'nombre_servidor'      => $dbHost . ($dbPort != '3306' ? ":{$dbPort}" : ''),
                    'base_datos'           => $dbName,
                    'carpeta'              => $blobPath,
                    'estado'               => 'OK',
                    'observaciones'        => "Backup completo generado mediante {$metodoUsado} y subido a Azure Storage. Tamaño: {$sizeMb} MB. Duración: {$tiempoTotal}s.",
                    'copia_azure'          => 'SI',
                    'firma_quien_verifica' => $user ? $user->id : null,
                ];

                try {
                    \App\Models\CopiaSeguridad::create($registroData);
                } catch (\Throwable $thConn) {
                    // Si falla mysql_copias por credenciales locales, intentar en la conexión principal si existe la tabla
                    if (\Illuminate\Support\Facades\Schema::connection('mysql')->hasTable('copia_servidores_db')) {
                        \Illuminate\Support\Facades\DB::connection('mysql')->table('copia_servidores_db')->insert(array_merge($registroData, [
                            'created_at' => now(),
                            'updated_at' => now()
                        ]));
                    } else {
                        Log::warning("No se pudo registrar en mysql_copias ni en mysql: " . $thConn->getMessage());
                    }
                }
            } catch (\Throwable $thReg) {
                Log::warning("No se pudo registrar en tabla CopiaSeguridad: " . $thReg->getMessage());
            }

            // Notificación opcional por correo (en try/catch para que jamás cause error 500)
            try {
                \Illuminate\Support\Facades\Mail::raw(
                    "El backup manual de la base de datos SIRIS se ha generado y subido a Azure correctamente.\n\n" .
                    "Archivo: {$filenameCompleto}\n" .
                    "Tamaño: {$sizeMb} MB\n" .
                    "Ubicación en Azure: {$blobPath} (Contenedor: {$this->containerName})\n" .
                    "Método: {$metodoUsado}\n" .
                    "Tiempo de ejecución: {$tiempoTotal} segundos\n" .
                    "Fecha: " . \Carbon\Carbon::now()->format('d/m/Y H:i:s') . "\n\n" .
                    "Este es un mensaje institucional automático.",
                    function ($message) {
                        $message->to('gmstdesajvalle3@cendoj.ramajudicial.gov.co')
                                ->subject('Notificación de Backup Completo Exitoso - SIRIS');
                    }
                );
            } catch (\Throwable $mailEx) {
                Log::warning("Backup subido pero falló el envío de correo de aviso: " . $mailEx->getMessage());
            }

            return response()->json([
                'ok' => true,
                'mensaje' => '¡Backup completo generado y almacenado en Azure exitosamente!',
                'data' => [
                    'filename'        => $filenameCompleto,
                    'size_mb'         => $sizeMb,
                    'blob_path'       => $blobPath,
                    'container'       => $this->containerName,
                    'tiempo_segundos' => $tiempoTotal,
                    'metodo'          => $metodoUsado,
                    'fecha'           => \Carbon\Carbon::now()->format('d/m/Y H:i:s'),
                ]
            ], 200);

        } catch (\Throwable $e) {
            Log::error("Error generando/subiendo backup de BD: " . $e->getMessage() . " en " . $e->getFile() . ":" . $e->getLine());

            if ($localFilePathCompleto && file_exists($localFilePathCompleto)) {
                @unlink($localFilePathCompleto);
            }

            // Retornar JSON claro y controlado para evitar el pantallazo blanco de Error 500
            return response()->json([
                'ok' => false,
                'mensaje' => "Ocurrió una novedad al generar o subir el backup: " . $e->getMessage()
            ], 200);
        }
    }

    /**
     * Localiza el binario de mysqldump en Windows o Linux.
     */
    protected function findMysqldumpBinary(): ?string
    {
        $customBin = env('MYSQLDUMP_PATH');
        if (!empty($customBin) && file_exists($customBin)) {
            return $customBin;
        }

        if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
            $laragonMysqlDirs = glob('C:\\laragon\\bin\\mysql\\*\\bin\\mysqldump.exe');
            if (!empty($laragonMysqlDirs)) {
                foreach ($laragonMysqlDirs as $p) {
                    if (file_exists($p)) return $p;
                }
            }

            $commonWinPaths = [
                'C:\\laragon\\bin\\mysql\\mysql-8.4.3-winx64\\bin\\mysqldump.exe',
                'C:\\laragon\\bin\\mysql\\mysql-8.0.30-winx64\\bin\\mysqldump.exe',
                'C:\\xampp\\mysql\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.4\\bin\\mysqldump.exe',
                'C:\\Program Files\\MySQL\\MySQL Server 8.0\\bin\\mysqldump.exe',
            ];
            foreach ($commonWinPaths as $p) {
                if (file_exists($p)) return $p;
            }

            $check = @shell_exec('where mysqldump 2>nul');
            if (!empty($check)) {
                $lines = explode("\n", trim($check));
                if (!empty($lines[0]) && file_exists(trim($lines[0]))) {
                    return trim($lines[0]);
                }
            }
        } else {
            $check = @shell_exec('which mysqldump 2>/dev/null');
            if (!empty($check) && file_exists(trim($check))) {
                return trim($check);
            }

            $commonLinuxPaths = [
                '/usr/bin/mysqldump',
                '/usr/local/bin/mysqldump',
                '/usr/local/mysql/bin/mysqldump',
                '/opt/lampp/bin/mysqldump',
            ];
            foreach ($commonLinuxPaths as $p) {
                if (file_exists($p)) return $p;
            }
        }

        return null;
    }

    /**
     * Ejecuta mysqldump con parámetros optimizados (--single-transaction, --quick, etc.)
     */
    protected function ejecutarMysqldump(string $bin, string $host, string $port, string $user, string $pass, string $db, string $outputPath): bool
    {
        $cmd = sprintf(
            '"%s" --host=%s --port=%s --user=%s %s --single-transaction --quick --skip-lock-tables --routines --triggers --default-character-set=utf8mb4 %s > "%s"',
            $bin,
            escapeshellarg($host),
            escapeshellarg($port),
            escapeshellarg($user),
            !empty($pass) ? '--password=' . escapeshellarg($pass) : '',
            escapeshellarg($db),
            $outputPath
        );

        @exec($cmd, $output, $returnCode);

        return ($returnCode === 0 && file_exists($outputPath) && filesize($outputPath) > 0);
    }

    /**
     * Respaldo puro en PHP optimizado con buffers de 64KB e inserciones en lote (multi-row)
     * para no consumir memoria y evitar bloqueos en servidores donde exec() esté deshabilitado.
     */
    protected function dumpDatabasePhp(string $filePath, array $specificTables = [])
    {
        if (file_exists($filePath)) {
            @unlink($filePath);
        }

        $tables = \Illuminate\Support\Facades\DB::select('SHOW TABLES');
        $handle = fopen($filePath, 'w+');
        if (!$handle) {
            throw new \Exception("No se pudo crear el archivo de backup en $filePath");
        }

        // Configurar buffer de 64KB en PHP para escritura rápida a disco
        stream_set_write_buffer($handle, 65536);

        fwrite($handle, "-- Backup completo generado por SIRIS PHP Dumper Optimizado\n");
        fwrite($handle, "-- Fecha: " . \Carbon\Carbon::now()->format('Y-m-d H:i:s') . "\n\n");
        fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
        fwrite($handle, "SET SQL_MODE=\"NO_AUTO_VALUE_ON_ZERO\";\n");
        fwrite($handle, "SET NAMES utf8mb4;\n\n");

        $pdo = \Illuminate\Support\Facades\DB::connection()->getPdo();

        foreach ($tables as $tableRow) {
            $tableArray = (array)$tableRow;
            $table = array_values($tableArray)[0];

            try {
                $createTable = \Illuminate\Support\Facades\DB::select("SHOW CREATE TABLE `{$table}`");
            } catch (\Throwable $te) {
                continue;
            }

            if (isset($createTable[0]->{'Create Table'})) {
                $createSql = $createTable[0]->{'Create Table'};
                $isView = false;
            } elseif (isset($createTable[0]->{'Create View'})) {
                $createSql = $createTable[0]->{'Create View'};
                $isView = true;
            } else {
                continue;
            }

            fwrite($handle, "\n\nDROP " . ($isView ? "VIEW" : "TABLE") . " IF EXISTS `{$table}`;\n");
            fwrite($handle, $createSql . ";\n\n");

            if (!$isView) {
                $chunkSize = 300;
                $batchRows = [];

                foreach (\Illuminate\Support\Facades\DB::table($table)->cursor() as $row) {
                    $rowArray = (array)$row;
                    $values = [];
                    foreach ($rowArray as $value) {
                        $values[] = ($value === null) ? 'NULL' : $pdo->quote($value);
                    }
                    $batchRows[] = "(" . implode(', ', $values) . ")";

                    if (count($batchRows) >= $chunkSize) {
                        fwrite($handle, "INSERT INTO `{$table}` VALUES \n" . implode(",\n", $batchRows) . ";\n");
                        $batchRows = [];
                    }
                }

                if (!empty($batchRows)) {
                    fwrite($handle, "INSERT INTO `{$table}` VALUES \n" . implode(",\n", $batchRows) . ";\n");
                    $batchRows = [];
                }
            }
        }

        fwrite($handle, "\nSET FOREIGN_KEY_CHECKS=1;\n");
        fclose($handle);
    }
    
    protected function generateUniqueBlobPath(string $filename): string
    {
        $baseName = pathinfo($filename, PATHINFO_FILENAME);
        $extension = pathinfo($filename, PATHINFO_EXTENSION);
        $extension = $extension ? ".$extension" : '';
        
        // Evitar acumulación devolviendo siempre el mismo nombre estático
        $blobDir = "SIRISBACKUP";
        $blobName = "{$baseName}{$extension}";
        
        return "{$blobDir}/{$blobName}";
    }

    /**
     * Obtiene el archivo de backup más reciente
     * 
     * @return string
     * @throws \RuntimeException Si no se encuentran archivos de backup
     */
    protected function getLatestBackupFile(): string
    {
        $files = glob($this->backupPath . '/*.{sql,sql.gz}', GLOB_BRACE);
        
        if (empty($files)) {
            throw new \RuntimeException('No se encontraron archivos de backup', 404);
        }
        
        // Ordenar por tiempo de modificación (más reciente primero)
        usort($files, function ($a, $b) {
            return filemtime($b) - filemtime($a);
        });
        
        return basename($files[0]);
    }

    /**
     * Valida que el archivo de backup exista y sea válido
     * 
     * @param string $filePath
     * @throws \RuntimeException Si el archivo no es válido
     */
    protected function validateBackupFile(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("Archivo de respaldo no encontrado: {$filePath}", 404);
        }
        
        if (filesize($filePath) === 0) {
            throw new \RuntimeException("El archivo de respaldo está vacío: {$filePath}", 422);
        }
    }

    /**
     * Genera la ruta del blob en Azure
     * 
     * @param string $filename
     * @return string
     */
    protected function generateBlobPath(string $filename): string
    {
        $dateFolder = Carbon::now()->format('Y-m-d');
        return "SIRISBACKUP/{$dateFolder}/{$filename}";
    }

    /**
     * Sube un archivo a Azure Blob Storage
     * 
     * @param string $localFilePath
     * @param string $blobPath
     * @throws ServiceException
     */
    protected function uploadToAzure(string $localFilePath, string $blobPath): void
    {
        $stream = fopen($localFilePath, 'r');
        
        try {
            $this->blobClient->createBlockBlob(
                $this->containerName, 
                $blobPath, 
                $stream
            );
            
            Log::info("Backup subido correctamente a Azure: {$blobPath}");
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    /**
     * Elimina el archivo local después de la subida
     * 
     * @param string $filePath
     */
    protected function cleanUpLocalFile(string $filePath): void
    {
        if (unlink($filePath)) {
            Log::info("Archivo local eliminado: {$filePath}");
        } else {
            Log::warning("No se pudo eliminar el archivo local: {$filePath}");
        }
    }

    /**
     * Verifica si un blob ya existe en Azure
     * 
     * @param string $blobPath
     * @return bool
     */
    protected function blobExists(string $blobPath): bool
    {
        try {
            $this->blobClient->getBlobProperties($this->containerName, $blobPath);
            return true;
        } catch (ServiceException $e) {
            return false;
        }
    }

    /**
     * Respuesta JSON exitosa
     * 
     * @param string $message
     * @param array $data
     * @param int $status
     * @return JsonResponse
     */
    protected function successResponse(string $message, array $data = [], int $status = 200): JsonResponse
    {
        return Response::json([
            'success' => true,
            'message' => $message,
            'data' => $data
        ], $status);
    }

    /**
     * Respuesta JSON de error
     * 
     * @param string $message
     * @param int $status
     * @return JsonResponse
     */
    protected function errorResponse(string $message, int $status = 500): JsonResponse
    {
        return Response::json([
            'success' => false,
            'error' => $message
        ], $status);
    }
    
   public function uploadBase64Images(): array
    {
        
       // dd('hola');
        $result = ['subidas' => 0, 'errores' => 0, 'omitidos' => 0];
        
        

        BiometriaIngreso::whereNotNull('foto')
        //->where('url_imagen',null)
        //->where('identificacion','1114825893')
        ->chunk(100, function ($registros) use (&$result) {
            
            foreach ($registros as $registro) {
                try {
                    //dd($registro);
                    // Verificar si necesita procesamiento
                   /* if (!$registro->needsImageProcessing()) {
                        $result['omitidos']++;
                        //dd( $result['omitidos']);
                        continue;
                    }*/
                    
                        // Obtener la imagen en base64
                         $base64 = $registro->foto;

                    
                    // Limpiar encabezado base64 si existe
                        if (str_contains($base64, ',')) {
                            [, $base64] = explode(',', $base64);
                        }
        
                        // Convertir base64 a binario
                        $binaryData = base64_decode($base64);
        
                        // Construir nombre del archivo: YYYYMMDD_HHmmss_cedula.png
                        $fecha = Carbon::parse($registro->created_at)->format('Ymd_His');
                        $cedula = $registro->identificacion ?? 'sin_cedula';
                        $apellido = $registro->p_apellido;
                        $nombre = $registro->p_nombre;
                        $filename = "BIOMETRIA_INGRESO/{$cedula}_{$apellido}_{$nombre}_{$fecha}.png";
                        
                        $this->blobClient->createBlockBlob(
                            $this->containerName, 
                            $filename, 
                            $binaryData
                        );
        
                      $result['subidas']++;
                      Log::info("Imagen procesada: {$filename} (ID: {$registro->id})");  


                    // Procesar imagen
                   /* $imageData = $this->processImage($registro->foto);
                    $filename = $this->generateFilename($registro);
                    
                    //dd($filename);

                    // Subir a Azure
                    $this->blobClient->createBlockBlob($this->container, $filename, $imageData);

                    // Actualizar registro
                    $registro->url_imagen = $this->getFileUrl($filename);
                    $registro->save();

                    $result['subidas']++;
                    Log::info("Imagen procesada: {$filename} (ID: {$registro->id})");*/

                } catch (\Exception $e) {
                    $result['errores']++;
                    Log::error("Error en ID {$registro->id}: " . $e->getMessage());
                }
            }
        });

        return $result;
    }

    protected function processImage(string $base64): string
    {
        $data = explode(',', $base64);
        $imageData = base64_decode(end($data));
        
        if ($imageData === false) {
            throw new \RuntimeException('Datos de imagen no válidos');
        }

        return $imageData;
    }

    protected function generateFilename(BiometriaIngreso $registro): string
    {
        return sprintf(
            "biometria/%s_%s.png",
            $registro->created_at->format('Ymd_His'),
            $registro->cedula ?: 'sin_cedula'
        );
    }

    protected function getFileUrl(string $filename): string
    {
        return "https://" . env('AZURE_STORAGE_ACCOUNT') . ".blob.core.windows.net/{$this->container}/{$filename}";
    }
    
    /**
     * Sube una foto de Siniestro directamente a Azure Blob Storage
     * 
     * @param \Illuminate\Http\Request $request
     * @return JsonResponse
     */
    public function subirFotoSiniestro(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'foto'        => 'required|file|mimes:jpeg,png,jpg,webp|max:15360',
            'codigo_juzgado'=> 'required|string',
            'elemento_id' => 'required|numeric'
        ]);

        try {
            $codigo = $request->codigo_juzgado;
            $file = $request->file('foto');
            $elementoId = $request->elemento_id;
            
            // Buscar la foto recién guardada en la BD para usar el MISMO nombre exacto
            $fotoDb = \App\Models\EncuestaSiniestroFoto::where('elemento_id', $elementoId)->latest('id')->first();
            
            if ($fotoDb && $fotoDb->nombre_archivo) {
                $filename = $fotoDb->nombre_archivo;
            } else {
                // Fallback por si acaso
                $elemento = \App\Models\EncuestaSiniestroElemento::find($elementoId);
                $tipoElemento = $elemento ? $elemento->tipo_elemento : 'Elemento';
                $tipoLimpio = preg_replace('/[^A-Za-z0-9\-]/', '_', $tipoElemento);
                $extension = $file->getClientOriginalExtension();
                $filename = "{$codigo}_{$tipoLimpio}_" . time() . ".{$extension}";
            }
            
            // Definir el nombre del contenedor específico para siniestros
            // (Asegúrate de que este contenedor exista en Azure y tenga permisos de escritura)
            $containerSiniestros = 'siniestro'; 
            
            // La carpeta será directamente el código del juzgado
            $blobPath = "{$codigo}/{$filename}";
            
            // Subir a Azure
            $stream = fopen($file->getRealPath(), 'r');
            $this->blobClient->createBlockBlob(
                $containerSiniestros, 
                $blobPath, 
                $stream
            );
            if (is_resource($stream)) {
                fclose($stream);
            }

            return $this->successResponse('Foto subida a Azure correctamente', [
                'ruta_azure' => $blobPath
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error subiendo foto siniestro a Azure: ' . $e->getMessage());
            return $this->errorResponse($e->getMessage(), 500);
        }
    }

    /**
     * Sube a Azure todos los archivos .sql existentes en la carpeta de backups y los elimina localmente.
     * Útil para recuperar manualmente archivos que quedaron sin subir por errores previos.
     */
    public function subirBackupsExistentes(): JsonResponse
    {
        set_time_limit(0);
        ini_set('memory_limit', '512M');

        try {
            if (!file_exists($this->backupPath)) {
                return response()->json([
                    'ok'     => false,
                    'mensaje'=> 'La carpeta de backups no existe: ' . $this->backupPath,
                ], 404);
            }

            $archivos = glob($this->backupPath . '/*.{sql,sql.gz}', GLOB_BRACE);

            if (empty($archivos)) {
                return response()->json([
                    'ok'     => true,
                    'mensaje'=> 'No se encontraron archivos de backup en la carpeta. La carpeta ya está limpia.',
                    'data'   => ['subidos' => 0, 'errores' => []],
                ]);
            }

            // Forzar contenedor correcto
            $this->containerName = 'siriscali';

            $subidos = 0;
            $errores = [];

            foreach ($archivos as $rutaLocal) {
                $nombreArchivo = basename($rutaLocal);

                try {
                    // Validar que el archivo no esté vacío antes de subir
                    if (filesize($rutaLocal) === 0) {
                        @unlink($rutaLocal);
                        Log::warning("Backup vacío eliminado sin subir: {$rutaLocal}");
                        $errores[] = "{$nombreArchivo}: archivo vacío, eliminado.";
                        continue;
                    }

                    // Ruta estática en Azure (sobreescribe el anterior con el mismo nombre)
                    // Carpeta con la fecha del día de subida para organizar los backups en Azure
                    $fechaCarpeta = \Carbon\Carbon::now()->format('Y-m-d');
                    $blobPath = "SIRISBACKUP/{$fechaCarpeta}/{$nombreArchivo}";

                    $stream = fopen($rutaLocal, 'r');
                    try {
                        $this->blobClient->createBlockBlob(
                            $this->containerName,
                            $blobPath,
                            $stream
                        );
                    } finally {
                        if (is_resource($stream)) {
                            fclose($stream);
                        }
                    }

                    // Eliminar local tras subida exitosa
                    @unlink($rutaLocal);
                    Log::info("Backup subido y eliminado localmente: {$blobPath}");
                    $subidos++;

                } catch (\Exception $e) {
                    // Si falla la subida, eliminar igual para no llenar disco
                    @unlink($rutaLocal);
                    $msg = "{$nombreArchivo}: " . $e->getMessage();
                    Log::error("Error subiendo backup existente ({$nombreArchivo}): " . $e->getMessage());
                    $errores[] = $msg;
                }
            }

            return response()->json([
                'ok'     => true,
                'mensaje'=> "Proceso completado. Subidos: {$subidos}. Con errores: " . count($errores) . '.',
                'data'   => [
                    'subidos'        => $subidos,
                    'con_errores'    => count($errores),
                    'detalle_errores'=> $errores,
                ],
            ]);

        } catch (\Exception $e) {
            Log::error("Error en subirBackupsExistentes: " . $e->getMessage());
            return response()->json([
                'ok'     => false,
                'mensaje'=> 'Error inesperado: ' . $e->getMessage(),
            ], 500);
        }
    }

        // ─── GET /api/azure/sas?blob=CODIGO/foto.jpg&container=siniestro[&minutos=60][&desde=...][&hasta=...] ──
    /**
     * Genera una URL SAS (Shared Access Signature) de solo lectura para un blob de Azure.
     * Permite acceder temporalmente a archivos privados (como fotos de siniestros) sin exponer la cuenta.
     *
     * Parámetros opcionales:
     *  - minutos: validez en minutos desde el inicio (1 - 1440, por defecto 60)
     *  - desde / hasta: fechas explícitas de inicio y expiración (cualquier formato de fecha válido)
     */
    public function generarSasUrl(\Illuminate\Http\Request $request): JsonResponse
    {
        $request->validate([
            'blob'      => ['required', 'string', 'max:1024'],
            'container' => ['nullable', 'string', 'in:siniestro'], // whitelist de contenedores permitidos
            'minutos'   => ['nullable', 'integer', 'min:1', 'max:1440'],
            'desde'     => ['nullable', 'date'],
            'hasta'     => ['nullable', 'date', 'after:desde'],
        ]);

        try {
            $start  = $request->filled('desde') ? new \DateTimeImmutable($request->query('desde')) : null;
            $expiry = $request->filled('hasta') ? new \DateTimeImmutable($request->query('hasta')) : null;

            $url = self::sasForBlobPath(
                $request->query('container', 'siniestro'),
                $request->query('blob'),
                $this->accountName,
                $this->accountKey,
                (int) $request->query('minutos', 60),
                $start,
                $expiry
            );

            return response()->json(['ok' => true, 'url' => $url]);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['ok' => false, 'mensaje' => $e->getMessage()], 422);
        } catch (\Exception $e) {
            Log::error('Error generando SAS: ' . $e->getMessage());
            return response()->json(['ok' => false, 'mensaje' => 'No se pudo generar la URL.'], 500);
        }
    }

    /**
     * Genera una URL SAS temporal de solo lectura para cualquier blob de Azure.
     * Firma con HMAC-SHA256 (no depende de BlobSharedAccessSignatureHelper).
     *
     * Formato resultante (misma estructura que Azure):
     *   https://{cuenta}.blob.core.windows.net/{container}/{blob}?sp=r&st=...&se=...&spr=https&sv=...&sr=b&sig=...
     *
     * @param  string                    $container    Contenedor (ej: 'siniestro')
     * @param  string                    $blobPath     Ruta del blob (ej: '760012340011/foto.jpg')
     * @param  string                    $accountName  Nombre de la cuenta de almacenamiento
     * @param  string                    $accountKey   Clave de la cuenta (base64)
     * @param  int                       $minutes      Validez en minutos desde el inicio (por defecto 60)
     * @param  \DateTimeInterface|null   $start        Inicio (por defecto: ahora - 1 min, por desfase de reloj)
     * @param  \DateTimeInterface|null   $expiry       Expiración explícita (si se envía, ignora $minutes)
     * @return string
     */
    public static function sasForBlobPath(
        string $container,
        string $blobPath,
        string $accountName,
        string $accountKey,
        int $minutes = 60,
        ?\DateTimeInterface $start = null,
        ?\DateTimeInterface $expiry = null
    ): string {
        // Seguridad: evitar path traversal y rutas vacías
        $blobPath = ltrim(str_replace('\\', '/', $blobPath), '/');
        if ($blobPath === '' || str_contains($blobPath, '..') || str_contains($blobPath, "\0")) {
            throw new \InvalidArgumentException('Ruta de blob inválida.');
        }

        if (!$accountName || !$accountKey) {
            throw new \RuntimeException('Credenciales de Azure no configuradas.');
        }

        $utc    = new \DateTimeZone('UTC');
        $start  = \DateTimeImmutable::createFromInterface($start ?? new \DateTimeImmutable('-1 minute'))->setTimezone($utc);
        $expiry = \DateTimeImmutable::createFromInterface($expiry ?? $start->modify("+{$minutes} minutes"))->setTimezone($utc);

        if ($expiry <= $start) {
            throw new \InvalidArgumentException('La fecha de expiración debe ser posterior a la de inicio.');
        }

        $fmt = 'Y-m-d\TH:i:s\Z';
        $sp  = 'r';              // permisos: solo lectura
        $st  = $start->format($fmt);
        $se  = $expiry->format($fmt);
        $spr = 'https';          // protocolo
        $sv  = '2026-02-06';     // versión del servicio (misma que tu URL actual)
        $sr  = 'b';              // recurso: blob

        // Ruta canónica SIN codificar
        $canonical = "/blob/{$accountName}/{$container}/{$blobPath}";

        // String-to-sign: 16 campos (los vacíos también cuentan)
        $stringToSign = implode("\n", [
            $sp, $st, $se, $canonical,
            '',   // signedIdentifier
            '',   // signedIP
            $spr, $sv, $sr,
            '',   // signedSnapshotTime
            '',   // signedEncryptionScope
            '', '', '', '', '', // rscc, rscd, rsce, rscl, rsct
        ]);

        $key = base64_decode($accountKey, true);
        if ($key === false) {
            throw new \RuntimeException('AZURE_STORAGE_KEY no es un base64 válido.');
        }

        $sig = base64_encode(hash_hmac('sha256', $stringToSign, $key, true));

        // Mismo orden de parámetros que tu URL original
        $query = "sp={$sp}&st={$st}&se={$se}&spr={$spr}&sv={$sv}&sr={$sr}&sig=" . rawurlencode($sig);

        // Cada segmento de la ruta se codifica por separado (espacios, tildes, etc.)
        $encodedPath = implode('/', array_map('rawurlencode', explode('/', $blobPath)));

        return "https://{$accountName}.blob.core.windows.net/{$container}/{$encodedPath}?{$query}";
    }

    /**
     * Atajo estático: genera la URL SAS tomando las credenciales del .env
     * (AZURE_STORAGE_ACCOUNT / AZURE_STORAGE_KEY o, si faltan, del CONNECTION_STRING).
     * Úsalo desde cualquier controlador, vista o servicio.
     */
    public static function sasUrl(string $container, string $blobPath, int $minutes = 60): string
    {
        $accountName = env('AZURE_STORAGE_ACCOUNT');
        $accountKey  = env('AZURE_STORAGE_KEY');

        if (!$accountName || !$accountKey) {
            $conn = env('AZURE_STORAGE_CONNECTION_STRING', '');
            if (preg_match('/AccountName=([^;]+)/', $conn, $m)) { $accountName = $m[1]; }
            if (preg_match('/AccountKey=([^;]+)/', $conn, $m))  { $accountKey  = $m[1]; }
        }

        return self::sasForBlobPath($container, $blobPath, (string) $accountName, (string) $accountKey, $minutes);
    }
}
