<?php
// =============================================================
//  conexion.php  ->  crea $conexion (objeto PDO)
// =============================================================

$dsn = "mysql:host=127.0.0.1;port=3306;dbname=biblioteca;charset=utf8mb4";
$usuario = "root";
$password = "";

$opciones = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // los errores SQL lanzan excepción
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // por defecto, arrays asociativos
    PDO::ATTR_EMULATE_PREPARES => false
];

try {
    $conexion = new PDO($dsn, $usuario, $password, $opciones);
} catch (PDOException $e) {
    error_log($e->getMessage());
    echo "Error de conexión: " . $e->getMessage();
    exit;
}
