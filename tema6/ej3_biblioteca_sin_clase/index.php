<?php
// =============================================================
//  index.php  ->  FRONT CONTROLLER (router)  —  Biblioteca SIN CLASES
// -------------------------------------------------------------
//  Es el MISMO ejercicio que la Biblioteca con clases, pero:
//    - el controlador son funciones:  accionListar($conexion)
//    - el modelo son funciones que devuelven ARRAYS: $libro['titulo']
//  Compara los dos ficheros para ver qué cambia y qué no.
// =============================================================

session_start();   // SIEMPRE lo primero

require "app/conexion.php";     // crea $conexion
require "app/modelo.php";       // funciones con SQL
require "app/controlador.php";  // funciones accionXxx()

$accion = $_GET['accion'] ?? 'listar';

switch ($accion) {
    // ---- públicas ----
    case 'listar':          accionListar($conexion);          break;  // ?buscar=&genero=&orden=
    case 'ver':             accionVer($conexion);             break;  // ?id=3

    // ---- login ----
    case 'login':           accionLoginFormulario();          break;
    case 'entrar':          accionEntrar($conexion);          break;
    case 'salir':           accionSalir();                    break;

    // ---- privadas ----
    case 'crear':           accionCrear($conexion);           break;
    case 'guardar':         accionGuardar($conexion);         break;
    case 'editar':          accionEditar($conexion);          break;
    case 'actualizar':      accionActualizar($conexion);      break;
    case 'prestar':         accionCambiarPrestado($conexion); break;
    case 'confirmarBorrar': accionConfirmarBorrar($conexion); break;
    case 'borrar':          accionBorrar($conexion);          break;

    default:                accionError404();
}
