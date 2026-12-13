<?php
// =============================================================
//  ver.php  ->  VISTA de detalle.  Recibe: $libro (array asociativo)
// =============================================================
require "templates/cabecera.php";
?>

<ul>
    <li><strong>Autor:</strong> <?= htmlspecialchars($libro['autor']) ?></li>
    <li><strong>Año:</strong> <?= $libro['anio'] ?></li>
    <li><strong>Género:</strong> <?= htmlspecialchars($libro['genero']) ?></li>
    <li><strong>Precio:</strong> <?= number_format($libro['precio'], 2, ',', '.') . " €" ?></li>
    <li><strong>Estado:</strong> <?= $libro['prestado'] ? 'Prestado' : 'Disponible' ?></li>
</ul>

<?php if (isset($_SESSION['usuario'])): ?>
    <a href="index.php?accion=editar&id=<?= $libro['id'] ?>">Editar</a> |
    <a href="index.php?accion=confirmarBorrar&id=<?= $libro['id'] ?>">Borrar</a> |
<?php endif; ?>
<a href="index.php">Volver al listado</a>

<?php require "templates/pie.php"; ?>
