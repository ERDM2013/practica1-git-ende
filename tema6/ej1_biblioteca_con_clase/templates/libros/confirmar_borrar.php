<?php
// =============================================================
//  confirmar_borrar.php  ->  VISTA "¿Seguro?"   Recibe: $libro
//  El botón envía un POST a accion=borrar (borrar NUNCA por enlace GET)
// =============================================================
require "templates/cabecera.php";
?>

<p>¿Seguro que quieres borrar <strong><?= htmlspecialchars($libro->getTitulo()) ?></strong>
   de <?= htmlspecialchars($libro->getAutor()) ?>? Esta acción no se puede deshacer.</p>

<form method="post" action="index.php?accion=borrar&id=<?= $libro->getId() ?>">
    <button type="submit">Sí, borrar</button>
    <a href="index.php">No, volver</a>
</form>

<?php require "templates/pie.php"; ?>
