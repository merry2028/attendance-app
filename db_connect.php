<?php
// db_connect.php
$config = require __DIR__ . '/config.php';

function getDBConnection() {
    global $config;
    $dsn = "mysql:host={$config['db_host']};dbname={$config['db_name']};charset=utf8mb4";
    try {
        $pdo = new PDO($dsn, $config['db_user'], $config['db_pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]);
        return $pdo;
    } catch (PDOException $e) {
        file_put_contents(DIR . '/db_errors.log', date('c') . " - DB connection failed: " . $e->getMessage() . PHP_EOL, FILE_APPEND);
        die('Connection failed: ' . htmlspecialchars($e->getMessage()));
    }
}