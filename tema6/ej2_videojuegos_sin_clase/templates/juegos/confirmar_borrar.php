<?php
// VISTA "¿Seguro?". Recibe: $juego. El botón hace POST a accion=borrar
require "templates/cabecera.php";
?>
<p>¿Seguro que quieres borrar <strong><?= htmlspecialchars($juego['titulo']) ?></strong>
   (<?= htmlspecialchars($juego['plataforma']) ?>)?</p>
<form method="post" action="index.php?accion=borrar&id=<?= $juego['id'] ?>">
    <button type="submit">Sí, borrar</button>
    <a href="index.php">No, volver</a>
</form>
<?php require "templates/pie.php"; ?>
