<?php


declare(strict_types=1);


require __DIR__ . '/vendor/autoload.php';


use App\Controladores\ProductoControlador;


// Simulamos lo que hará el servidor web cuando llegue la petición GET /productos?categoria=Monitores
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_GET = ['categoria' => 'Monitores'];


(new ProductoControlador())->index();

