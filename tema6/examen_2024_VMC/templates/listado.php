<?php
// =============================================================
//  listado.php  ->  VISTA
//  Recibe del controlador: $plantas, $soloPeligro, $mensaje
//  Sólo pinta HTML. No hace consultas ni lee $_GET.
// =============================================================
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Plantas</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<h1>Plantas</h1>

<a href="index.php">Todas</a> | <a href="index.php?accion=peligro">En peligro</a>

<?php if ($mensaje !== ''): ?>
    <p class="mensaje"><?= htmlspecialchars($mensaje) ?></p>
<?php endif; ?>

<table border="1">
    <?php foreach ($plantas as $planta): ?>
        <?php
        // Color del nombre: naranja si está en peligro, verde si no.
        // En la vista "En peligro" no se colorea.
        if ($soloPeligro) {
            $color = 'inherit';
        } else {
            $color = $planta->getPeligro() ? 'orange' : 'green';
        }
        ?>
        <tr>
            <td style="color: <?= $color ?>"><?= htmlspecialchars($planta->getNombre()) ?></td>

            <?php if ($soloPeligro): ?>
                <td><a href="index.php?accion=eliminar&id=<?= $planta->getId() ?>">Planta extinguida :(</a></td>
            <?php else: ?>
                <td><?= htmlspecialchars($planta->getPais()) ?></td>
                <td><a href="index.php?accion=actualizar&id=<?= $planta->getId() ?>&peligro=<?= $planta->getPeligro() ? 1 : 0 ?>">Actualizar Estado</a></td>
            <?php endif; ?>
        </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="index.php?accion=crear"><button type="button">Insertar una nueva planta</button></a>
</body>
</html>
