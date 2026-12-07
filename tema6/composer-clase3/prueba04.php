<?php


declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';


use App\Modelos\Producto;
use App\Modelos\ProductoDAO;


$dao = new ProductoDAO();


function linea(Producto $p): string
{
    return "{$p->id} · {$p->nombre} · {$p->categoria} · "  . dinero($producto->precio) . " · stock {$p->stock}";
}


echo "****** Todos los productos ******\n";
foreach ($dao->todos() as $producto) {
    echo linea($producto) . "\n";
}


echo "\n****** Solo la categoría Monitores ******\n";
foreach ($dao->todos('Monitores') as $producto) {
    echo linea($producto) . "\n";
}


echo "\n****** Una categoría sin productos (Cables) ******\n";
echo count($dao->todos('Cables')) . " productos\n";


echo "\n****** Buscar por id ******\n";
echo linea($dao->buscar(6)) . "\n";
echo 'El id 999 devuelve: ';
var_export($dao->buscar(999));
echo "\n";


echo "\n****** Categorías distintas ******\n";
echo implode(', ', $dao->categorias()) . "\n";


echo "\n****** Intento de inyección SQL ******\n";
$intento = "Monitores' OR '1'='1";
echo 'Categoría enviada: ' . $intento . "\n";
echo count($dao->todos($intento)) . " productos encontrados\n";
