<?php
// VISTA de detalle. Recibe: $juego (objeto Juego)
require "templates/cabecera.php";
?>
<ul>
    <li><strong>Plataforma:</strong> <?= htmlspecialchars($juego->getPlataforma()) ?></li>
    <li><strong>Lanzamiento:</strong> <?= $juego->getFechaFormateada() ?></li>
    <li><strong>Precio:</strong> <?= $juego->getPrecioTexto() ?></li>
    <li><strong>PEGI:</strong> <?= $juego->getPegi() ?></li>
    <li><strong>Multijugador:</strong> <?= $juego->getMultijugador() ? 'Sí' : 'No' ?></li>
</ul>
<?php if (isset($_SESSION['usuario'])): ?>
    <a href="index.php?accion=editar&id=<?= $juego->getId() ?>">Editar</a> |
    <a href="index.php?accion=confirmarBorrar&id=<?= $juego->getId() ?>">Borrar</a> |
<?php endif; ?>
<a href="index.php">Volver al listado</a>
<?php require "templates/pie.php"; ?>
