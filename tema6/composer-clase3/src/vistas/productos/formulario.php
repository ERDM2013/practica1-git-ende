<h1><?= e($titulo) ?></h1>

<?php if ($errores !== []): ?>
<ul class="errores">
<?php foreach ($errores as $mensajeError): ?>
    <li><?= e($mensajeError) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post" action="<?= e(url($accion)) ?>">
    <label>Nombre
        <input type="text" name="nombre" value="<?= e($datos['nombre']) ?>" maxlength="100" required>
    </label>
    <label>Categoría
        <input type="text" name="categoria" value="<?= e($datos['categoria']) ?>" maxlength="50" list="lista-categorias" required>
    </label>
    <datalist id="lista-categorias">
<?php foreach ($categorias as $nombreCategoria): ?>
        <option value="<?= e($nombreCategoria) ?>">
<?php endforeach; ?>
    </datalist>
    <label>Precio (€)
        <input type="text" name="precio" value="<?= e($datos['precio']) ?>" inputmode="decimal" required>
    </label>
    <label>Stock
        <input type="number" name="stock" value="<?= e($datos['stock']) ?>" min="0" required>
    </label>
    <button type="submit">Guardar</button>
    <a href="<?= e(url('/productos')) ?>">Cancelar</a>
</form>
