<?php
// =============================================================
//  listado.php  ->  VISTA
//  Recibe: $libros (array de ARRAYS asociativos: $libro['titulo']), $generos (array),
//          $buscar, $generoId, $orden, $numPrestados
// =============================================================
require "templates/cabecera.php";
$logueado = isset($_SESSION['usuario']);
?>

<!-- FORMULARIO DE FILTRO: method="get" para que los filtros salgan en la URL -->
<form method="get" action="index.php" class="filtro">
    <input type="hidden" name="accion" value="listar">

    <label>Buscar (título o autor):
        <input type="text" name="buscar" value="<?= htmlspecialchars($buscar) ?>">
    </label>

    <label>Género:
        <select name="genero">
            <option value="0">-- Todos --</option>
            <?php foreach ($generos as $g): ?>
                <!-- selected si es el que está filtrado ahora -->
                <option value="<?= $g['id'] ?>" <?= $g['id'] == $generoId ? 'selected' : '' ?>>
                    <?= htmlspecialchars($g['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>

    <label>Ordenar por:
        <select name="orden">
            <option value="titulo" <?= $orden === 'titulo' ? 'selected' : '' ?>>Título</option>
            <option value="autor"  <?= $orden === 'autor'  ? 'selected' : '' ?>>Autor</option>
            <option value="anio"   <?= $orden === 'anio'   ? 'selected' : '' ?>>Año (más nuevo primero)</option>
            <option value="precio" <?= $orden === 'precio' ? 'selected' : '' ?>>Precio</option>
        </select>
    </label>

    <button type="submit">Filtrar</button>
    <a href="index.php">Quitar filtros</a>
</form>

<p><?= count($libros) ?> libro(s) encontrados, <?= $numPrestados ?> prestado(s).</p>

<?php if (count($libros) === 0): ?>
    <p>No hay libros que cumplan el filtro.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Título</th><th>Autor</th><th>Año</th><th>Género</th><th>Precio</th><th>Estado</th>
            <?php if ($logueado): ?><th>Acciones</th><?php endif; ?>
        </tr>
        <?php foreach ($libros as $libro): ?>
            <!-- clase CSS distinta si está prestado (sale en gris) -->
            <tr class="<?= $libro['prestado'] ? 'prestado' : '' ?>">
                <td><a href="index.php?accion=ver&id=<?= $libro['id'] ?>"><?= htmlspecialchars($libro['titulo']) ?></a></td>
                <td><?= htmlspecialchars($libro['autor']) ?></td>
                <td><?= $libro['anio'] ?></td>
                <td><?= htmlspecialchars($libro['genero']) ?></td>
                <td><?= number_format($libro['precio'], 2, ',', '.') . " €" ?></td>
                <td><?= $libro['prestado'] ? 'Prestado' : 'Disponible' ?></td>
                <?php if ($logueado): ?>
                    <td>
                        <a href="index.php?accion=prestar&id=<?= $libro['id'] ?>">
                            <?= $libro['prestado'] ? 'Devolver' : 'Prestar' ?>
                        </a>
                        | <a href="index.php?accion=editar&id=<?= $libro['id'] ?>">Editar</a>
                        | <a href="index.php?accion=confirmarBorrar&id=<?= $libro['id'] ?>">Borrar</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>

<?php require "templates/pie.php"; ?>
