<h1><?= e($producto->nombre) ?></h1>

<dl>
    <dt>Categoría</dt>
    <dd><?= e($producto->categoria) ?></dd>
    <dt>Precio</dt>
    <dd><?= e(dinero($producto->precio)) ?></dd>
    <dt>Stock</dt>
    <dd><?= e($producto->stock) ?> unidades</dd>
</dl>

<p class="acciones">
    <a href="<?= e(url('/productos/' . $producto->id . '/editar')) ?>">Editar</a>
    <a href="<?= e(url('/productos')) ?>">Volver al catálogo</a>
</p>

<form method="post" action="<?= e(url('/productos/' . $producto->id . '/eliminar')) ?>"
      onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
    <button type="submit" class="peligro">Eliminar producto</button>
</form>
