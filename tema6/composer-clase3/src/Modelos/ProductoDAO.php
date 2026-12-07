<?php

declare(strict_types=1);

namespace App\Modelos;

use App\Config\Database;
use PDO;

// Acceso a datos de la tabla productos. Es la ÚNICA clase que escribe SQL.
final class ProductoDAO
{
    private const COLUMNAS = 'id, nombre, categoria, precio, stock';

    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        $this->pdo = $pdo ?? Database::getConnection();
    }

    /** @return Producto[] */
    public function todos(?string $categoria = null): array
    {
        if ($categoria === null) {
            $sentencia = $this->pdo->query(
                'SELECT ' . self::COLUMNAS . ' FROM productos ORDER BY nombre'
            );
        } else {
            $sentencia = $this->pdo->prepare(
                'SELECT ' . self::COLUMNAS . ' FROM productos
                 WHERE categoria = :categoria ORDER BY nombre'
            );
            $sentencia->execute(['categoria' => $categoria]);
        }

        $productos = [];
        foreach ($sentencia->fetchAll() as $fila) {
            $productos[] = Producto::desdeFila($fila);
        }

        return $productos;
    }

    public function buscar(int $id): ?Producto
    {
        $sentencia = $this->pdo->prepare(
            'SELECT ' . self::COLUMNAS . ' FROM productos WHERE id = :id'
        );
        $sentencia->execute(['id' => $id]);
        $fila = $sentencia->fetch();

        return $fila === false ? null : Producto::desdeFila($fila);
    }

    /** @return string[] */
    public function categorias(): array
    {
        return $this->pdo
            ->query('SELECT DISTINCT categoria FROM productos ORDER BY categoria')
            ->fetchAll(PDO::FETCH_COLUMN);
    }

    // Inserta el producto y devuelve el id que ha generado la base de datos.
    public function crear(Producto $producto): int
    {
        $sentencia = $this->pdo->prepare(
            'INSERT INTO productos (nombre, categoria, precio, stock)
             VALUES (:nombre, :categoria, :precio, :stock)'
        );
        $sentencia->execute([
            'nombre'    => $producto->nombre,
            'categoria' => $producto->categoria,
            'precio'    => $producto->precio,
            'stock'     => $producto->stock,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function actualizar(Producto $producto): void
    {
        $sentencia = $this->pdo->prepare(
            'UPDATE productos
             SET nombre = :nombre, categoria = :categoria, precio = :precio, stock = :stock
             WHERE id = :id'
        );
        $sentencia->execute([
            'nombre'    => $producto->nombre,
            'categoria' => $producto->categoria,
            'precio'    => $producto->precio,
            'stock'     => $producto->stock,
            'id'        => $producto->id,
        ]);
    }

    public function eliminar(int $id): void
    {
        $sentencia = $this->pdo->prepare('DELETE FROM productos WHERE id = :id');
        $sentencia->execute(['id' => $id]);
    }
}
