<?php
// =============================================================
//  Juego.php  ->  MODELO (con clase)
// -------------------------------------------------------------
//  - Un objeto Juego = una fila de la tabla juegos.
//  - Los métodos ESTÁTICOS hacen las consultas.
//  - PDO::FETCH_CLASS rellena las propiedades que se llaman igual
//    que las columnas -> NO pongas constructor con parámetros.
// =============================================================

class Juego
{
    private int $id;
    private string $titulo;
    private int $plataforma_id;
    private string $fecha_lanzamiento;   // MySQL la devuelve como texto 'AAAA-MM-DD'
    private float $precio;
    private int $pegi;
    private bool $multijugador;
    private string $plataforma = '';     // viene del JOIN (p.nombre AS plataforma)

    // ---------------- Getters ----------------
    public function getId(): int                  { return $this->id; }
    public function getTitulo(): string           { return $this->titulo; }
    public function getPlataformaId(): int        { return $this->plataforma_id; }
    public function getFechaLanzamiento(): string { return $this->fecha_lanzamiento; }
    public function getPrecio(): float            { return $this->precio; }
    public function getPegi(): int                { return $this->pegi; }
    public function getMultijugador(): bool       { return $this->multijugador; }
    public function getPlataforma(): string       { return $this->plataforma; }

    // ------- Métodos "de presentación" (lo que en la versión sin clases se hacía en la vista) -------

    // 2023-05-12  ->  12/05/2023
    public function getFechaFormateada(): string
    {
        return date('d/m/Y', strtotime($this->fecha_lanzamiento));
    }

    // 0 -> "Gratis",  59.99 -> "59,99 €"
    public function getPrecioTexto(): string
    {
        if ($this->precio == 0) {
            return "Gratis";
        }
        return number_format($this->precio, 2, ',', '.') . " €";
    }

    // =========================================================
    //  CONSULTAS
    // =========================================================

    // Construye el WHERE según los filtros. Es PRIVATE: sólo la usan
    // los métodos de esta clase. Devuelve [textoSql, parametros].
    private static function construirFiltros(array $filtros): array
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

    // Una PÁGINA de juegos (LIMIT / OFFSET)
    public static function pagina(PDO $conexion, array $filtros, int $pagina, int $porPagina): array
    {
        [$where, $parametros] = self::construirFiltros($filtros);   // self:: = esta misma clase

        $sql = "SELECT j.*, p.nombre AS plataforma
                FROM juegos j JOIN plataformas p ON j.plataforma_id = p.id"
             . $where
             . " ORDER BY j.fecha_lanzamiento DESC LIMIT :limite OFFSET :desde";

        $parametros[':limite'] = $porPagina;
        $parametros[':desde']  = ($pagina - 1) * $porPagina;   // pág. 1 -> 0, pág. 2 -> 5...

        $consulta = $conexion->prepare($sql);
        $consulta->setFetchMode(PDO::FETCH_CLASS, Juego::class);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    // Todos los que cumplen los filtros (para el CSV)
    public static function todos(PDO $conexion, array $filtros): array
    {
        [$where, $parametros] = self::construirFiltros($filtros);
        $sql = "SELECT j.*, p.nombre AS plataforma
                FROM juegos j JOIN plataformas p ON j.plataforma_id = p.id"
             . $where . " ORDER BY j.fecha_lanzamiento DESC";
        $consulta = $conexion->prepare($sql);
        $consulta->setFetchMode(PDO::FETCH_CLASS, Juego::class);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    // Cuántos cumplen los filtros (para calcular las páginas)
    public static function contar(PDO $conexion, array $filtros): int
    {
        [$where, $parametros] = self::construirFiltros($filtros);
        $consulta = $conexion->prepare("SELECT COUNT(*) FROM juegos j" . $where);
        $consulta->execute($parametros);
        return (int) $consulta->fetchColumn();
    }

    // Un juego (objeto) o null
    public static function buscarPorId(PDO $conexion, int $id): ?Juego
    {
        $sql = "SELECT j.*, p.nombre AS plataforma
                FROM juegos j JOIN plataformas p ON j.plataforma_id = p.id
                WHERE j.id = :id";
        $consulta = $conexion->prepare($sql);
        $consulta->setFetchMode(PDO::FETCH_CLASS, Juego::class);
        $consulta->execute([':id' => $id]);
        $juego = $consulta->fetch();
        return $juego === false ? null : $juego;
    }

    // ¿Ya hay un juego con ese título en esa plataforma? (sin contar el que se edita)
    public static function existe(PDO $conexion, string $titulo, int $plataformaId, int $exceptoId): bool
    {
        $sql = "SELECT COUNT(*) FROM juegos
                WHERE titulo = :titulo AND plataforma_id = :plataforma AND id <> :id";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([':titulo' => $titulo, ':plataforma' => $plataformaId, ':id' => $exceptoId]);
        return $consulta->fetchColumn() > 0;
    }

    public static function insertar(PDO $conexion, array $datos): void
    {
        $sql = "INSERT INTO juegos (titulo, plataforma_id, fecha_lanzamiento, precio, pegi, multijugador)
                VALUES (:titulo, :plataforma_id, :fecha, :precio, :pegi, :multi)";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ':titulo'        => $datos['titulo'],
            ':plataforma_id' => $datos['plataforma_id'],
            ':fecha'         => $datos['fecha_lanzamiento'],
            ':precio'        => $datos['precio'],
            ':pegi'          => $datos['pegi'],
            ':multi'         => $datos['multijugador'] ? 1 : 0,
        ]);
    }

    public static function actualizar(PDO $conexion, int $id, array $datos): void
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

    public static function cambiarMultijugador(PDO $conexion, int $id): void
    {
        $consulta = $conexion->prepare("UPDATE juegos SET multijugador = NOT multijugador WHERE id = :id");
        $consulta->execute([':id' => $id]);
    }

    public static function borrar(PDO $conexion, int $id): void
    {
        $consulta = $conexion->prepare("DELETE FROM juegos WHERE id = :id");
        $consulta->execute([':id' => $id]);
    }
}
