<?php

require_once __DIR__ . '/env.php';

$dsn = 'mysql:host=' . $_ENV['DB_HOST']
     . ';dbname=' . $_ENV['DB_NAME']
     . ';charset=utf8mb4';

try {
    $pdo = new PDO(
        $dsn,
        $_ENV['DB_USER'],
        $_ENV['DB_PASSWORD'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    // Message volontairement générique pour éviter toute fuite d'information
    die('Database connection failed');
}
