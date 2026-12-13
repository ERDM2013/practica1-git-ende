<?php
// =============================================================
//  PlantaController.php  ->  CONTROLADOR
// -------------------------------------------------------------
//  Cada método es una acción. Siempre hace lo mismo:
//    1. Lee los datos de la petición ($_GET / $_POST).
//    2. Pide al MODELO lo que necesita (leer o modificar datos).
//    3. O carga una VISTA pasándole variables, o redirige.
//  No contiene SQL ni HTML.
// =============================================================

class PlantaController
{
    private PDO $conexion;

    public function __construct(PDO $conexion)
    {
        $this->conexion = $conexion;
    }

    // ---------- index.php  (o ?accion=listar) ----------
    public function listar(): void
    {
        $plantas = Planta::todas($this->conexion);   // MODELO
        $soloPeligro = false;                         // la vista lo usa para decidir columnas/colores
        $mensaje = $_GET['mensaje'] ?? '';
        require "templates/listado.php";              // VISTA (ve $plantas, $soloPeligro, $mensaje)
    }

    // ---------- ?accion=peligro ----------
    public function listarEnPeligro(): void
    {
        $plantas = Planta::enPeligro($this->conexion);
        $soloPeligro = true;
        $mensaje = $_GET['mensaje'] ?? '';
        require "templates/listado.php";              // la MISMA vista, con otros datos
    }

    // ---------- ?accion=crear ----------
    public function crear(): void
    {
        require "templates/crear.php";                // sólo enseña el formulario
    }

    // ---------- ?accion=insertar  (llega por POST) ----------
    public function insertar(): void
    {
        $nombre      = trim($_POST['nombre'] ?? '');
        $pais        = trim($_POST['pais'] ?? '');
        $familia     = trim($_POST['familia'] ?? '');
        $color       = trim($_POST['color'] ?? '');
        $peligro     = isset($_POST['peligro']);      // checkbox: sólo llega si está marcado
        $descubridor = trim($_POST['descubridor'] ?? '');

        if ($nombre === '' || $pais === '') {
            $error = "El nombre y el país son obligatorios.";
            require "templates/crear.php";            // volvemos al formulario con el error
            return;
        }

        Planta::insertar($this->conexion, $nombre, $pais, $familia, $color, $peligro, $descubridor);

        $this->redirigir("index.php?mensaje=" . urlencode("Se ha añadido una planta a la base de datos correctamente."));
    }

    // ---------- ?accion=actualizar&id=3&peligro=1 ----------
    public function actualizar(): void
    {
        $id = $this->leerId();
        // Si ahora está en peligro (1) pasa a no estarlo, y al revés
        $nuevoPeligro = !(($_GET['peligro'] ?? '') === '1');

        Planta::cambiarPeligro($this->conexion, $id, $nuevoPeligro);

        $mensaje = $nuevoPeligro
            ? "Se ha añadido 1 planta a las plantas en peligro de extinción"
            : "Se ha cambiado el estado de 1 planta porque ya no está en peligro de extinción";
        $this->redirigir("index.php?mensaje=" . urlencode($mensaje));
    }

    // ---------- ?accion=eliminar&id=3 ----------
    public function eliminar(): void
    {
        $id = $this->leerId();
        Planta::eliminar($this->conexion, $id);
        $this->redirigir("index.php?accion=peligro&mensaje=" . urlencode("Se ha eliminado 1 planta porque se ha extinguido"));
    }

    // ---------- acción desconocida ----------
    public function error404(): void
    {
        http_response_code(404);
        require "templates/404.php";
    }

    // ---------- métodos de ayuda privados ----------

    // Lee el id de la URL. Si falta o no es un número -> 404 (era el TODO del original)
    private function leerId(): int
    {
        $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
        if ($id === false) {
            $this->error404();
            exit;
        }
        return $id;
    }

    // Redirección PRG: header + exit para que no se ejecute nada más
    private function redirigir(string $url): void
    {
        header("Location: $url", true, 303);
        exit;
    }
}
