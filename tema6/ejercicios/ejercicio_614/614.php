<?php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';
    $error = "";

    if (empty($nombre) || empty($email) || empty($pass) || empty($pass2)) {
        $error = "Hay campos vacios";
    } else {

        $sql = "SELECT email FROM usuarios WHERE email = :email;";
        $consulta = $conexion->prepare($sql);
        $consulta->execute([":email" => $email]);
        $email2 = $consulta->fetchAll(PDO::FETCH_ASSOC);

        if (count($email2) > 0) {
            $error = "Este email ya existe.";
        } else {
            if ($pass !== $pass2) {
                $error = "Las contraseñas no son iguales.";
            }
            $sql2 = "INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :pass)";
            $consulta2 = $conexion->prepare($sql2);
            $consulta2->execute([":nombre" => $nombre, ":email" => $email, ":pass" => $pass]);

            header('location: index.php');
            exit();
        }
    }
}

echo " 
<!doctype html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport'
          content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='ie=edge'>
    <title>Registrar Usuario</title>
</head>
<body>

<h1>Registrar Usuario</h1>

<form action='' method='POST' novalidate>";
    if (!empty($error)): 
        echo "<p style='color: red;'>". htmlspecialchars($error). " </p>";
    <?php endif; ?>
    <input type='text' name='nombre' placeholder='Nombre'>
    <br>
    <input type='email' name='email' placeholder='Email'>
    <br>
    <input type='password' name='pass' placeholder='Contraseña'>
    <br>
    <input type='password' name='pass2' placeholder='Repetir contraseña'>
    <br>
    <button type='submit'>Enviar</button>
</form>
</body>
</html>

";
