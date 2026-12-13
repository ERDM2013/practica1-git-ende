<?php
// =============================================================
//  conexion.php  ->  crea la conexión PDO a la base de datos
//  La usa el front controller y se la pasa al controlador.
// =============================================================

$dns = "mysql:host=127.0.0.1;port=3306;dbname=examen;charset=utf8mb4";
$usuario = "root";
$password = "";

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false
];
const MODO_DESARROLLO = true;

try {
    $conexion = new PDO($dns, $usuario, $password, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    if (MODO_DESARROLLO) {
        // En desarrollo queremos ver el error real
        echo $e->getMessage();
    } else {
        // En producción mandamos a la página de error (antes de pintar nada)
        header('Location: templates/404.php');
    }
    exit;   // sin conexión no podemos seguir
}
