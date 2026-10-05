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
    
    // Add index if not exists to empleados table on cedulaE
    $indexName = 'empleados_cedulae_index';
    
    // Check if index exists
    $stmt = $pdo->query("SHOW INDEX FROM empleados WHERE Key_name = '$indexName'");
    $indexExists = $stmt->fetch();
    
    if (!$indexExists) {
        $pdo->exec("CREATE INDEX $indexName ON empleados (cedulaE)");
        echo "Index created successfully! ";
    } else {
        echo "Index already exists. ";
    }

    echo "Done.";
} catch (\PDOException $e) {
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
