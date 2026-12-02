<?php
require_once '../conexion.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $pass = $_POST['pass'] ?? '';
    $pass2 = $_POST['pass2'] ?? '';
    $error = "";
    $regex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';
/* (?=.*[a-z])--> almenos una minuscula
(?=.*[A-Z])--> almenos una mayuscula
(?=.*\d)--> almenos un numero
(?=.*[\W_])--> al menos un caracter especial
.{8,}--> que tenga al menos 8 caracteres, como detras de la coma no hay nada, no hay limite */
  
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
              if(!preg_match( $regex, $pass)){
                $error = "La contraseña no es correcta, tiene que tener 8 caracteres, 1 Mayuscula, 1 Minuscula, 1 numero y 1 caracter especial.";
                }else{
                    if ($pass !== $pass2) {
                     $error = "Las contraseñas no son iguales.";
                     }else{

                    $hash = password_hash($pass, PASSWORD_DEFAULT);
                    $sql2 = "INSERT INTO usuarios (nombre, email, contra) VALUES (:nombre, :email, :pass)";
                    $consulta2 = $conexion->prepare($sql2);
                    $consulta2->execute([":nombre" => $nombre, ":email" => $email, ":pass" => $hash]);

                    header('location: index.php');
                    exit();

                    }
                }
           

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
    endif;
   echo"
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
