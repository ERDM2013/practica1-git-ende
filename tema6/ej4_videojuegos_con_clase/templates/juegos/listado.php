<?php
// =============================================================
//  listado.php  ->  VISTA
//  Recibe: $juegos (array de OBJETOS Juego), $plataformas, $filtros,
//          $total, $pagina, $totalPaginas, $queryFiltros
//  Fíjate: aquí se usa $juego->getTitulo() (objeto), no $juego['titulo'] (array)
// =============================================================
require "templates/cabecera.php";
$logueado = isset($_SESSION['usuario']);
?>

<form method="get" action="index.php" class="filtro">
    <input type="hidden" name="accion" value="listar">
    <label>Título: <input type="text" name="buscar" value="<?= htmlspecialchars($filtros['buscar']) ?>"></label>
    <label>Plataforma:
        <select name="plataforma">
            <option value="0">-- Todas --</option>
            <?php foreach ($plataformas as $p): ?>
                <option value="<?= $p['id'] ?>" <?= $p['id'] == $filtros['plataforma'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($p['nombre']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </label>
    <label>Precio máx.: <input type="text" name="precioMax" size="5" value="<?= htmlspecialchars($filtros['precioMax']) ?>"></label>
    <label><input type="checkbox" name="multi" value="1" <?= $filtros['soloMulti'] ? 'checked' : '' ?>> Sólo multijugador</label>
    <button type="submit">Filtrar</button>
    <a href="index.php">Quitar filtros</a>
</form>

<p>
    <?= $total ?> juego(s) encontrados.
    <a href="index.php?accion=csv&<?= htmlspecialchars($queryFiltros) ?>">Descargar CSV</a>
</p>

<?php if ($total === 0): ?>
    <p>No hay juegos con esos filtros.</p>
<?php else: ?>
    <table>
        <tr>
            <th>Título</th><th>Plataforma</th><th>Lanzamiento</th><th>Precio</th><th>PEGI</th><th>Multi</th>
            <?php if ($logueado): ?><th>Acciones</th><?php endif; ?>
        </tr>
        <?php foreach ($juegos as $juego): ?>
            <tr class="<?= $juego->getMultijugador() ? 'multi' : '' ?>">
                <td><a href="index.php?accion=ver&id=<?= $juego->getId() ?>"><?= htmlspecialchars($juego->getTitulo()) ?></a></td>
                <td><?= htmlspecialchars($juego->getPlataforma()) ?></td>
                <!-- La BD guarda 2023-05-12; lo enseñamos como 12/05/2023 -->
                <td><?= $juego->getFechaFormateada() ?></td>
                <td><?= $juego->getPrecioTexto() ?></td>
                <td><?= $juego->getPegi() ?></td>
                <td><?= $juego->getMultijugador() ? 'Sí' : 'No' ?></td>
                <?php if ($logueado): ?>
                    <td>
                        <a href="index.php?accion=multijugador&id=<?= $juego->getId() ?>">Cambiar multi</a>
                        | <a href="index.php?accion=editar&id=<?= $juego->getId() ?>">Editar</a>
                        | <a href="index.php?accion=confirmarBorrar&id=<?= $juego->getId() ?>">Borrar</a>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>

    <!-- PAGINACIÓN: un enlace por página, conservando los filtros -->
    <p class="paginacion">
        <?php if ($pagina > 1): ?>
            <a href="index.php?<?= htmlspecialchars($queryFiltros) ?>&pagina=<?= $pagina - 1 ?>">« Anterior</a>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
            <?php if ($i === $pagina): ?>
                <strong><?= $i ?></strong>
            <?php else: ?>
                <a href="index.php?<?= htmlspecialchars($queryFiltros) ?>&pagina=<?= $i ?>"><?= $i ?></a>
            <?php endif; ?>
        <?php endfor; ?>

        <?php if ($pagina < $totalPaginas): ?>
            <a href="index.php?<?= htmlspecialchars($queryFiltros) ?>&pagina=<?= $pagina + 1 ?>">Siguiente »</a>
        <?php endif; ?>
    </p>
<?php endif; ?>

<?php require "templates/pie.php"; ?>
