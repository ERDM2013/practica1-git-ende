<?php
// =============================================================
//  index.php  ->  FRONT CONTROLLER (la única puerta de entrada)
// -------------------------------------------------------------
//  Todas las peticiones entran por aquí:  index.php?accion=...
//  1. Carga los ficheros que necesita (conexión, modelo, controlador).
//  2. Mira qué "accion" llega por la URL (ésa es la RUTA).
//  3. Llama al método del controlador que le corresponde.
//  Este fichero NO hace consultas ni pinta HTML.
// =============================================================

require "app/conexion.php";
require "app/models/Planta.php";
require "app/controllers/PlantaController.php";

// Si no llega ninguna acción, por defecto listamos todas las plantas
$accion = $_GET['accion'] ?? 'listar';

$controlador = new PlantaController($conexion);

switch ($accion) {
    case 'listar':      // index.php                       -> todas las plantas
        $controlador->listar();
        break;
    case 'peligro':     // index.php?accion=peligro        -> sólo las que están en peligro
        $controlador->listarEnPeligro();
        break;
    case 'crear':       // index.php?accion=crear          -> muestra el formulario
        $controlador->crear();
        break;
    case 'insertar':    // index.php?accion=insertar (POST)-> guarda la planta nueva
        $controlador->insertar();
        break;
    case 'actualizar':  // index.php?accion=actualizar&id=3 -> cambia el estado de peligro
        $controlador->actualizar();
        break;
    case 'eliminar':    // index.php?accion=eliminar&id=3   -> borra la planta
        $controlador->eliminar();
        break;
    default:            // cualquier otra cosa -> página de error
        $controlador->error404();
}
