<?php

require_once 'conexion.php';


$sql = "SELECT nombre FROM plantas WHERE peligro=true";
$consulta = $conexion->prepare($sql);
$consulta->execute();
$plantas = $consulta->fetchAll(PDO::FETCH_ASSOC);

echo"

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
    <td>{$planta['nombre']}</td>
    <td><button='?accion=plantaExtingida&id=$id'>Planta Extinguida :(</button></td>
    </tr>  ";
}
echo "
</table>    
</body>
</html>
";