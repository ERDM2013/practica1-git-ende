<?php
// =============================================================
//  index.php  ->  FRONT CONTROLLER (router)  —  Videojuegos CON CLASES
// -------------------------------------------------------------
//  Mismo ejercicio que Videojuegos sin clases, pero:
//    - el controlador es un objeto:  $juegos->listar()
//    - el modelo es la clase Juego:  $juego->getTitulo()
// =============================================================

session_start();

require "app/conexion.php";
require "app/models/Juego.php";
require "app/models/Plataforma.php";
require "app/models/Usuario.php";
require "app/controllers/JuegoController.php";
require "app/controllers/LoginController.php";

$accion = $_GET['accion'] ?? 'listar';

$juegos = new JuegoController($conexion);
$login  = new LoginController($conexion);

switch ($accion) {
    // ---- públicas ----
    case 'listar':          $juegos->listar();              break;  // filtros + paginación
    case 'ver':             $juegos->ver();                 break;  // ?id=
    case 'csv':             $juegos->descargarCsv();        break;  // descarga el listado filtrado

    // ---- login ----
    case 'login':           $login->formulario();           break;
    case 'entrar':          $login->entrar();               break;
    case 'salir':           $login->salir();                break;

    // ---- privadas ----
    case 'crear':           $juegos->crear();               break;
    case 'guardar':         $juegos->guardar();             break;
    case 'editar':          $juegos->editar();              break;
    case 'actualizar':      $juegos->actualizar();          break;
    case 'multijugador':    $juegos->cambiarMultijugador(); break;
    case 'confirmarBorrar': $juegos->confirmarBorrar();     break;
    case 'borrar':          $juegos->borrar();              break;

    default:                $juegos->error404();
}
