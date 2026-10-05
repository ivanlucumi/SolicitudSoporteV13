<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

try {
    \Illuminate\Support\Facades\DB::statement("
        CREATE TABLE IF NOT EXISTS `historial_importaciones` (
          `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
          `nombre_archivo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
          `estado` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDIENTE',
          `total_filas` int(11) NOT NULL DEFAULT '0',
          `insertados` int(11) NOT NULL DEFAULT '0',
          `omitidos` int(11) NOT NULL DEFAULT '0',
          `fallas` int(11) NOT NULL DEFAULT '0',
          `ruta_reporte` text COLLATE utf8mb4_unicode_ci,
          `user_id` bigint(20) unsigned DEFAULT NULL,
          `mensaje_error` text COLLATE utf8mb4_unicode_ci,
          `created_at` timestamp NULL DEFAULT NULL,
          `updated_at` timestamp NULL DEFAULT NULL,
          PRIMARY KEY (`id`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
    ");
    echo "Tabla historial_importaciones creada correctamente.";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
