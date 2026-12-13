<?php
// =============================================================
//  crear.php  ->  VISTA del formulario
//  Puede recibir del controlador: $error (si la validación falla)
// =============================================================
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Nueva planta</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<h1>Plantas</h1>

<a href="index.php">Todas</a> | <a href="index.php?accion=peligro">En peligro</a>

<?php if (isset($error)): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<br><br>
<form action="index.php?accion=insertar" method="post">
    <label>Nombre: </label><input type="text" name="nombre">
    <br>
    <label>País: </label><input type="text" name="pais">
    <br>
    <label>Familia: </label><input type="text" name="familia">
    <br>
    <label>Color de la flor: </label><input type="text" name="color">
    <br>
    <input type="checkbox" name="peligro" value="1"> <label>Está en peligro de extinción</label>
    <br>
    <label>Descubridor: </label><input type="text" name="descubridor">
    <br>
    <button type="submit">Insertar</button>
</form>
</body>
</html>
