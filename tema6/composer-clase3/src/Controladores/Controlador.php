<?php

declare(strict_types=1);

namespace App\Controladores;

// Clase base: lo que necesitan todos los controladores para responder.
abstract class Controlador
{
    // Carga una vista dentro del layout. Cada clave de $datos será una variable de la vista.
    protected function render(string $vista, array $datos = [], int $codigo = 200): void
    {
        http_response_code($codigo);

        // Mensaje "flash": se guarda al redirigir y se muestra una sola vez.
        $mensaje = $_SESSION['mensaje'] ?? null;
        unset($_SESSION['mensaje']);

        $contenido = self::capturar(__DIR__ . '/../vistas/' . $vista . '.php', $datos);

        echo self::capturar(
            __DIR__ . '/../vistas/layout.php',
            $datos + ['mensaje' => $mensaje, 'contenido' => $contenido]
        );
    }

    // Ejecuta un archivo de vista con esas variables y devuelve el HTML que genera.
    // Vive en su propia función para que extract() no pise las variables de render().
    private static function capturar(string $archivoVista, array $variablesVista): string
    {
        extract($variablesVista, EXTR_SKIP);

        ob_start();
        require $archivoVista;

        return (string) ob_get_clean();
    }

    // Redirige a otra ruta de la aplicación y detiene el script.
    protected function redirigir(string $ruta, ?string $mensaje = null): never
    {
        if ($mensaje !== null) {
            $_SESSION['mensaje'] = $mensaje;
        }

        header('Location: ' . url($ruta));
        exit;
    }

    public function noEncontrado(): void
    {
        $this->render('errores/404', ['titulo' => 'Página no encontrada'], 404);
    }
}
