<h1>Catálogo de productos</h1>

<form method="get" action="<?= e(url('/productos')) ?>" class="filtro">
    <label for="categoria">Categoría</label>
    <select name="categoria" id="categoria">
        <option value="">Todas</option>
<?php foreach ($categorias as $nombreCategoria): ?>
        <option value="<?= e($nombreCategoria) ?>"<?= $nombreCategoria === $categoria ? ' selected' : '' ?>><?= e($nombreCategoria) ?></option>
<?php endforeach; ?>
    </select>
    <button type="submit">Filtrar</button>
</form>

<?php if (count($productos) > 0): ?>
<table>
    <thead>
        <tr><th>Producto</th><th>Categoría</th><th>Precio</th><th>Stock</th></tr>
    </thead>
    <tbody>
<?php foreach ($productos as $producto): ?>
        <tr>
            <td><a href="<?= e(url('/productos/' . $producto->id)) ?>"><?= e($producto->nombre) ?></a></td>
            <td><?= e($producto->categoria) ?></td>
            <td class="num"><?= e(dinero($producto->precio)) ?></td>
            <td class="num"><?= $producto->stock > 0 ? e($producto->stock) : 'Agotado' ?></td>
        </tr>
<?php endforeach; ?>
    </tbody>
</table>
<?php else: ?>
<p class="vacio">No hay productos<?= $categoria !== null ? ' en la categoría «' . e($categoria) . '»' : '' ?>.</p>
<?php endif; ?>
