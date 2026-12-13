<?php
// =============================================================
//  Genero.php  ->  MODELO de la tabla generos
//  Sólo hace falta para rellenar los <select>, así que devuelve
//  arrays asociativos (FETCH_ASSOC) en vez de objetos.
// =============================================================

class Genero
{
    // [ ['id' => 1, 'nombre' => 'Novela'], ['id' => 2, ...], ... ]
    public static function todos(PDO $conexion): array
    {
        return $conexion->query("SELECT id, nombre FROM generos ORDER BY nombre")->fetchAll();
    }

    // Para validar que el género que llega del formulario existe de verdad
    public static function existe(PDO $conexion, int $id): bool
    {
        $consulta = $conexion->prepare("SELECT COUNT(*) FROM generos WHERE id = :id");
        $consulta->execute([':id' => $id]);
        return $consulta->fetchColumn() > 0;
    }
}
