<?php
// =============================================================
//  Usuario.php  ->  MODELO de la tabla usuarios (login)
// =============================================================

class Usuario
{
    // Devuelve true si el usuario existe Y la contraseña es correcta.
    // En la BD la contraseña está cifrada con password_hash(),
    // por eso se compara con password_verify() y NUNCA con ==
    public static function comprobar(PDO $conexion, string $usuario, string $password): bool
    {
        $consulta = $conexion->prepare("SELECT password FROM usuarios WHERE usuario = :usuario");
        $consulta->execute([':usuario' => $usuario]);
        $fila = $consulta->fetch();            // array o false si no existe

        if ($fila === false) {
            return false;                      // no existe ese usuario
        }
        return password_verify($password, $fila['password']);
    }
}
