<?php
// VISTA "¿Seguro?". Recibe: $juego. El botón hace POST a accion=borrar
require "templates/cabecera.php";
?>
<p>¿Seguro que quieres borrar <strong><?= htmlspecialchars($juego->getTitulo()) ?></strong>
   (<?= htmlspecialchars($juego->getPlataforma()) ?>)?</p>
<form method="post" action="index.php?accion=borrar&id=<?= $juego->getId() ?>">
    <button type="submit">Sí, borrar</button>
    <a href="index.php">No, volver</a>
</form>
<?php require "templates/pie.php"; ?>
