<?php
// =============================================================
//  Plataforma.php  ->  MODELO de plataformas (sólo para los <select>)
//  Devuelve arrays asociativos: ['id' => 1, 'nombre' => 'PC']
// =============================================================

class Plataforma
{
    public static function todas(PDO $conexion): array
    {
        return $conexion->query("SELECT id, nombre FROM plataformas ORDER BY nombre")->fetchAll();
    }

    public static function existe(PDO $conexion, int $id): bool
    {
        $consulta = $conexion->prepare("SELECT COUNT(*) FROM plataformas WHERE id = :id");
        $consulta->execute([':id' => $id]);
        return $consulta->fetchColumn() > 0;
    }
}
