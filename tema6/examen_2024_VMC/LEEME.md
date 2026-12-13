# Examen 2024 (Plantas) pasado a MVC

## Estructura

```
examen_2024/
├── index.php                      ← FRONT CONTROLLER (router): todas las peticiones entran aquí
├── app/
│   ├── conexion.php               ← crea $conexion (PDO)
│   ├── models/Planta.php          ← MODELO: la clase Planta + todas las consultas SQL
│   └── controllers/PlantaController.php ← CONTROLADOR: una función por acción
├── templates/                     ← VISTAS: sólo HTML
│   ├── listado.php                (todas / en peligro: la misma vista)
│   ├── crear.php                  (formulario)
│   └── 404.php
├── css/estilos.css
└── sql/plants.sql
```

## Las rutas

| URL | Método del controlador | Qué hace |
|---|---|---|
| `index.php` | `listar()` | todas las plantas, nombre naranja/verde |
| `index.php?accion=peligro` | `listarEnPeligro()` | sólo las que están en peligro |
| `index.php?accion=crear` | `crear()` | muestra el formulario |
| `index.php?accion=insertar` (POST) | `insertar()` | guarda y redirige |
| `index.php?accion=actualizar&id=3&peligro=1` | `actualizar()` | invierte el peligro y redirige |
| `index.php?accion=eliminar&id=3` | `eliminar()` | borra y redirige a "En peligro" |
| cualquier otra | `error404()` | página 404 |

## Ejemplo paso a paso: pulsar "Actualizar Estado"

1. **Ruta**: el enlace va a `index.php?accion=actualizar&id=3&peligro=1`.
   `index.php` lee `$_GET['accion']`, entra en el `case 'actualizar'` y llama a `$controlador->actualizar()`.
2. **Controlador**: lee el `id` (si falta o no es número → 404), calcula el nuevo valor
   (si era 1 pasa a false, y al revés) y le pide al modelo que lo guarde.
3. **Modelo**: `Planta::cambiarPeligro()` ejecuta el `UPDATE ... WHERE id = :id`. No sabe de dónde vienen los datos.
4. **Redirección (PRG)**: el controlador hace `header('Location: index.php?mensaje=...')` + `exit`.
   El navegador pide `index.php` → `listar()` → `Planta::todas()` → `require templates/listado.php`.
5. **Vista**: `listado.php` recorre `$plantas` y pinta la tabla y el mensaje. No hace consultas.

Regla para recordarlo: **la vista no tiene SQL, el modelo no tiene HTML ni `$_GET`, y el controlador une las dos cosas.**

## Fallos del original que se han arreglado de paso

- **Insertar fallaba con el checkbox**: un checkbox marcado envía `"on"` y uno sin marcar no envía nada (`''`).
  MySQL/MariaDB en modo estricto rechaza los dos en una columna BOOLEAN (`Incorrect integer value: 'on'`).
  Ahora: `$peligro = isset($_POST['peligro']);` y se guarda `1` o `0`.
- **TODO del id**: si falta `id` o no es un número, ahora sale la página 404 (`filter_var(..., FILTER_VALIDATE_INT)`).
- **`header('Location')` sin `exit`**: el script seguía ejecutándose después de redirigir. Ahora siempre va seguido de `exit`.
- **Mensajes en la URL sin `urlencode`** (tienen espacios y tildes) y se pintaban sin `htmlspecialchars`.
- **Las consultas se hacían siempre**, incluso cuando la acción era borrar o insertar. Ahora cada acción hace sólo lo suyo.
- En `conexion.php` se hacía `echo` y luego `header()` (da "headers already sent"). Ahora es uno u otro, y `exit`.
- La constante `MODOO_DESARROLLO` se llama ahora `MODO_DESARROLLO`.

## Cómo probarlo en XAMPP

1. Importa `sql/plants.sql` en phpMyAdmin (crea la BD `examen`).
2. Copia la carpeta a `C:\xampp\htdocs\examen_2024`.
3. Abre `http://localhost/examen_2024/index.php`.
