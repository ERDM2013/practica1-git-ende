<?php
// =============================================================
//  formulario.php  ->  VISTA para CREAR y EDITAR
//  Recibe: $datos, $errores, $plataformas, $pegis, $accionFormulario
//  Tipos de campo que salen aquí: text, select, date, radio, checkbox
// =============================================================
require "templates/cabecera.php";
?>

<form method="post" action="<?= htmlspecialchars($accionFormulario) ?>" novalidate>
    <p>
        <label>Título:<br><input type="text" name="titulo" value="<?= htmlspecialchars($datos['titulo']) ?>"></label>
        <?php if (isset($errores['titulo'])): ?><span class="error"><?= $errores['titulo'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Plataforma:<br>
            <select name="plataforma_id">
                <option value="0">-- Elige --</option>
                <?php foreach ($plataformas as $p): ?>
                    <option value="<?= $p['id'] ?>" <?= $p['id'] == $datos['plataforma_id'] ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p['nombre']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <?php if (isset($errores['plataforma_id'])): ?><span class="error"><?= $errores['plataforma_id'] ?></span><?php endif; ?>
    </p>

    <p>
        <!-- type="date" envía y recibe el formato AAAA-MM-DD (el mismo que MySQL) -->
        <label>Fecha de lanzamiento:<br>
            <input type="date" name="fecha_lanzamiento" value="<?= htmlspecialchars($datos['fecha_lanzamiento']) ?>">
        </label>
        <?php if (isset($errores['fecha_lanzamiento'])): ?><span class="error"><?= $errores['fecha_lanzamiento'] ?></span><?php endif; ?>
    </p>

    <p>
        <label>Precio (€):<br><input type="text" name="precio" value="<?= htmlspecialchars((string) $datos['precio']) ?>"></label>
        <?php if (isset($errores['precio'])): ?><span class="error"><?= $errores['precio'] ?></span><?php endif; ?>
    </p>

    <p>
        PEGI:
        <!-- RADIO: todos con el mismo name; checked en el que coincide -->
        <?php foreach ($pegis as $pegi): ?>
            <label><input type="radio" name="pegi" value="<?= $pegi ?>" <?= $pegi == $datos['pegi'] ? 'checked' : '' ?>> <?= $pegi ?></label>
        <?php endforeach; ?>
        <?php if (isset($errores['pegi'])): ?><span class="error"><?= $errores['pegi'] ?></span><?php endif; ?>
    </p>

    <p>
        <label><input type="checkbox" name="multijugador" value="1" <?= $datos['multijugador'] ? 'checked' : '' ?>> Multijugador</label>
    </p>

    <button type="submit">Guardar</button>
    <a href="index.php">Cancelar</a>
</form>

<?php require "templates/pie.php"; ?>
