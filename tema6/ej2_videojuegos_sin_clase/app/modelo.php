<?php
// =============================================================
//  modelo.php  ->  MODELO (sin clases: sólo funciones)
// -------------------------------------------------------------
//  - Cada función recibe $conexion y hace UNA consulta.
//  - Devuelven arrays asociativos: $juego['titulo'], $juego['precio']...
//  - Nada de $_GET, $_POST, $_SESSION ni HTML aquí.
// =============================================================

// -------------------------------------------------------------
//  Construye la parte WHERE según los filtros.
//  La usan obtenerJuegos() y contarJuegos() para no repetirla.
//  Devuelve un array con dos cosas: [textoSql, parametros]
// -------------------------------------------------------------
function construirFiltros(array $filtros): array
{
    $where = " WHERE 1 = 1";
    $parametros = [];

    if ($filtros['buscar'] !== '') {
        $where .= " AND j.titulo LIKE :buscar";
        $parametros[':buscar'] = "%" . $filtros['buscar'] . "%";
    }
    if ($filtros['plataforma'] > 0) {
        $where .= " AND j.plataforma_id = :plataforma";
        $parametros[':plataforma'] = $filtros['plataforma'];
    }
    if ($filtros['precioMax'] !== '') {
        $where .= " AND j.precio <= :precioMax";
        $parametros[':precioMax'] = $filtros['precioMax'];
    }
    if ($filtros['soloMulti']) {
        $where .= " AND j.multijugador = TRUE";
    }

    return [$where, $parametros];
}

// Una PÁGINA de juegos que cumplen los filtros (LIMIT y OFFSET)
function obtenerJuegos(PDO $conexion, array $filtros, int $pagina, int $porPagina): array
{
    [$where, $parametros] = construirFiltros($filtros);   // "desempaqueta" el array en 2 variables

    $sql = "SELECT j.*, p.nombre AS plataforma
            FROM juegos j
            JOIN plataformas p ON j.plataforma_id = p.id"
         . $where
         . " ORDER BY j.fecha_lanzamiento DESC"
         . " LIMIT :limite OFFSET :desde";

    // Página 1 -> desde 0, página 2 -> desde 5, página 3 -> desde 10...
    $parametros[':limite'] = $porPagina;
    $parametros[':desde']  = ($pagina - 1) * $porPagina;

    $consulta = $conexion->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

// TODOS los juegos que cumplen los filtros (para el CSV, sin paginar)
function obtenerTodosLosJuegos(PDO $conexion, array $filtros): array
{
    [$where, $parametros] = construirFiltros($filtros);
    $sql = "SELECT j.*, p.nombre AS plataforma
            FROM juegos j JOIN plataformas p ON j.plataforma_id = p.id"
         . $where . " ORDER BY j.fecha_lanzamiento DESC";
    $consulta = $conexion->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();
}

// Cuántos juegos cumplen los filtros (para saber cuántas páginas hay)
function contarJuegos(PDO $conexion, array $filtros): int
{
    [$where, $parametros] = construirFiltros($filtros);
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM juegos j" . $where);
    $consulta->execute($parametros);
    return (int) $consulta->fetchColumn();
}

// Un juego por id, o null si no existe
function obtenerJuego(PDO $conexion, int $id): ?array
{
    $sql = "SELECT j.*, p.nombre AS plataforma
            FROM juegos j JOIN plataformas p ON j.plataforma_id = p.id
            WHERE j.id = :id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([':id' => $id]);
    $juego = $consulta->fetch();
    return $juego === false ? null : $juego;
}

// Todas las plataformas para los <select>
function obtenerPlataformas(PDO $conexion): array
{
    return $conexion->query("SELECT id, nombre FROM plataformas ORDER BY nombre")->fetchAll();
}

function existePlataforma(PDO $conexion, int $id): bool
{
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM plataformas WHERE id = :id");
    $consulta->execute([':id' => $id]);
    return $consulta->fetchColumn() > 0;
}

// ¿Hay ya un juego con ese título EN ESA PLATAFORMA? (sin contar el que se edita)
function existeJuego(PDO $conexion, string $titulo, int $plataformaId, int $exceptoId): bool
{
    $sql = "SELECT COUNT(*) FROM juegos
            WHERE titulo = :titulo AND plataforma_id = :plataforma AND id <> :id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([':titulo' => $titulo, ':plataforma' => $plataformaId, ':id' => $exceptoId]);
    return $consulta->fetchColumn() > 0;
}

function insertarJuego(PDO $conexion, array $datos): void
{
    $sql = "INSERT INTO juegos (titulo, plataforma_id, fecha_lanzamiento, precio, pegi, multijugador)
            VALUES (:titulo, :plataforma_id, :fecha, :precio, :pegi, :multi)";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ':titulo'        => $datos['titulo'],
        ':plataforma_id' => $datos['plataforma_id'],
        ':fecha'         => $datos['fecha_lanzamiento'],   // formato 'AAAA-MM-DD'
        ':precio'        => $datos['precio'],
        ':pegi'          => $datos['pegi'],
        ':multi'         => $datos['multijugador'] ? 1 : 0,
    ]);
}

function actualizarJuego(PDO $conexion, int $id, array $datos): void
{
    $sql = "UPDATE juegos SET titulo = :titulo, plataforma_id = :plataforma_id,
                   fecha_lanzamiento = :fecha, precio = :precio, pegi = :pegi, multijugador = :multi
            WHERE id = :id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ':titulo'        => $datos['titulo'],
        ':plataforma_id' => $datos['plataforma_id'],
        ':fecha'         => $datos['fecha_lanzamiento'],
        ':precio'        => $datos['precio'],
        ':pegi'          => $datos['pegi'],
        ':multi'         => $datos['multijugador'] ? 1 : 0,
        ':id'            => $id,
    ]);
}

function cambiarMultijugador(PDO $conexion, int $id): void
{
    $consulta = $conexion->prepare("UPDATE juegos SET multijugador = NOT multijugador WHERE id = :id");
    $consulta->execute([':id' => $id]);
}

function borrarJuego(PDO $conexion, int $id): void
{
    $consulta = $conexion->prepare("DELETE FROM juegos WHERE id = :id");
    $consulta->execute([':id' => $id]);
}

// Login: true si usuario existe y la contraseña coincide con el hash
function comprobarUsuario(PDO $conexion, string $usuario, string $password): bool
{
    $consulta = $conexion->prepare("SELECT password FROM usuarios WHERE usuario = :usuario");
    $consulta->execute([':usuario' => $usuario]);
    $fila = $consulta->fetch();
    return $fila !== false && password_verify($password, $fila['password']);
}
