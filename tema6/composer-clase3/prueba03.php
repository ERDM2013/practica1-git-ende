<?php


declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';


use App\Config\Database;
use App\Modelos\Producto;


// 1) Una fila tal y como la entrega PDO: fíjate en el tipo de cada valor.
$fila = Database::getConnection()
    ->query('SELECT id, nombre, categoria, precio, stock FROM productos WHERE id = 4')
    ->fetch();
var_dump($fila);


// 2) La entidad fija los tipos: precio pasa de string a float.
$producto = Producto::desdeFila($fila);
echo "\n" . $producto->nombre . ' cuesta ' . $producto->precio . ' (' . get_debug_type($producto->precio) . ")\n";


// 3) Las propiedades son readonly: una vez creado, el objeto no cambia.
try {
    $producto->stock = 99;
} catch (Error $e) {
    echo 'Error: ' . $e->getMessage() . "\n";
}
