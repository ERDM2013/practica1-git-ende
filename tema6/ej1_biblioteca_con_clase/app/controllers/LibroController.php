<?php
// =============================================================
//  LibroController.php  ->  CONTROLADOR de libros
// -------------------------------------------------------------
//  Cada método público = una acción del router (index.php).
//  Patrón de TODOS los métodos:
//    1. (si es privada) comprobar que hay login
//    2. leer datos de $_GET / $_POST y validarlos
//    3. pedir al MODELO lo que haga falta
//    4. cargar una VISTA (require) o REDIRIGIR (header + exit)
//
//  Las variables que crea un método antes del require son las que
//  "ve" la vista. Ej: $libros = ...; require "templates/...";
// =============================================================

class LibroController
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // =========================================================
    //  LISTADO con filtros     index.php?accion=listar&buscar=&genero=&orden=
    // =========================================================
    public function listar(): void
    {
        // 1. Filtros que llegan por GET (el formulario de filtro usa method="get")
        $buscar   = trim($_GET['buscar'] ?? '');
        $generoId = (int) ($_GET['genero'] ?? 0);      // 0 = todos los géneros
        $orden    = $_GET['orden'] ?? 'titulo';

        // 2. Modelo
        $libros  = Libro::buscar($this->conexion, $buscar, $generoId, $orden);
        $generos = Genero::todos($this->conexion);

        // 3. Un pequeño cálculo para la vista: cuántos están prestados
        $numPrestados = 0;
        foreach ($libros as $libro) {
            if ($libro->getPrestado()) {
                $numPrestados++;
            }
        }

        // 4. Vista (ve: $libros, $generos, $buscar, $generoId, $orden, $numPrestados)
        $titulo = "Listado de libros";
        require "templates/libros/listado.php";
    }

    // =========================================================
    //  DETALLE     index.php?accion=ver&id=3
    // =========================================================
    public function ver(): void
    {
        $libro = $this->libroDeLaUrl();        // si no existe -> 404 y exit
        $titulo = $libro->getTitulo();
        require "templates/libros/ver.php";
    }

    // =========================================================
    //  CREAR (GET) -> formulario vacío
    // =========================================================
    public function crear(): void
    {
        $this->exigirLogin();

        // El formulario es el MISMO para crear y editar. Le pasamos:
        $datos   = ['titulo' => '', 'autor' => '', 'anio' => '', 'precio' => '', 'genero_id' => 0, 'prestado' => false];
        $errores = [];
        $accionFormulario = "index.php?accion=guardar";
        $titulo  = "Nuevo libro";
        $generos = Genero::todos($this->conexion);
        require "templates/libros/formulario.php";
    }

    // =========================================================
    //  GUARDAR (POST) -> valida e INSERT
    // =========================================================
    public function guardar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();

        $datos   = $this->leerFormulario();
        $errores = $this->validar($datos, 0);

        if (count($errores) > 0) {
            // Hay errores: volvemos a enseñar el formulario CON lo que escribió
            // (por eso pasamos $datos) y con los mensajes de error.
            $accionFormulario = "index.php?accion=guardar";
            $titulo  = "Nuevo libro";
            $generos = Genero::todos($this->conexion);
            require "templates/libros/formulario.php";
            return;
        }

        $nuevoId = Libro::insertar($this->conexion, $datos);

        // Mensaje "flash": se guarda en la sesión, se enseña UNA vez y se borra (ver cabecera.php)
        $_SESSION['mensaje'] = "Libro \"{$datos['titulo']}\" añadido (id $nuevoId).";
        $this->redirigir("index.php");
    }

    // =========================================================
    //  EDITAR (GET) -> formulario relleno con los datos de la BD
    // =========================================================
    public function editar(): void
    {
        $this->exigirLogin();
        $libro = $this->libroDeLaUrl();

        // Pasamos el objeto a array con las MISMAS claves que usa el formulario
        $datos = [
            'titulo'    => $libro->getTitulo(),
            'autor'     => $libro->getAutor(),
            'anio'      => $libro->getAnio(),
            'precio'    => $libro->getPrecio(),
            'genero_id' => $libro->getGeneroId(),
            'prestado'  => $libro->getPrestado(),
        ];
        $errores = [];
        $accionFormulario = "index.php?accion=actualizar&id=" . $libro->getId();
        $titulo  = "Editar libro";
        $generos = Genero::todos($this->conexion);
        require "templates/libros/formulario.php";
    }

    // =========================================================
    //  ACTUALIZAR (POST) -> valida y UPDATE
    // =========================================================
    public function actualizar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();
        $libro = $this->libroDeLaUrl();        // comprueba que el id existe

        $datos   = $this->leerFormulario();
        $errores = $this->validar($datos, $libro->getId());

        if (count($errores) > 0) {
            $accionFormulario = "index.php?accion=actualizar&id=" . $libro->getId();
            $titulo  = "Editar libro";
            $generos = Genero::todos($this->conexion);
            require "templates/libros/formulario.php";
            return;
        }

        Libro::actualizar($this->conexion, $libro->getId(), $datos);
        $_SESSION['mensaje'] = "Libro \"{$datos['titulo']}\" actualizado.";
        $this->redirigir("index.php?accion=ver&id=" . $libro->getId());
    }

    // =========================================================
    //  PRESTAR / DEVOLVER     index.php?accion=prestar&id=3
    // =========================================================
    public function cambiarPrestado(): void
    {
        $this->exigirLogin();
        $libro = $this->libroDeLaUrl();

        Libro::cambiarPrestado($this->conexion, $libro->getId());

        // $libro tiene el estado de ANTES del cambio
        $_SESSION['mensaje'] = $libro->getPrestado()
            ? "\"{$libro->getTitulo()}\" ha sido devuelto."
            : "\"{$libro->getTitulo()}\" ha sido prestado.";
        $this->redirigir("index.php");
    }

    // =========================================================
    //  CONFIRMAR BORRADO (GET) -> página "¿Seguro?"
    // =========================================================
    public function confirmarBorrar(): void
    {
        $this->exigirLogin();
        $libro  = $this->libroDeLaUrl();
        $titulo = "Borrar libro";
        require "templates/libros/confirmar_borrar.php";
    }

    // =========================================================
    //  BORRAR (POST) -> DELETE
    //  Se borra por POST para que un simple enlace no pueda borrar.
    // =========================================================
    public function borrar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();
        $libro = $this->libroDeLaUrl();

        Libro::borrar($this->conexion, $libro->getId());
        $_SESSION['mensaje'] = "Libro \"{$libro->getTitulo()}\" borrado.";
        $this->redirigir("index.php");
    }

    // =========================================================
    //  404
    // =========================================================
    public function error404(): void
    {
        http_response_code(404);
        $titulo = "Página no encontrada";
        require "templates/404.php";
    }

    // =========================================================
    //  MÉTODOS PRIVADOS DE AYUDA (los usan varias acciones)
    // =========================================================

    // Lee los campos del formulario y los deja "limpios"
    private function leerFormulario(): array
    {
        return [
            'titulo'    => trim($_POST['titulo'] ?? ''),
            'autor'     => trim($_POST['autor'] ?? ''),
            'anio'      => trim($_POST['anio'] ?? ''),
            'precio'    => str_replace(',', '.', trim($_POST['precio'] ?? '')),  // acepta 12,50
            'genero_id' => (int) ($_POST['genero_id'] ?? 0),
            'prestado'  => isset($_POST['prestado']),   // checkbox: existe sólo si está marcado
        ];
    }

    // Devuelve un array de errores: ['campo' => 'mensaje']. Vacío = todo bien.
    private function validar(array $datos, int $idEditando): array
    {
        $errores = [];

        // Título: obligatorio, máx. 100, y que no esté repetido
        if ($datos['titulo'] === '') {
            $errores['titulo'] = "El título es obligatorio.";
        } elseif (strlen($datos['titulo']) > 100) {
            $errores['titulo'] = "El título no puede pasar de 100 caracteres.";
        } elseif (Libro::existeTitulo($this->conexion, $datos['titulo'], $idEditando)) {
            $errores['titulo'] = "Ya existe un libro con ese título.";
        }

        // Autor: obligatorio, sólo letras, espacios y puntos (expresión regular)
        if ($datos['autor'] === '') {
            $errores['autor'] = "El autor es obligatorio.";
        } elseif (!preg_match('/^[\p{L} .\-]+$/u', $datos['autor'])) {
            $errores['autor'] = "El autor sólo puede tener letras, espacios, puntos y guiones.";
        }

        // Año: número entero entre 1000 y el año actual
        $anioActual = (int) date('Y');
        $anio = filter_var($datos['anio'], FILTER_VALIDATE_INT,
                           ['options' => ['min_range' => 1000, 'max_range' => $anioActual]]);
        if ($anio === false) {
            $errores['anio'] = "El año debe ser un número entre 1000 y $anioActual.";
        }

        // Precio: número decimal mayor que 0
        $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
        if ($precio === false || $precio <= 0) {
            $errores['precio'] = "El precio debe ser un número mayor que 0.";
        }

        // Género: tiene que existir en la tabla generos
        if (!Genero::existe($this->conexion, $datos['genero_id'])) {
            $errores['genero_id'] = "Elige un género.";
        }

        return $errores;
    }

    // Lee ?id= de la URL, lo valida y busca el libro. Si algo falla -> 404
    private function libroDeLaUrl(): Libro
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $libro = ($id === false) ? null : Libro::buscarPorId($this->conexion, $id);

        if ($libro === null) {
            $this->error404();
            exit;
        }
        return $libro;
    }

    // Si no hay sesión iniciada, manda al login
    private function exigirLogin(): void
    {
        if (!isset($_SESSION['usuario'])) {
            $_SESSION['mensaje'] = "Tienes que iniciar sesión para hacer eso.";
            $this->redirigir("index.php?accion=login");
        }
    }

    // Las acciones que modifican la BD sólo se aceptan por POST
    private function exigirPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir("index.php");
        }
    }

    // PRG (Post/Redirect/Get): redirige y corta el script
    private function redirigir(string $url): void
    {
        header("Location: $url", true, 303);
        exit;
    }
}
