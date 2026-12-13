<?php
// =============================================================
//  controlador.php  ->  CONTROLADOR (sin clases: funciones)
// -------------------------------------------------------------
//  Cada función accionXxx() = una acción del router.
//  Mismo patrón que siempre:
//    1. comprobar login (si es privada)
//    2. leer y validar $_GET / $_POST
//    3. llamar a funciones del modelo
//    4. require de una vista  o  redirigir()
// =============================================================

const JUEGOS_POR_PAGINA = 5;
const PEGI_VALIDOS = [3, 7, 12, 16, 18];

// =========================================================
//  LISTADO con filtros y PAGINACIÓN
//  index.php?accion=listar&buscar=&plataforma=&precioMax=&multi=1&pagina=2
// =========================================================
function accionListar(PDO $conexion): void
{
    $filtros = leerFiltros();

    // --- Paginación ---
    $total = contarJuegos($conexion, $filtros);
    $totalPaginas = max(1, (int) ceil($total / JUEGOS_POR_PAGINA));   // al menos 1 página
    $pagina = (int) ($_GET['pagina'] ?? 1);
    if ($pagina < 1) {
        $pagina = 1;
    }
    if ($pagina > $totalPaginas) {
        $pagina = $totalPaginas;
    }

    $juegos = obtenerJuegos($conexion, $filtros, $pagina, JUEGOS_POR_PAGINA);
    $plataformas = obtenerPlataformas($conexion);

    // Los enlaces de paginación y el CSV deben CONSERVAR los filtros.
    // http_build_query convierte un array en "buscar=..&plataforma=..":
    $queryFiltros = http_build_query([
        'buscar'     => $filtros['buscar'],
        'plataforma' => $filtros['plataforma'],
        'precioMax'  => $filtros['precioMax'],
        'multi'      => $filtros['soloMulti'] ? 1 : 0,
    ]);

    $titulo = "Videojuegos";
    require "templates/juegos/listado.php";
}

// =========================================================
//  DESCARGAR CSV del listado filtrado   index.php?accion=csv&...
//  (cabeceras HTTP: el navegador lo descarga en vez de mostrarlo)
// =========================================================
function accionDescargarCsv(PDO $conexion): void
{
    $juegos = obtenerTodosLosJuegos($conexion, leerFiltros());

    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="videojuegos.csv"');

    $salida = fopen('php://output', 'w');           // "fichero" que escribe directamente en la respuesta
    fwrite($salida, "\xEF\xBB\xBF");                 // BOM: para que Excel lea bien las tildes
    fputcsv($salida, ['Título', 'Plataforma', 'Lanzamiento', 'Precio', 'PEGI', 'Multijugador'], ';');
    foreach ($juegos as $j) {
        fputcsv($salida, [$j['titulo'], $j['plataforma'], $j['fecha_lanzamiento'],
                          $j['precio'], $j['pegi'], $j['multijugador'] ? 'Sí' : 'No'], ';');
    }
    fclose($salida);
    exit;   // nada de HTML después
}

// =========================================================
//  DETALLE
// =========================================================
function accionVer(PDO $conexion): void
{
    $juego = juegoDeLaUrl($conexion);
    $titulo = $juego['titulo'];
    require "templates/juegos/ver.php";
}

// =========================================================
//  CREAR / GUARDAR
// =========================================================
function accionCrear(PDO $conexion): void
{
    exigirLogin();
    $datos = ['titulo' => '', 'plataforma_id' => 0, 'fecha_lanzamiento' => '',
              'precio' => '', 'pegi' => 0, 'multijugador' => false];
    mostrarFormulario($conexion, $datos, [], "index.php?accion=guardar", "Nuevo videojuego");
}

function accionGuardar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();

    $datos   = leerFormulario();
    $errores = validarJuego($conexion, $datos, 0);

    if (count($errores) > 0) {
        mostrarFormulario($conexion, $datos, $errores, "index.php?accion=guardar", "Nuevo videojuego");
        return;
    }

    insertarJuego($conexion, $datos);
    $_SESSION['mensaje'] = "Juego \"{$datos['titulo']}\" añadido.";
    redirigir("index.php");
}

// =========================================================
//  EDITAR / ACTUALIZAR
// =========================================================
function accionEditar(PDO $conexion): void
{
    exigirLogin();
    $juego = juegoDeLaUrl($conexion);
    // $juego ya es un array con las claves de las columnas -> vale tal cual como $datos
    mostrarFormulario($conexion, $juego, [], "index.php?accion=actualizar&id=" . $juego['id'], "Editar videojuego");
}

function accionActualizar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();
    $juego = juegoDeLaUrl($conexion);

    $datos   = leerFormulario();
    $errores = validarJuego($conexion, $datos, $juego['id']);

    if (count($errores) > 0) {
        mostrarFormulario($conexion, $datos, $errores, "index.php?accion=actualizar&id=" . $juego['id'], "Editar videojuego");
        return;
    }

    actualizarJuego($conexion, $juego['id'], $datos);
    $_SESSION['mensaje'] = "Juego \"{$datos['titulo']}\" actualizado.";
    redirigir("index.php?accion=ver&id=" . $juego['id']);
}

// =========================================================
//  CAMBIAR multijugador (sí <-> no)
// =========================================================
function accionCambiarMultijugador(PDO $conexion): void
{
    exigirLogin();
    $juego = juegoDeLaUrl($conexion);
    cambiarMultijugador($conexion, $juego['id']);
    $_SESSION['mensaje'] = "Cambiado el modo multijugador de \"{$juego['titulo']}\".";
    redirigir("index.php");
}

// =========================================================
//  BORRAR (confirmación GET + borrado POST)
// =========================================================
function accionConfirmarBorrar(PDO $conexion): void
{
    exigirLogin();
    $juego = juegoDeLaUrl($conexion);
    $titulo = "Borrar videojuego";
    require "templates/juegos/confirmar_borrar.php";
}

function accionBorrar(PDO $conexion): void
{
    exigirLogin();
    exigirPost();
    $juego = juegoDeLaUrl($conexion);
    borrarJuego($conexion, $juego['id']);
    $_SESSION['mensaje'] = "Juego \"{$juego['titulo']}\" borrado.";
    redirigir("index.php");
}

// =========================================================
//  LOGIN con COOKIE "recordar usuario"
// =========================================================
function accionLoginFormulario(): void
{
    $error = '';
    // Si hay cookie, rellenamos el usuario y marcamos "recordarme"
    $usuario = $_COOKIE['recordar_usuario'] ?? '';
    $recordar = isset($_COOKIE['recordar_usuario']);
    $titulo = "Iniciar sesión";
    require "templates/login.php";
}

function accionEntrar(PDO $conexion): void
{
    exigirPost();
    $usuario  = trim($_POST['usuario'] ?? '');
    $password = $_POST['password'] ?? '';
    $recordar = isset($_POST['recordar']);

    if (!comprobarUsuario($conexion, $usuario, $password)) {
        $error = "Usuario o contraseña incorrectos.";
        $titulo = "Iniciar sesión";
        require "templates/login.php";
        return;
    }

    // COOKIE: se crea con setcookie(nombre, valor, caducidad). Antes de cualquier HTML.
    if ($recordar) {
        setcookie('recordar_usuario', $usuario, time() + 30 * 24 * 60 * 60);   // 30 días
    } else {
        setcookie('recordar_usuario', '', time() - 3600);                     // borrarla = caducada
    }

    session_regenerate_id(true);
    $_SESSION['usuario'] = $usuario;
    $_SESSION['mensaje'] = "Bienvenido/a, $usuario.";
    redirigir("index.php");
}

function accionSalir(): void
{
    // Cerrar sesión en 3 pasos (la cookie "recordar_usuario" NO se borra: es su función)
    $_SESSION = [];
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
    session_destroy();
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
//  FUNCIONES DE AYUDA (las usan varias acciones)
// =============================================================

// Filtros del listado (GET). Siempre devuelve las 4 claves.
function leerFiltros(): array
{
    $precioMax = trim($_GET['precioMax'] ?? '');
    // Si no es un número válido, lo ignoramos (como si estuviera vacío)
    if ($precioMax !== '' && filter_var($precioMax, FILTER_VALIDATE_FLOAT) === false) {
        $precioMax = '';
    }
    return [
        'buscar'     => trim($_GET['buscar'] ?? ''),
        'plataforma' => (int) ($_GET['plataforma'] ?? 0),
        'precioMax'  => $precioMax,
        'soloMulti'  => ($_GET['multi'] ?? '') === '1',
    ];
}

function leerFormulario(): array
{
    return [
        'titulo'            => trim($_POST['titulo'] ?? ''),
        'plataforma_id'     => (int) ($_POST['plataforma_id'] ?? 0),
        'fecha_lanzamiento' => trim($_POST['fecha_lanzamiento'] ?? ''),   // <input type="date"> manda AAAA-MM-DD
        'precio'            => str_replace(',', '.', trim($_POST['precio'] ?? '')),
        'pegi'              => (int) ($_POST['pegi'] ?? 0),               // radio: si no se marca, no llega
        'multijugador'      => isset($_POST['multijugador']),
    ];
}

function validarJuego(PDO $conexion, array $datos, int $idEditando): array
{
    $errores = [];

    if ($datos['titulo'] === '') {
        $errores['titulo'] = "El título es obligatorio.";
    } elseif (mb_strlen($datos['titulo']) < 2 || mb_strlen($datos['titulo']) > 100) {
        $errores['titulo'] = "El título debe tener entre 2 y 100 caracteres.";
    }

    if (!existePlataforma($conexion, $datos['plataforma_id'])) {
        $errores['plataforma_id'] = "Elige una plataforma.";
    } elseif (!isset($errores['titulo']) && existeJuego($conexion, $datos['titulo'], $datos['plataforma_id'], $idEditando)) {
        $errores['titulo'] = "Ese juego ya existe en esa plataforma.";
    }

    // Fecha: formato AAAA-MM-DD y que sea una fecha real (no 2023-02-31)
    $partes = explode('-', $datos['fecha_lanzamiento']);
    if (count($partes) !== 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
        $errores['fecha_lanzamiento'] = "Escribe una fecha válida.";
    } elseif ($datos['fecha_lanzamiento'] < '1970-01-01') {   // las fechas AAAA-MM-DD se pueden comparar como texto
        $errores['fecha_lanzamiento'] = "La fecha no puede ser anterior a 1970.";
    }

    // Precio: número >= 0 (puede ser gratis)
    $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
    if ($precio === false || $precio < 0 || $precio > 999) {
        $errores['precio'] = "El precio debe ser un número entre 0 y 999.";
    }

    // PEGI: tiene que ser uno de la lista
    if (!in_array($datos['pegi'], PEGI_VALIDOS)) {
        $errores['pegi'] = "Elige una clasificación PEGI.";
    }

    return $errores;
}

// Carga la vista del formulario (la usan crear, guardar, editar y actualizar)
function mostrarFormulario(PDO $conexion, array $datos, array $errores, string $accionFormulario, string $titulo): void
{
    $plataformas = obtenerPlataformas($conexion);
    $pegis = PEGI_VALIDOS;
    require "templates/juegos/formulario.php";
}

// ?id= de la URL -> juego (array). Si no existe -> 404
function juegoDeLaUrl(PDO $conexion): array
{
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
    $juego = ($id === false) ? null : obtenerJuego($conexion, $id);
    if ($juego === null) {
        accionError404();
        exit;
    }
    return $juego;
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
