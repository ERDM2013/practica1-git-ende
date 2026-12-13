<?php
// =============================================================
//  modelo.php  ->  MODELO (sin clases: sólo funciones)
// -------------------------------------------------------------
//  Las mismas consultas que la clase Libro, pero:
//    - no hay setFetchMode(FETCH_CLASS): usamos FETCH_ASSOC (el
//      de por defecto en conexion.php), así cada fila es un array
//      ['id' => 1, 'titulo' => '...', 'genero' => 'Novela', ...]
// =============================================================

// ---------------- LIBROS ----------------

// Listado con filtros opcionales (búsqueda, género) y orden
function buscarLibros(PDO $conexion, string $texto, int $generoId, string $orden): array
{
    $sql = "SELECT l.*, g.nombre AS genero
            FROM libros l
            JOIN generos g ON l.genero_id = g.id
            WHERE 1 = 1";          // truco: así todos los filtros empiezan por AND
    $parametros = [];

    if ($texto !== '') {
        $sql .= " AND (l.titulo LIKE :texto1 OR l.autor LIKE :texto2)";
        $parametros[':texto1'] = "%$texto%";
        $parametros[':texto2'] = "%$texto%";
    }

    if ($generoId > 0) {
        $sql .= " AND l.genero_id = :genero";
        $parametros[':genero'] = $generoId;
    }

    // ORDER BY no admite parámetros -> LISTA BLANCA de columnas permitidas
    $ordenesPermitidos = ['titulo' => 'l.titulo', 'autor' => 'l.autor',
                          'anio' => 'l.anio DESC', 'precio' => 'l.precio'];
    $sql .= " ORDER BY " . ($ordenesPermitidos[$orden] ?? 'l.titulo');

    $consulta = $conexion->prepare($sql);
    $consulta->execute($parametros);
    return $consulta->fetchAll();          // array de arrays
}

// Un libro por id (array) o null si no existe
function obtenerLibro(PDO $conexion, int $id): ?array
{
    $sql = "SELECT l.*, g.nombre AS genero
            FROM libros l JOIN generos g ON l.genero_id = g.id
            WHERE l.id = :id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([':id' => $id]);
    $libro = $consulta->fetch();          // false si no hay fila
    return $libro === false ? null : $libro;
}

// ¿Existe ya otro libro con ese título? ($exceptoId = el que se edita)
function existeTitulo(PDO $conexion, string $titulo, int $exceptoId): bool
{
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM libros WHERE titulo = :titulo AND id <> :id");
    $consulta->execute([':titulo' => $titulo, ':id' => $exceptoId]);
    return $consulta->fetchColumn() > 0;
}

function insertarLibro(PDO $conexion, array $datos): int
{
    $sql = "INSERT INTO libros (titulo, autor, anio, precio, genero_id, prestado)
            VALUES (:titulo, :autor, :anio, :precio, :genero_id, :prestado)";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ':titulo'    => $datos['titulo'],
        ':autor'     => $datos['autor'],
        ':anio'      => $datos['anio'],
        ':precio'    => $datos['precio'],
        ':genero_id' => $datos['genero_id'],
        ':prestado'  => $datos['prestado'] ? 1 : 0,
    ]);
    return (int) $conexion->lastInsertId();
}

function actualizarLibro(PDO $conexion, int $id, array $datos): void
{
    $sql = "UPDATE libros
            SET titulo = :titulo, autor = :autor, anio = :anio, precio = :precio,
                genero_id = :genero_id, prestado = :prestado
            WHERE id = :id";
    $consulta = $conexion->prepare($sql);
    $consulta->execute([
        ':titulo'    => $datos['titulo'],
        ':autor'     => $datos['autor'],
        ':anio'      => $datos['anio'],
        ':precio'    => $datos['precio'],
        ':genero_id' => $datos['genero_id'],
        ':prestado'  => $datos['prestado'] ? 1 : 0,
        ':id'        => $id,
    ]);
}

function cambiarPrestado(PDO $conexion, int $id): void
{
    $consulta = $conexion->prepare("UPDATE libros SET prestado = NOT prestado WHERE id = :id");
    $consulta->execute([':id' => $id]);
}

function borrarLibro(PDO $conexion, int $id): void
{
    $consulta = $conexion->prepare("DELETE FROM libros WHERE id = :id");
    $consulta->execute([':id' => $id]);
}

// ---------------- GÉNEROS ----------------

function obtenerGeneros(PDO $conexion): array
{
    return $conexion->query("SELECT id, nombre FROM generos ORDER BY nombre")->fetchAll();
}

function existeGenero(PDO $conexion, int $id): bool
{
    $consulta = $conexion->prepare("SELECT COUNT(*) FROM generos WHERE id = :id");
    $consulta->execute([':id' => $id]);
    return $consulta->fetchColumn() > 0;
}

// ---------------- USUARIOS ----------------

// true si el usuario existe y la contraseña coincide con el hash
function comprobarUsuario(PDO $conexion, string $usuario, string $password): bool
{
    $consulta = $conexion->prepare("SELECT password FROM usuarios WHERE usuario = :usuario");
    $consulta->execute([':usuario' => $usuario]);
    $fila = $consulta->fetch();
    return $fila !== false && password_verify($password, $fila['password']);
}
