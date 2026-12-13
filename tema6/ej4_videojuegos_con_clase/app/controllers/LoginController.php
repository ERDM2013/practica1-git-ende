<?php
// =============================================================
//  LoginController.php  ->  login con COOKIE "recordar usuario"
// =============================================================

class LoginController
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // GET: formulario. Si hay cookie, rellena el usuario y marca "recordarme"
    public function formulario(): void
    {
        $error = '';
        $usuario = $_COOKIE['recordar_usuario'] ?? '';
        $recordar = isset($_COOKIE['recordar_usuario']);
        $titulo = "Iniciar sesión";
        require "templates/login.php";
    }

    // POST: comprueba, crea/borra la cookie y guarda el usuario en sesión
    public function entrar(): void
    {
        $usuario  = trim($_POST['usuario'] ?? '');
        $password = $_POST['password'] ?? '';
        $recordar = isset($_POST['recordar']);

        if (!Usuario::comprobar($this->conexion, $usuario, $password)) {
            $error = "Usuario o contraseña incorrectos.";
            $titulo = "Iniciar sesión";
            require "templates/login.php";
            return;
        }

        // setcookie(nombre, valor, caducidad) -> antes de cualquier HTML
        if ($recordar) {
            setcookie('recordar_usuario', $usuario, time() + 30 * 24 * 60 * 60);   // 30 días
        } else {
            setcookie('recordar_usuario', '', time() - 3600);                     // borrarla
        }

        session_regenerate_id(true);
        $_SESSION['usuario'] = $usuario;
        $_SESSION['mensaje'] = "Bienvenido/a, $usuario.";
        header("Location: index.php", true, 303);
        exit;
    }

    // Cerrar sesión en 3 pasos (la cookie "recordar_usuario" se queda)
    public function salir(): void
    {
        $_SESSION = [];
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
        session_destroy();
        header("Location: index.php", true, 303);
        exit;
    }
}
