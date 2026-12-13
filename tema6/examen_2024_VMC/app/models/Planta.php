<?php
// =============================================================
//  Planta.php  ->  MODELO
// -------------------------------------------------------------
//  Representa una planta (una fila de la tabla "plantas") y
//  contiene TODAS las consultas SQL sobre esa tabla.
//  No sabe nada de $_GET, $_POST ni de HTML.
// =============================================================

class Planta
{
    // Los nombres coinciden con las columnas de la tabla:
    // así PDO::FETCH_CLASS puede rellenarlos solo.
    private int $id;
    private string $nombre, $pais, $familia, $color_flor, $descubridor;
    private bool $peligro;

    // ---------- Getters ----------
    public function getId(): int           { return $this->id; }
    public function getNombre(): string    { return $this->nombre; }
    public function getPais(): string      { return $this->pais; }
    public function getFamilia(): string   { return $this->familia; }
    public function getColorFlor(): string { return $this->color_flor; }
    public function getDescubridor(): string { return $this->descubridor; }
    public function getPeligro(): bool     { return $this->peligro; }

    // ---------- Consultas (métodos estáticos) ----------

    // Devuelve un array de objetos Planta con TODAS las plantas
    public static function todas(PDO $conexion): array
    {
        $consulta = $conexion->prepare("SELECT * FROM plantas ORDER BY pais");
        $consulta->setFetchMode(PDO::FETCH_CLASS, Planta::class);
        $consulta->execute();
        return $consulta->fetchAll();
    }

    // Devuelve sólo las plantas en peligro de extinción
    public static function enPeligro(PDO $conexion): array
    {
        $consulta = $conexion->prepare("SELECT * FROM plantas WHERE peligro = TRUE ORDER BY pais");
        $consulta->setFetchMode(PDO::FETCH_CLASS, Planta::class);
        $consulta->execute();
        return $consulta->fetchAll();
    }

    // Cambia el campo peligro de una planta (true / false)
    public static function cambiarPeligro(PDO $conexion, int $id, bool $peligro): void
    {
        $consulta = $conexion->prepare("UPDATE plantas SET peligro = :peligro WHERE id = :id");
        $consulta->execute([":id" => $id, ":peligro" => $peligro ? 1 : 0]);
    }

    // Borra una planta por su id
    public static function eliminar(PDO $conexion, int $id): void
    {
        $consulta = $conexion->prepare("DELETE FROM plantas WHERE id = :id");
        $consulta->execute([":id" => $id]);
    }

    // Inserta una planta nueva
    public static function insertar(PDO $conexion, string $nombre, string $pais, string $familia,
                                    string $color, bool $peligro, string $descubridor): void
    {
        $sql = "INSERT INTO plantas (nombre, pais, familia, color_flor, peligro, descubridor)
                VALUES (:nombre, :pais, :familia, :color_flor, :peligro, :descubridor)";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([
            ":nombre"      => $nombre,
            ":pais"        => $pais,
            ":familia"     => $familia,
            ":color_flor"  => $color,
            ":peligro"     => $peligro ? 1 : 0,
            ":descubridor" => $descubridor
        ]);
    }
}
