<?php
// =============================================================
//  index.php  ->  FRONT CONTROLLER (router)
// -------------------------------------------------------------
//  TODAS las peticiones pasan por aquí:  index.php?accion=...
//  Su único trabajo:
//    1. Arrancar la sesión (la usamos para el login y los mensajes).
//    2. Cargar los ficheros (conexión, modelos, controladores).
//    3. Según $_GET['accion'] llamar al método del controlador.
// =============================================================

session_start();   // SIEMPRE lo primero, antes de cualquier echo/HTML

require "app/conexion.php";
require "app/models/Libro.php";
require "app/models/Genero.php";
require "app/models/Usuario.php";
require "app/controllers/LibroController.php";
require "app/controllers/LoginController.php";

$accion = $_GET['accion'] ?? 'listar';

$libros = new LibroController($conexion);
$login  = new LoginController($conexion);

switch ($accion) {
    // ---- Parte pública (no hace falta login) ----
    case 'listar':            $libros->listar();          break;  // ?accion=listar&buscar=..&genero=..&orden=..
    case 'ver':               $libros->ver();             break;  // ?accion=ver&id=3

    // ---- Login ----
    case 'login':             $login->formulario();       break;  // GET: muestra el formulario
    case 'entrar':            $login->entrar();           break;  // POST: comprueba usuario/contraseña
    case 'salir':             $login->salir();            break;  // cierra la sesión

    // ---- Parte privada (el controlador comprueba el login) ----
    case 'crear':             $libros->crear();           break;  // GET: formulario vacío
    case 'guardar':           $libros->guardar();         break;  // POST: INSERT
    case 'editar':            $libros->editar();          break;  // GET: formulario relleno (?id=3)
    case 'actualizar':        $libros->actualizar();      break;  // POST: UPDATE
    case 'prestar':           $libros->cambiarPrestado(); break;  // ?id=3 -> invierte prestado
    case 'confirmarBorrar':   $libros->confirmarBorrar(); break;  // GET: "¿seguro?"
    case 'borrar':            $libros->borrar();          break;  // POST: DELETE

    default:                  $libros->error404();
}
