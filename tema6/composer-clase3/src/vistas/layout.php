<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titulo ?? 'Tienda') ?> · Tienda MVC</title>
    <link rel="stylesheet" href="<?= e(url('/estilos.css')) ?>">
</head>
<body>
    <header>
        <a href="<?= e(url('/productos')) ?>">Catálogo</a>
        <a href="<?= e(url('/productos/nuevo')) ?>">Nuevo producto</a>
    </header>
    <main>
<?php if (!empty($mensaje)): ?>
        <p class="aviso"><?= e($mensaje) ?></p>
<?php endif; ?>
<?= $contenido ?>
    </main>
</body>
</html>
