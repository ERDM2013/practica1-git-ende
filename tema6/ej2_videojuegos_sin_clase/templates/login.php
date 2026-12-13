<?php
// VISTA del login. Recibe: $error, $usuario, $recordar
require "templates/cabecera.php";
?>
<?php if ($error !== ''): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="post" action="index.php?accion=entrar">
    <p><label>Usuario:<br><input type="text" name="usuario" value="<?= htmlspecialchars($usuario) ?>"></label></p>
    <p><label>Contraseña:<br><input type="password" name="password"></label></p>
    <p><label><input type="checkbox" name="recordar" value="1" <?= $recordar ? 'checked' : '' ?>> Recordar mi usuario (cookie 30 días)</label></p>
    <button type="submit">Entrar</button>
</form>
<p><small>Prueba: usuario <code>admin</code>, contraseña <code>1234</code></small></p>
<?php require "templates/pie.php"; ?>
