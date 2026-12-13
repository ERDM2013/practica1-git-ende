<?php
// =============================================================
//  conexion.php  ->  crea $conexion (PDO)
// =============================================================

$dsn = "mysql:host=127.0.0.1;port=3306;dbname=videojuegos;charset=utf8mb4";

try {
    $conexion = new PDO($dsn, "root", "", [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,   // filas como arrays asociativos
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Error de conexión: " . $e->getMessage();
    exit;
}
