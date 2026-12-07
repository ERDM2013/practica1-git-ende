<?php


declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';


use App\Config\Database;


$pdo = Database::getConnection();


echo "Conexión abierta correctamente\n";
echo 'Productos en la tabla: ' . $pdo->query('SELECT COUNT(*) FROM productos')->fetchColumn() . "\n";
echo '¿Cada llamada a getConnection() devuelve la misma conexión? ' . (Database::getConnection() === $pdo ? 'sí' : 'no') . "\n";
