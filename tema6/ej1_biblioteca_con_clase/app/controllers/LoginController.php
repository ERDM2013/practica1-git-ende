<?php
// =============================================================
//  LoginController.php  ->  CONTROLADOR del login
// =============================================================

class LoginController
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // GET index.php?accion=login -> muestra el formulario
    public function formulario(): void
    {
        $error = '';
        $usuario = '';
        $titulo = "Iniciar sesión";
        require "templates/login.php";
    }

    // POST index.php?accion=entrar -> comprueba y guarda en sesión
    public function entrar(): void
    {
        $usuario  = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';

        if (Usuario::comprobar($this->conexion, $usuario, $password)) {
            session_regenerate_id(true);           // buena práctica: nuevo id de sesión al entrar
            $_SESSION['usuario'] = $usuario;       // ESTO es "estar logueado"
            $_SESSION['mensaje'] = "Hola, $usuario.";
            header("Location: index.php", true, 303);
            exit;
        }

        // Mal: volvemos al formulario con el error (y el usuario escrito)
        $error = "Usuario o contraseña incorrectos.";
        $titulo = "Iniciar sesión";
        require "templates/login.php";
    }

    // index.php?accion=salir -> cierra la sesión en 3 pasos
    public function salir(): void
    {
        $_SESSION = [];                                            // 1. vaciar el array
        if (ini_get("session.use_cookies")) {                      // 2. borrar la cookie
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        }
        session_destroy();                                         // 3. destruir la sesión

        header("Location: index.php", true, 303);
        exit;
    }
}
