<?php

declare(strict_types=1);

// Controlador frontal: TODAS las peticiones entran por este archivo.
require __DIR__ . '/vendor/autoload.php';

use App\Controladores\ErrorControlador;
use App\Controladores\ProductoControlador;
use App\Router\Router;

session_start();

$router = new Router();

// Cada ruta enlaza un método HTTP y una URL con un método de un controlador.
// OJO al orden: /productos/nuevo debe ir antes que /productos/{id}.
$router->get('/', [ProductoControlador::class, 'index']);
$router->get('/productos', [ProductoControlador::class, 'index']);
$router->get('/productos/nuevo', [ProductoControlador::class, 'crear']);
$router->post('/productos', [ProductoControlador::class, 'guardar']);
$router->get('/productos/{id}', [ProductoControlador::class, 'ver']);
$router->get('/productos/{id}/editar', [ProductoControlador::class, 'editar']);
$router->post('/productos/{id}/editar', [ProductoControlador::class, 'actualizar']);
$router->post('/productos/{id}/eliminar', [ProductoControlador::class, 'eliminar']);
$router->siNoExiste([ErrorControlador::class, 'noEncontrado']);

try {
    $router->despachar($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
} catch (Throwable $e) {
    (new ErrorControlador())->fallo($e);
}
