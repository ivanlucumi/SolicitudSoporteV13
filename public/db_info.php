<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    \Illuminate\Support\Facades\DB::statement("
        CREATE TABLE IF NOT EXISTS `votacion_candidatos` (
          `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
          `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
          `propuesta` text COLLATE utf8mb4_unicode_ci,
          `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
          `created_at` timestamp NULL DEFAULT NULL,
          `updated_at` timestamp NULL DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    \Illuminate\Support\Facades\DB::statement("
        CREATE TABLE IF NOT EXISTS `votacion_votos` (
          `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
          `cedulaE` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
          `candidato_id` bigint(20) unsigned NOT NULL,
          `created_at` timestamp NULL DEFAULT NULL,
          `updated_at` timestamp NULL DEFAULT NULL,
          PRIMARY KEY (`id`),
          UNIQUE KEY `votacion_votos_cedulae_unique` (`cedulaE`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");

    echo "Tablas creadas correctamente.";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
