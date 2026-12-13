<?php
// =============================================================
//  JuegoController.php  ->  CONTROLADOR (con clase)
// -------------------------------------------------------------
//  Cada método público = una acción del router.
//  Patrón: login? -> leer/validar -> MODELO -> VISTA o redirigir
// =============================================================

class JuegoController
{
    // Constantes de CLASE: se usan con self::JUEGOS_POR_PAGINA
    const JUEGOS_POR_PAGINA = 5;
    const PEGI_VALIDOS = [3, 7, 12, 16, 18];

    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // =========================================================
    //  LISTADO con filtros y PAGINACIÓN
    // =========================================================
    public function listar(): void
    {
        $filtros = $this->leerFiltros();

        // --- Paginación ---
        $total = Juego::contar($this->conexion, $filtros);
        $totalPaginas = max(1, (int) ceil($total / self::JUEGOS_POR_PAGINA));
        $pagina = (int) ($_GET['pagina'] ?? 1);
        if ($pagina < 1) {
            $pagina = 1;
        }
        if ($pagina > $totalPaginas) {
            $pagina = $totalPaginas;
        }

        $juegos = Juego::pagina($this->conexion, $filtros, $pagina, self::JUEGOS_POR_PAGINA);
        $plataformas = Plataforma::todas($this->conexion);

        // Para que los enlaces de página y del CSV conserven los filtros
        $queryFiltros = http_build_query([
            'buscar'     => $filtros['buscar'],
            'plataforma' => $filtros['plataforma'],
            'precioMax'  => $filtros['precioMax'],
            'multi'      => $filtros['soloMulti'] ? 1 : 0,
        ]);

        $titulo = "Videojuegos";
        require "templates/juegos/listado.php";
    }

    // =========================================================
    //  DESCARGAR CSV (cabeceras HTTP)
    // =========================================================
    public function descargarCsv(): void
    {
        $juegos = Juego::todos($this->conexion, $this->leerFiltros());

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="videojuegos.csv"');

        $salida = fopen('php://output', 'w');
        fwrite($salida, "\xEF\xBB\xBF");    // BOM para que Excel lea las tildes
        fputcsv($salida, ['Título', 'Plataforma', 'Lanzamiento', 'Precio', 'PEGI', 'Multijugador'], ';');
        foreach ($juegos as $j) {
            fputcsv($salida, [$j->getTitulo(), $j->getPlataforma(), $j->getFechaLanzamiento(),
                              $j->getPrecio(), $j->getPegi(), $j->getMultijugador() ? 'Sí' : 'No'], ';');
        }
        fclose($salida);
        exit;
    }

    // =========================================================
    //  DETALLE
    // =========================================================
    public function ver(): void
    {
        $juego = $this->juegoDeLaUrl();
        $titulo = $juego->getTitulo();
        require "templates/juegos/ver.php";
    }

    // =========================================================
    //  CREAR / GUARDAR
    // =========================================================
    public function crear(): void
    {
        $this->exigirLogin();
        $datos = ['titulo' => '', 'plataforma_id' => 0, 'fecha_lanzamiento' => '',
                  'precio' => '', 'pegi' => 0, 'multijugador' => false];
        $this->mostrarFormulario($datos, [], "index.php?accion=guardar", "Nuevo videojuego");
    }

    public function guardar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();

        $datos   = $this->leerFormulario();
        $errores = $this->validar($datos, 0);

        if (count($errores) > 0) {
            $this->mostrarFormulario($datos, $errores, "index.php?accion=guardar", "Nuevo videojuego");
            return;
        }

        Juego::insertar($this->conexion, $datos);
        $_SESSION['mensaje'] = "Juego \"{$datos['titulo']}\" añadido.";
        $this->redirigir("index.php");
    }

    // =========================================================
    //  EDITAR / ACTUALIZAR
    // =========================================================
    public function editar(): void
    {
        $this->exigirLogin();
        $juego = $this->juegoDeLaUrl();

        // El formulario trabaja con un ARRAY $datos: pasamos el objeto a array
        $datos = [
            'titulo'            => $juego->getTitulo(),
            'plataforma_id'     => $juego->getPlataformaId(),
            'fecha_lanzamiento' => $juego->getFechaLanzamiento(),
            'precio'            => $juego->getPrecio(),
            'pegi'              => $juego->getPegi(),
            'multijugador'      => $juego->getMultijugador(),
        ];
        $this->mostrarFormulario($datos, [], "index.php?accion=actualizar&id=" . $juego->getId(), "Editar videojuego");
    }

    public function actualizar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();
        $juego = $this->juegoDeLaUrl();

        $datos   = $this->leerFormulario();
        $errores = $this->validar($datos, $juego->getId());

        if (count($errores) > 0) {
            $this->mostrarFormulario($datos, $errores, "index.php?accion=actualizar&id=" . $juego->getId(), "Editar videojuego");
            return;
        }

        Juego::actualizar($this->conexion, $juego->getId(), $datos);
        $_SESSION['mensaje'] = "Juego \"{$datos['titulo']}\" actualizado.";
        $this->redirigir("index.php?accion=ver&id=" . $juego->getId());
    }

    // =========================================================
    //  CAMBIAR multijugador
    // =========================================================
    public function cambiarMultijugador(): void
    {
        $this->exigirLogin();
        $juego = $this->juegoDeLaUrl();
        Juego::cambiarMultijugador($this->conexion, $juego->getId());
        $_SESSION['mensaje'] = "Cambiado el modo multijugador de \"{$juego->getTitulo()}\".";
        $this->redirigir("index.php");
    }

    // =========================================================
    //  BORRAR (confirmación GET + borrado POST)
    // =========================================================
    public function confirmarBorrar(): void
    {
        $this->exigirLogin();
        $juego = $this->juegoDeLaUrl();
        $titulo = "Borrar videojuego";
        require "templates/juegos/confirmar_borrar.php";
    }

    public function borrar(): void
    {
        $this->exigirLogin();
        $this->exigirPost();
        $juego = $this->juegoDeLaUrl();
        Juego::borrar($this->conexion, $juego->getId());
        $_SESSION['mensaje'] = "Juego \"{$juego->getTitulo()}\" borrado.";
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

    // =============================================================
    //  MÉTODOS PRIVADOS DE AYUDA
    // =============================================================

    private function leerFiltros(): array
    {
        $precioMax = trim($_GET['precioMax'] ?? '');
        if ($precioMax !== '' && filter_var($precioMax, FILTER_VALIDATE_FLOAT) === false) {
            $precioMax = '';   // si no es número, lo ignoramos
        }
        return [
            'buscar'     => trim($_GET['buscar'] ?? ''),
            'plataforma' => (int) ($_GET['plataforma'] ?? 0),
            'precioMax'  => $precioMax,
            'soloMulti'  => ($_GET['multi'] ?? '') === '1',
        ];
    }

    private function leerFormulario(): array
    {
        return [
            'titulo'            => trim($_POST['titulo'] ?? ''),
            'plataforma_id'     => (int) ($_POST['plataforma_id'] ?? 0),
            'fecha_lanzamiento' => trim($_POST['fecha_lanzamiento'] ?? ''),
            'precio'            => str_replace(',', '.', trim($_POST['precio'] ?? '')),
            'pegi'              => (int) ($_POST['pegi'] ?? 0),
            'multijugador'      => isset($_POST['multijugador']),
        ];
    }

    private function validar(array $datos, int $idEditando): array
    {
        $errores = [];

        if ($datos['titulo'] === '') {
            $errores['titulo'] = "El título es obligatorio.";
        } elseif (mb_strlen($datos['titulo']) < 2 || mb_strlen($datos['titulo']) > 100) {
            $errores['titulo'] = "El título debe tener entre 2 y 100 caracteres.";
        }

        if (!Plataforma::existe($this->conexion, $datos['plataforma_id'])) {
            $errores['plataforma_id'] = "Elige una plataforma.";
        } elseif (!isset($errores['titulo']) && Juego::existe($this->conexion, $datos['titulo'], $datos['plataforma_id'], $idEditando)) {
            $errores['titulo'] = "Ese juego ya existe en esa plataforma.";
        }

        // Fecha AAAA-MM-DD real (checkdate comprueba mes, día, año)
        $partes = explode('-', $datos['fecha_lanzamiento']);
        if (count($partes) !== 3 || !checkdate((int) $partes[1], (int) $partes[2], (int) $partes[0])) {
            $errores['fecha_lanzamiento'] = "Escribe una fecha válida.";
        } elseif ($datos['fecha_lanzamiento'] < '1970-01-01') {
            $errores['fecha_lanzamiento'] = "La fecha no puede ser anterior a 1970.";
        }

        $precio = filter_var($datos['precio'], FILTER_VALIDATE_FLOAT);
        if ($precio === false || $precio < 0 || $precio > 999) {
            $errores['precio'] = "El precio debe ser un número entre 0 y 999.";
        }

        if (!in_array($datos['pegi'], self::PEGI_VALIDOS)) {
            $errores['pegi'] = "Elige una clasificación PEGI.";
        }

        return $errores;
    }

    private function mostrarFormulario(array $datos, array $errores, string $accionFormulario, string $titulo): void
    {
        $plataformas = Plataforma::todas($this->conexion);
        $pegis = self::PEGI_VALIDOS;
        require "templates/juegos/formulario.php";
    }

    private function juegoDeLaUrl(): Juego
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        $juego = ($id === false) ? null : Juego::buscarPorId($this->conexion, $id);
        if ($juego === null) {
            $this->error404();
            exit;
        }
        return $juego;
    }

    private function exigirLogin(): void
    {
        if (!isset($_SESSION['usuario'])) {
            $_SESSION['mensaje'] = "Tienes que iniciar sesión para hacer eso.";
            $this->redirigir("index.php?accion=login");
        }
    }

    private function exigirPost(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirigir("index.php");
        }
    }

    private function redirigir(string $url): void
    {
        header("Location: $url", true, 303);
        exit;
    }
}
