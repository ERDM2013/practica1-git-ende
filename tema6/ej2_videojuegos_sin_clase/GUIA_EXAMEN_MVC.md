# Guía para el examen: MVC con PHP + PDO

Son 4 ejercicios completos y probados: dos aplicaciones, y cada una hecha **con clases** y **sin clases**.

| | Con clases | Sin clases |
|---|---|---|
| **Biblioteca** (filtro + ordenar, validaciones con regex, login) | `ej1_biblioteca_con_clase` | `ej3_biblioteca_sin_clase` |
| **Videojuegos** (paginación, date/radio, cookie, CSV) | `ej4_videojuegos_con_clase` | `ej2_videojuegos_sin_clase` |

Las 4 incluyen: listar, ver detalle, crear, editar (con el mismo formulario), cambiar un booleano, borrar con página de confirmación, 404, PRG (`header` + `exit`), y acciones privadas solo con login. Las vistas, el SQL de la BD y el CSS son casi iguales en las dos versiones: lo que cambia es el modelo y el controlador.

## 0. Cómo pasar de "con clases" a "sin clases" (y al revés)

| | Con clases | Sin clases |
|---|---|---|
| Router (`index.php`) | `$libros = new LibroController($conexion);` y luego `$libros->listar();` | `accionListar($conexion);` |
| Controlador | `class LibroController` con `private PDO $conexion` y métodos | `controlador.php` con funciones `accionXxx(PDO $conexion)` |
| Ayudas del controlador | `$this->redirigir(...)`, `$this->validar(...)` | `redirigir(...)`, `validarLibro(...)` |
| Constantes | `const PEGI_VALIDOS` dentro de la clase, usada con `self::PEGI_VALIDOS` | `const PEGI_VALIDOS` arriba del fichero, usada con `PEGI_VALIDOS` |
| Modelo | `class Libro` con propiedades, getters y métodos `static` | `modelo.php` con funciones |
| Consultas | `Libro::buscarPorId($conexion, 3)` | `obtenerLibro($conexion, 3)` |
| Modo de lectura | `$consulta->setFetchMode(PDO::FETCH_CLASS, Libro::class);` | no se pone nada (usa `FETCH_ASSOC` de `conexion.php`) |
| Una fila en la vista | `$libro->getTitulo()` | `$libro['titulo']` |
| Formatear (precio, fecha) | método en la clase: `$juego->getPrecioTexto()` | en la vista: `number_format(...)`, `date(...)` |
| Editar: rellenar el formulario | pasar el objeto a array con los getters | el array de la BD ya sirve tal cual |
| Tipo de retorno "uno o ninguno" | `?Libro` | `?array` |

---

## 1. Cómo viaja una petición (memorízalo)

```
Navegador ──> index.php?accion=editar&id=3      (RUTA)
                 │  switch ($accion) → case 'editar'
                 ▼
           CONTROLADOR  editar()
                 │  1. ¿hay login?          → si no: header('Location: ...login')
                 │  2. lee/valida $_GET['id'] → si no existe: 404
                 │  3. pide los datos al MODELO
                 ▼
           MODELO  Libro::buscarPorId($conexion, 3)   → SELECT ... WHERE id = :id
                 │  devuelve el objeto/array
                 ▼
           CONTROLADOR prepara variables ($datos, $errores, $generos...)
                 │  require "templates/libros/formulario.php"
                 ▼
           VISTA  pinta el HTML usando esas variables
```

**La regla de oro:** la vista no tiene SQL, el modelo no tiene HTML ni `$_GET`/`$_POST`, y el controlador une las dos cosas.

## 2. Los dos caminos de un formulario (crear/editar)

1. **GET** `?accion=crear` → el controlador crea `$datos` vacíos y carga el formulario.
2. El usuario envía → **POST** `?accion=guardar`.
3. El controlador hace `leerFormulario()` y luego `validar()`, que devuelve `['campo' => 'mensaje']`.
   - **Si hay errores**, vuelve a cargar el formulario con los `$datos` que escribió y con los `$errores`, sin redirigir.
   - **Si no hay errores**, llama al modelo para el INSERT o UPDATE, guarda `$_SESSION['mensaje']` y hace `header('Location: index.php')` + `exit` (PRG).
4. Editar es igual, pero en el paso 1 los `$datos` salen de la BD y el formulario apunta a `?accion=actualizar&id=3`.

## 3. Receta: "en el examen me piden algo nuevo"

Siempre son 4 pasos, en este orden:

1. **Ruta:** añade un `case 'nombreAccion':` en el `switch` de `index.php`.
2. **Modelo:** añade una función o método con la SQL (con `prepare` y `execute([...])`).
3. **Controlador:** añade la acción, que lee los datos, llama al modelo y luego hace `require` de la vista o redirige.
4. **Vista:** crea la plantilla o añade un enlace (`<a href="index.php?accion=nombreAccion&id=...">`).

Ejemplos de lo que pueden pedir y dónde copiarlo:

| Te piden… | Copia de… |
|---|---|
| Filtrar por un campo | `Libro::buscar()` / `construirFiltros()` (WHERE 1=1 + AND) |
| Ordenar por columna | `Libro::buscar()` (lista blanca `$ordenesPermitidos`) |
| Paginación | `accionListar()` + `obtenerJuegos()` (LIMIT/OFFSET) |
| Desplegable con datos de otra tabla | `Genero::todos()` + el `<select>` de `formulario.php` con `selected` |
| Mostrar el nombre de otra tabla | `JOIN ... AS genero` en el SELECT |
| Cambiar sí/no de un campo | `cambiarPrestado` / `cambiarMultijugador` (`SET campo = NOT campo`) |
| Contar algo | `contarJuegos()` (`SELECT COUNT(*)` + `fetchColumn()`) |
| Que no se repita un dato | `existeTitulo()` / `existeJuego()` (con `id <> :id` para editar) |
| Login / logout | `LoginController` / `accionEntrar()`, `accionSalir()` |
| Cookie | `accionEntrar()` (`setcookie`) + `accionLoginFormulario()` (`$_COOKIE`) |
| Descargar fichero | `accionDescargarCsv()` |
| Mensaje después de redirigir | `$_SESSION['mensaje']` + `cabecera.php` (se enseña y `unset`) |

## 4. Errores típicos (y la pista para encontrarlos)

- **Checkbox:** si no está marcado no llega, así que usa `isset($_POST['campo'])` y guarda `1`/`0`. Si guardas `'on'` o `''`, MySQL da `Incorrect integer value`.
- **`Cannot modify header information - headers already sent`:** hay un `echo`, HTML o espacio antes del `header()`/`setcookie()`/`session_start()`. Busca qué se imprimió antes.
- **Redirige pero sigue haciendo cosas:** te falta `exit;` después del `header('Location: ...')`.
- **FETCH_CLASS no rellena una propiedad:** el nombre de la propiedad tiene que ser igual que la columna o el alias del SELECT (`g.nombre AS genero` necesita `private string $genero`).
- **`Too few arguments to function __construct`** con FETCH_CLASS: tu clase modelo tiene un constructor con parámetros obligatorios. Quítalo o dales valores por defecto.
- **`Typed property must not be accessed before initialization`:** una propiedad no viene en el SELECT (por ejemplo, haces `SELECT id, titulo` y luego llamas a `getAutor()`).
- **LIKE:** el `%` va en el valor (`"%$texto%"`), no en la SQL.
- **Un mismo `:parametro` dos veces** en la SQL da error con `EMULATE_PREPARES => false`. Usa `:texto1` y `:texto2`.
- **ORDER BY / LIMIT:** ORDER BY no admite parámetros (usa lista blanca). LIMIT sí, pero tienen que ser `int`.
- **Tildes rotas al importar el .sql por consola:** pon `SET NAMES utf8mb4;` al principio (en phpMyAdmin no pasa).
- **El `<select>` no recuerda la opción:** te falta `selected` comparando con el valor actual (con `==`, porque uno es string y el otro int).

## 5. Cómo arrancarlos en XAMPP

1. phpMyAdmin → Importar `sql/biblioteca.sql` y `sql/videojuegos.sql` (las dos versiones de cada app usan la misma BD).
2. Copia las carpetas a `C:\xampp\htdocs\`.
3. Abre `http://localhost/ej1_biblioteca_con_clase/` (o el nombre de la carpeta que quieras probar).
4. Login: **admin / 1234**.
