<?php

require 'conexion.php';


$accion = $_GET['accion'] ?? null;

if($accion === 'actualizarEstado'){
    $id = $_GET['id'];
    $nuevoEstado = $_GET['nuevoEstado'] ?? null;
        if($nuevoEstado){
            $sqlUPDATE = "UPDATE plantas set peligro :peligro where id = :id";
            $consulta = $conexion->prepare($sqlUPDATE);
            $consulta->execute([":nombre" => $nuevoEstado, ":id" => $id]);
        } else {
            $sqlUPDATE = "UPDATE plantas set nombre = '' where id = :id";
            $consulta = $conexion->prepare($sqlUPDATE);
            $consulta->execute([":id" => $id]);
        }
    
}



$sql = "SELECT * FROM plantas ORDER BY pais";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$plantas = $consulta->fetchAll(PDO::FETCH_ASSOC);


echo "


<!doctype html>
<html lang='en'>
<head>
    <meta charset='UTF-8'>
    <meta name='viewport'
          content='width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0'>
    <meta http-equiv='X-UA-Compatible' content='ie=edge'>
    <title>Examen UT6</title>
</head>
<body>

<h1>Plantas</h1>
<a href='todas.php'>Todas</a><br>
<a href='peligro.php'>En peligro</a>

<table border='1'>
    
";
foreach ($plantas as $planta) {
    $id = $planta['id'];
    echo "<tr>
    <td>{$id}</td>
    <td>{$planta['nombre']}</td>
    <td>{$planta['pais']}</td>
    <td><a href='?accion=actualizarEstado&id=$id'>Actualizar Estado</a></td>
    </tr>  ";
}
echo "
</table>
<form method='GET' action=''>
    <input type='submit' value='Insertar una nueva planta'>
    
</body>
</html>
"
?>

