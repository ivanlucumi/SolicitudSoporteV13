<?php
$host = '127.0.0.1';
$db   = 'disajcal_solicitud_soporte';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
    
    $pdo->exec("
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

    $pdo->exec("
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

    echo "Success!";
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
