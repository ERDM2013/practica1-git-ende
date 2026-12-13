<?php
// =============================================================
//  Libro.php  ->  MODELO
// -------------------------------------------------------------
//  - Representa UNA fila de la tabla libros (objeto con getters).
//  - Tiene métodos ESTÁTICOS con todas las consultas de la tabla.
//  - No usa $_GET, $_POST, $_SESSION ni pinta HTML.
//
//  OJO con PDO::FETCH_CLASS: rellena las propiedades que se llaman
//  IGUAL que las columnas del SELECT. Por eso no hay constructor
//  con parámetros (PDO lo llamaría sin argumentos y fallaría).
// =============================================================

class Libro
{
    private int $id;
    private string $titulo;
    private string $autor;
    private int $anio;
    private float $precio;
    private int $genero_id;
    private bool $prestado;
    private string $genero = '';   // NO es columna de libros: viene del JOIN con generos (g.nombre AS genero)

    // ---------------- Getters ----------------
    public function getId(): int          { return $this->id; }
    public function getTitulo(): string   { return $this->titulo; }
    public function getAutor(): string    { return $this->autor; }
    public function getAnio(): int        { return $this->anio; }
    public function getPrecio(): float    { return $this->precio; }
    public function getGeneroId(): int    { return $this->genero_id; }
    public function getPrestado(): bool   { return $this->prestado; }
    public function getGenero(): string   { return $this->genero; }

    // Un método "de presentación" sencillo: precio con 2 decimales y €
    public function getPrecioFormateado(): string
    {
        return number_format($this->precio, 2, ',', '.') . " €";
    }

    // =========================================================
    //  CONSULTAS
    // =========================================================

    // Listado con FILTROS opcionales (búsqueda, género) y ORDEN.
    // La SQL se construye por partes: sólo añadimos el WHERE si hace falta.
    public static function buscar(PDO $conexion, string $texto, int $generoId, string $orden): array
    {
        $sql = "SELECT l.*, g.nombre AS genero
                FROM libros l
                JOIN generos g ON l.genero_id = g.id
                WHERE 1 = 1";          // truco: así todos los filtros empiezan por AND
        $parametros = [];

        if ($texto !== '') {
            // Busca en título O en autor. Los % van en el VALOR, no en la SQL
            $sql .= " AND (l.titulo LIKE :texto1 OR l.autor LIKE :texto2)";
            $parametros[':texto1'] = "%$texto%";
            $parametros[':texto2'] = "%$texto%";
        }

        if ($generoId > 0) {
            $sql .= " AND l.genero_id = :genero";
            $parametros[':genero'] = $generoId;
        }

        // ORDER BY no admite parámetros (:orden). Por eso usamos una
        // LISTA BLANCA: sólo dejamos columnas que nosotros conocemos.
        $ordenesPermitidos = ['titulo' => 'l.titulo', 'autor' => 'l.autor',
                              'anio' => 'l.anio DESC', 'precio' => 'l.precio'];
        $sql .= " ORDER BY " . ($ordenesPermitidos[$orden] ?? 'l.titulo');

        $consulta = $conexion->prepare($sql);
        $consulta->setFetchMode(PDO::FETCH_CLASS, Libro::class);
        $consulta->execute($parametros);
        return $consulta->fetchAll();
    }

    // Un solo libro por id. Devuelve el objeto Libro o null si no existe
    public static function buscarPorId(PDO $conexion, int $id): ?Libro
    {
        $sql = "SELECT l.*, g.nombre AS genero
                FROM libros l JOIN generos g ON l.genero_id = g.id
                WHERE l.id = :id";
        $consulta = $conexion->prepare($sql);
        $consulta->setFetchMode(PDO::FETCH_CLASS, Libro::class);
        $consulta->execute([':id' => $id]);
        $libro = $consulta->fetch();          // fetch() devuelve false si no hay fila
        return $libro === false ? null : $libro;
    }

    // ¿Existe ya otro libro con ese título? (para validar que no se repita)
    // $exceptoId sirve al EDITAR: el propio libro no cuenta como repetido.
    public static function existeTitulo(PDO $conexion, string $titulo, int $exceptoId = 0): bool
    {
        $consulta = $conexion->prepare("SELECT COUNT(*) FROM libros WHERE titulo = :titulo AND id <> :id");
        $consulta->execute([':titulo' => $titulo, ':id' => $exceptoId]);
        return $consulta->fetchColumn() > 0;  // fetchColumn() devuelve el primer valor de la fila
    }

    // INSERT. $datos es el array ya validado que prepara el controlador
    public static function insertar(PDO $conexion, array $datos): int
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
            ':prestado'  => $datos['prestado'] ? 1 : 0,   // BOOLEAN en MySQL = 1 / 0
        ]);
        return (int) $conexion->lastInsertId();          // id del libro recién creado
    }

    // UPDATE de todos los campos
    public static function actualizar(PDO $conexion, int $id, array $datos): void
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

    // UPDATE de un solo campo: invierte prestado (NOT prestado lo hace MySQL)
    public static function cambiarPrestado(PDO $conexion, int $id): void
    {
        $consulta = $conexion->prepare("UPDATE libros SET prestado = NOT prestado WHERE id = :id");
        $consulta->execute([':id' => $id]);
    }

    // DELETE
    public static function borrar(PDO $conexion, int $id): void
    {
        $consulta = $conexion->prepare("DELETE FROM libros WHERE id = :id");
        $consulta->execute([':id' => $id]);
    }
}
