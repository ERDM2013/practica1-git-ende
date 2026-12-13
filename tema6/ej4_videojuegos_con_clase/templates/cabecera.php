<?php
// =============================================================
//  cabecera.php  ->  trozo de VISTA común (se incluye arriba en todas)
//  Usa: $titulo (lo pone el controlador) y $_SESSION
// =============================================================
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($titulo) ?> · Videojuegos</title>
    <link rel="stylesheet" href="css/estilos.css">
</head>
<body>
<nav>
    <a href="index.php">Videojuegos</a>
    <?php if (isset($_SESSION['usuario'])): ?>
        | <a href="index.php?accion=crear">Nuevo juego</a>
        | Conectado como <strong><?= htmlspecialchars($_SESSION['usuario']) ?></strong>
        (<a href="index.php?accion=salir">Salir</a>)
    <?php else: ?>
        | <a href="index.php?accion=login">Iniciar sesión</a>
    <?php endif; ?>
</nav>

<?php
// Mensaje FLASH: si hay, se enseña y se borra para que no salga otra vez
if (isset($_SESSION['mensaje'])): ?>
    <p class="mensaje"><?= htmlspecialchars($_SESSION['mensaje']) ?></p>
    <?php unset($_SESSION['mensaje']); ?>
<?php endif; ?>

<h1><?= htmlspecialchars($titulo) ?></h1>
