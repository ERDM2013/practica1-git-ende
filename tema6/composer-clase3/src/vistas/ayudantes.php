<?php

declare(strict_types=1);

// Funciones globales para las vistas. Se cargan con "files" en composer.json.

use App\Router\Router;

// Escapa un valor antes de imprimirlo dentro de HTML (evita XSS).
function e(mixed $valor): string
{
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
}

// URL interna de la aplicación, sea cual sea la carpeta donde esté instalada.
function url(string $ruta = ''): string
{
    return Router::url($ruta);
}

// Formato de dinero para pantalla: 1234.5 => "1.234,50 €"
function dinero(float $importe): string
{
    return number_format($importe, 2, ',', '.') . ' €';
}
