<?php
// =============================================================
//  controlador.php  ->  CONTROLADOR (sin clases: funciones)
// -------------------------------------------------------------
//  Lo mismo que LibroController + LoginController, pero:
//    - en vez de $this->conexion, cada función RECIBE $conexion
//    - en vez de $libro->getTitulo(), usamos $libro['titulo']
// =============================================================

// =========================================================
//  LISTADO con filtros
// =========================================================
function accionListar(PDO $conexion): void
{
    $buscar   = trim($_GET['buscar'] ?? '');
    $generoId = (int) ($_GET['genero'] ?? 0);
    $orden    = $_GET['orden'] ?? 'titulo';

    $libros  = buscarLibros($conexion, $buscar, $generoId, $orden);
    $generos = obtenerGeneros($conexion);

    $numPrestados = 0;
    foreach ($libros as $libro) {
        if ($libro['prestado']) {
            $numPrestados++;
        }
    }

    $titulo = "Listado de libros";
    require "templates/libros/listado.php";
}

// =========================================================
//  DETALLE
// =========================================================
function accionVer(PDO $conexion): void
{
    $libro = libroDeLaUrl($conexion);
    $titulo = $libro['titulo'];
    require "templates/libros/ver.php";
}

// =========================================================
//  CREAR / GUARDAR
// =========================================================
function accionCrear(PDO $conexion): void
{
    exigirLogin();
    $datos = ['titulo' => '', 'autor' => '', 'anio' => '', 'precio' => '', 'genero_id' => 0, 'prestado' => false];
    mostrarFormulario($conexion, $datos, [], "index.php?accion=guardar", "Nuevo libro");
}

function accionGuardar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();

    $datos   = leerFormulario();
    $errores = validarLibro($conexion, $datos, 0);

    if (count($errores) > 0) {
        mostrarFormulario($conexion, $datos, $errores, "index.php?accion=guardar", "Nuevo libro");
        return;
    }

    $nuevoId = insertarLibro($conexion, $datos);
    $_SESSION['mensaje'] = "Libro \"{$datos['titulo']}\" añadido (id $nuevoId).";
    redirigir("index.php");
}

// =========================================================
//  EDITAR / ACTUALIZAR
// =========================================================
function accionEditar(PDO $conexion): void
{
    exigirLogin();
    $libro = libroDeLaUrl($conexion);
    // $libro ya es un array con las mismas claves que usa el formulario:
    // no hace falta copiarlo campo a campo como en la versión con clases
    mostrarFormulario($conexion, $libro, [], "index.php?accion=actualizar&id=" . $libro['id'], "Editar libro");
}

function accionActualizar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();
    $libro = libroDeLaUrl($conexion);

    $datos   = leerFormulario();
    $errores = validarLibro($conexion, $datos, $libro['id']);

    if (count($errores) > 0) {
        mostrarFormulario($conexion, $datos, $errores, "index.php?accion=actualizar&id=" . $libro['id'], "Editar libro");
        return;
    }

    actualizarLibro($conexion, $libro['id'], $datos);
    $_SESSION['mensaje'] = "Libro \"{$datos['titulo']}\" actualizado.";
    redirigir("index.php?accion=ver&id=" . $libro['id']);
}

// =========================================================
//  PRESTAR / DEVOLVER
// =========================================================
function accionCambiarPrestado(PDO $conexion): void
{
    exigirLogin();
    $libro = libroDeLaUrl($conexion);
    cambiarPrestado($conexion, $libro['id']);

    // $libro tiene el estado de ANTES del cambio
    $_SESSION['mensaje'] = $libro['prestado']
        ? "\"{$libro['titulo']}\" ha sido devuelto."
        : "\"{$libro['titulo']}\" ha sido prestado.";
    redirigir("index.php");
}

// =========================================================
//  BORRAR (confirmación GET + borrado POST)
// =========================================================
function accionConfirmarBorrar(PDO $conexion): void
{
    exigirLogin();
    $libro  = libroDeLaUrl($conexion);
    $titulo = "Borrar libro";
    require "templates/libros/confirmar_borrar.php";
}

function accionBorrar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();
    $libro = libroDeLaUrl($conexion);
    borrarLibro($conexion, $libro['id']);
    $_SESSION['mensaje'] = "Libro \"{$libro['titulo']}\" borrado.";
    redirigir("index.php");
}

// =========================================================
//  LOGIN
// =========================================================
function accionLoginFormulario(): void
{
    $error = '';
    $usuario = '';
    $titulo = "Iniciar sesión";
    require "templates/login.php";
}

function accionEntrar(PDO $conexion): void
{
    exigirPost();
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';

    if (comprobarUsuario($conexion, $usuario, $password)) {
        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['mensaje'] = "Hola, $usuario.";
        redirigir("index.php");
    }

    $error = "Usuario o contraseña incorrectos.";
    $titulo = "Iniciar sesión";
    require "templates/login.php";
}

function accionSalir(): void
{
    $_SESSION = [];                                            // 1. vaciar
    $p = session_get_cookie_params();                          // 2. borrar cookie
    setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    session_destroy();                                         // 3. destruir
    redirigir("index.php");
}

// =========================================================
//  404
// =========================================================
function accionError404(): void
{
    http_response_code(404);
    $titulo = "Página no encontrada";
    require "templates/404.php";
}

// =============================================================
//  FUNCIONES DE AYUDA
// =============================================================

function leerFormulario(): array
{
    return [
        'titulo'    => trim($_POST['titulo'] ?? ''),
        'autor'     => trim($_POST['autor'] ?? ''),
        'anio'      => trim($_POST['anio'] ?? ''),
        'precio'    => str_replace(',', '.', trim($_POST['precio'] ?? '')),
        'genero_id' => (int) ($_POST['genero_id'] ?? 0),
        'prestado'  => isset($_POST['prestado']),
    ];
}

function validarLibro(PDO $conexion, array $datos, int $idEditando): array
{
    $errores = [];

    if ($datos['titulo'] === '') {
        $errores['titulo'] = "El título es obligatorio.";
    } elseif (strlen($datos['titulo']) > 100) {
        $errores['titulo'] = "El título no puede pasar de 100 caracteres.";
    } elseif (existeTitulo($conexion, $datos['titulo'], $idEditando)) {
        $errores['titulo'] = "Ya existe un libro con ese título.";
    }

    if ($datos['autor'] === '') {
        $errores['autor'] = "El autor es obligatorio.";
    } elseif (!preg_match('/^[\p{L} .\-]+$/u', $datos['autor'])) {
        $errores['autor'] = "El autor sólo puede tener letras, espacios, puntos y guiones.";
    }

    $anioActual = (int) date('Y');
    $anio = filter_var($datos['anio'], FILTER_VALIDATE_INT,
                       ['options' => ['min_range' => 1000, 'max_range' => $anioActual]]);
    if ($anio === false) {
        $errores['anio'] = "El año debe ser un número entre 1000 y $anioActual.";
    }

    $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
    if ($precio === false || $precio <= 0) {
        $errores['precio'] = "El precio debe ser un número mayor que 0.";
    }

    if (!existeGenero($conexion, $datos['genero_id'])) {
        $errores['genero_id'] = "Elige un género.";
    }

    return $errores;
}

// Carga el formulario (lo usan crear, guardar, editar y actualizar)
function mostrarFormulario(PDO $conexion, array $datos, array $errores, string $accionFormulario, string $titulo): void
{
    $generos = obtenerGeneros($conexion);
    require "templates/libros/formulario.php";
}

// ?id= -> libro (array). Si no existe -> 404
function libroDeLaUrl(PDO $conexion): array
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    $libro = ($id === false) ? null : obtenerLibro($conexion, $id);
    if ($libro === null) {
        accionError404();
        exit;
    }
    return $libro;
}

function exigirLogin(): void
{
    if (!isset($_SESSION['usuario'])) {
        $_SESSION['mensaje'] = "Tienes que iniciar sesión para hacer eso.";
        redirigir("index.php?accion=login");
    }
}

function exigirPost(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        redirigir("index.php");
    }
}

function redirigir(string $url): void
{
    header("Location: $url", true, 303);
    exit;
}
