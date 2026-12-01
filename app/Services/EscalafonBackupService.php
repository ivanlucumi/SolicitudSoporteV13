<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class EscalafonBackupService
{
    public const DISK = 'backups';
    public const FOLDER = 'escalafon';

    /**
     * Tablas respaldadas antes de cada importación masiva de escalafón.
     */
    public const TABLES = [
        'despachos',
        'empleados',
        'cargos',
        'escalafon',
        'posesiones',
        'licencias',
        'escalafon_registros',
        'notas_escalafon',
        'observaciones_escalafon',
    ];

    /**
     * Genera un respaldo completo en JSON de las tablas de escalafón antes de actualizar.
     *
     * @return string Ruta relativa del archivo de respaldo dentro del disco 'backups'.
     */
    public function createBackup(): string
    {
        $disk = Storage::disk(self::DISK);
        if (!$disk->exists(self::FOLDER)) {
            $disk->makeDirectory(self::FOLDER);
        }

        $payload = [
            'created_at' => now()->toIso8601String(),
            'connection' => config('database.default'),
            'tables'     => [],
        ];

        foreach (self::TABLES as $table) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $payload['tables'][$table] = DB::table($table)->get()->map(function ($row) {
                return (array) $row;
            })->all();
        }

        $fileName = self::FOLDER . '/backup_escalafon_' . date('Ymd_His') . '_' . substr(md5((string) microtime(true)), 0, 6) . '.json';
        $disk->put($fileName, json_encode($payload, JSON_UNESCAPED_UNICODE));

        Log::info('Backup previo de escalafón creado exitosamente.', ['file' => $fileName]);

        return $fileName;
    }

    /**
     * Restaura las tablas de escalafón desde un archivo de respaldo previamente generado.
     */
    public function restoreBackup(string $relativePath): bool
    {
        $disk = Storage::disk(self::DISK);
        if (!$disk->exists($relativePath)) {
            throw new \RuntimeException("No se encontró el archivo de respaldo: {$relativePath}");
        }

        $decoded = json_decode($disk->get($relativePath), true);
        if (!is_array($decoded) || !isset($decoded['tables']) || !is_array($decoded['tables'])) {
            throw new \RuntimeException('El archivo de respaldo tiene un formato inválido.');
        }

        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0');
        } elseif ($driver === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF');
        }

        try {
            DB::transaction(function () use ($decoded) {
                // Limpiar en orden inverso para respetar relaciones
                foreach (array_reverse(self::TABLES) as $table) {
                    if (array_key_exists($table, $decoded['tables']) && Schema::hasTable($table)) {
                        DB::table($table)->delete();
                    }
                }

                // Reinsertar en orden de dependencias
                foreach (self::TABLES as $table) {
                    if (!isset($decoded['tables'][$table]) || !Schema::hasTable($table)) {
                        continue;
                    }
                    $rows = $decoded['tables'][$table];
                    if (empty($rows)) {
                        continue;
                    }
                    foreach (array_chunk($rows, 300) as $chunk) {
                        DB::table($table)->insert($chunk);
                    }
                }
            });
        } finally {
            if ($driver === 'mysql') {
                DB::statement('SET FOREIGN_KEY_CHECKS=1');
            } elseif ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ON');
            }
        }

        Log::warning('Tablas de escalafón restauradas desde respaldo.', ['file' => $relativePath]);

        return true;
    }
}
