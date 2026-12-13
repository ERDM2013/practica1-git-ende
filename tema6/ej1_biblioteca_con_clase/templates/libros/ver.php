<?php
// =============================================================
//  ver.php  ->  VISTA de detalle.  Recibe: $libro (objeto Libro)
// =============================================================
require "templates/cabecera.php";
?>

<ul>
    <li><strong>Autor:</strong> <?= htmlspecialchars($libro->getAutor()) ?></li>
    <li><strong>Año:</strong> <?= $libro->getAnio() ?></li>
    <li><strong>Género:</strong> <?= htmlspecialchars($libro->getGenero()) ?></li>
    <li><strong>Precio:</strong> <?= $libro->getPrecioFormateado() ?></li>
    <li><strong>Estado:</strong> <?= $libro->getPrestado() ? 'Prestado' : 'Disponible' ?></li>
</ul>

<?php if (isset($_SESSION['usuario'])): ?>
    <a href="index.php?accion=editar&id=<?= $libro->getId() ?>">Editar</a> |
    <a href="index.php?accion=confirmarBorrar&id=<?= $libro->getId() ?>">Borrar</a> |
<?php endif; ?>
<a href="index.php">Volver al listado</a>

<?php require "templates/pie.php"; ?>
