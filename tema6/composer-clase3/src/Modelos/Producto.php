<?php

declare(strict_types=1);

namespace App\Modelos;

// Entidad: un objeto que representa una fila de la tabla productos.
final class Producto
{
    public function __construct(
        public readonly ?int $id,
        public readonly string $nombre,
        public readonly string $categoria,
        public readonly float $precio,
        public readonly int $stock,
    ) {
    }

    // PDO devuelve cada columna como texto (DECIMAL) o entero: aquí fijamos los tipos.
    /** @param array<string, mixed> $fila */
    public static function desdeFila(array $fila): self
    {
        return new self(
            (int) $fila['id'],
            (string) $fila['nombre'],
            (string) $fila['categoria'],
            (float) $fila['precio'],
            (int) $fila['stock'],
        );
    }
}
