<?php

declare(strict_types=1);

namespace App\Controladores;

use Throwable;

final class ErrorControlador extends Controlador
{
    // Respuesta 500: el detalle técnico va al registro del servidor, nunca a la pantalla.
    public function fallo(Throwable $e): void
    {
        error_log(get_class($e) . ': ' . $e->getMessage());

        $this->render('errores/500', ['titulo' => 'Error del servidor'], 500);
    }
}
