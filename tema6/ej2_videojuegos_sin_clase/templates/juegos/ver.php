<?php
// VISTA de detalle. Recibe: $juego (array)
require "templates/cabecera.php";
?>
<ul>
    <li><strong>Plataforma:</strong> <?= htmlspecialchars($juego['plataforma']) ?></li>
    <li><strong>Lanzamiento:</strong> <?= date('d/m/Y', strtotime($juego['fecha_lanzamiento'])) ?></li>
    <li><strong>Precio:</strong> <?= number_format($juego['precio'], 2, ',', '.') ?> €</li>
    <li><strong>PEGI:</strong> <?= $juego['pegi'] ?></li>
    <li><strong>Multijugador:</strong> <?= $juego['multijugador'] ? 'Sí' : 'No' ?></li>
</ul>
<?php if (isset($_SESSION['usuario'])): ?>
    <a href="index.php?accion=editar&id=<?= $juego['id'] ?>">Editar</a> |
    <a href="index.php?accion=confirmarBorrar&id=<?= $juego['id'] ?>">Borrar</a> |
<?php endif; ?>
<a href="index.php">Volver al listado</a>
<?php require "templates/pie.php"; ?>
