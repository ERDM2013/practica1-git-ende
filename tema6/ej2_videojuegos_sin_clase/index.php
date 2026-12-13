<?php
// =============================================================
//  index.php  ->  FRONT CONTROLLER (router)  —  versión SIN CLASES
// -------------------------------------------------------------
//  Es igual que en el ejercicio 1, pero en vez de
//      $controlador->listar();
//  llamamos a FUNCIONES normales:
//      accionListar($conexion);
//  y el modelo devuelve ARRAYS ASOCIATIVOS ($juego['titulo'])
//  en vez de objetos ($libro->getTitulo()).
// =============================================================

session_start();

require "app/conexion.php";     // crea $conexion
require "app/modelo.php";       // funciones con SQL
require "app/controlador.php";  // funciones accionXxx()

$accion = $_GET['accion'] ?? 'listar';

switch ($accion) {
    // ---- públicas ----
    case 'listar':          accionListar($conexion);          break;  // filtros + paginación
    case 'ver':             accionVer($conexion);             break;  // ?id=
    case 'csv':             accionDescargarCsv($conexion);    break;  // descarga el listado filtrado

    // ---- login ----
    case 'login':           accionLoginFormulario();          break;
    case 'entrar':          accionEntrar($conexion);          break;
    case 'salir':           accionSalir();                    break;

    // ---- privadas ----
    case 'crear':           accionCrear($conexion);           break;
    case 'guardar':         accionGuardar($conexion);         break;
    case 'editar':          accionEditar($conexion);          break;
    case 'actualizar':      accionActualizar($conexion);      break;
    case 'multijugador':    accionCambiarMultijugador($conexion); break;
    case 'confirmarBorrar': accionConfirmarBorrar($conexion); break;
    case 'borrar':          accionBorrar($conexion);          break;

    default:                accionError404();
}
