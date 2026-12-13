<?php
// =============================================================
//  formulario.php  ->  VISTA para CREAR y para EDITAR
//  Recibe:
//    $datos            -> valores a poner en los campos
//                         (vacíos al crear, de la BD al editar,
//                          o lo que escribió el usuario si hubo errores)
//    $errores          -> ['campo' => 'mensaje']
//    $generos          -> para el <select>
//    $accionFormulario -> a dónde se envía (guardar o actualizar&id=..)
// =============================================================
require "templates/cabecera.php";
?>

<?php if (count($errores) > 0): ?>
    <p class="error">Revisa los campos marcados.</p>
<?php endif; ?>

<!-- novalidate: desactiva la validación del navegador para probar la de PHP -->
<form method="post" action="<?= htmlspecialchars($accionFormulario) ?>" novalidate>

    <p>
        <label>Título:<br>
            <input type="text" name="titulo" value="<?= htmlspecialchars($datos['titulo']) ?>">
        </label>
        <?php if (isset($errores['titulo'])): ?><span class="error"><?= $errores['titulo'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Autor:<br>
            <input type="text" name="autor" value="<?= htmlspecialchars($datos['autor']) ?>">
        </label>
        <?php if (isset($errores['autor'])): ?><span class="error"><?= $errores['autor'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Año:<br>
            <input type="number" name="anio" value="<?= htmlspecialchars((string) $datos['anio']) ?>">
        </label>
        <?php if (isset($errores['anio'])): ?><span class="error"><?= $errores['anio'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Precio (€):<br>
            <input type="text" name="precio" value="<?= htmlspecialchars((string) $datos['precio']) ?>">
        </label>
        <?php if (isset($errores['precio'])): ?><span class="error"><?= $errores['precio'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Género:<br>
            <select name="genero_id">
                <option value="0">-- Elige --</option>
                <?php foreach ($generos as $g): ?>
                    <option value="<?= $g['id'] ?>" <?= $g['id'] == $datos['genero_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($g['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (isset($errores['genero_id'])): ?><span class="error"><?= $errores['genero_id'] ?></span><?php endif; ?>
    </p>

    <p>
        <!-- checked si $datos['prestado'] es true -->
        <label><input type="checkbox" name="prestado" value="1" <?= $datos['prestado'] ? 'checked' : '' ?>> Está prestado</label>
    </p>

    <button type="submit">Guardar</button>
    <a href="index.php">Cancelar</a>
</form>

<?php require "templates/pie.php"; ?>
