<?php


declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';


use App\Modelos\Producto;
use App\Modelos\ProductoDAO;


$dao = new ProductoDAO();


// Crear: el id lo genera la base de datos y lo devuelve crear().
$id = $dao->crear(new Producto(null, 'Cable HDMI 2 m', 'Cables', 7.5, 30));
$producto = $dao->buscar($id);
echo "Creado: {$producto->nombre} · " . dinero($producto->precio) . " · stock {$producto->stock}\n";


// Actualizar: como Producto es inmutable, creamos uno nuevo con el mismo id.
$dao->actualizar(new Producto($id, 'Cable HDMI 2 m 4K', 'Cables', 9.95, 28));
$producto = $dao->buscar($id);
echo "Actualizado: {$producto->nombre} · " . dinero($producto->precio) . " · stock {$producto->stock}\n";


// Eliminar: después de borrar, buscar() devuelve null.
$dao->eliminar($id);
echo 'Tras eliminar, buscar() devuelve: ';
var_export($dao->buscar($id));
echo "\n";
