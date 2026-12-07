<?php

declare(strict_types=1);

namespace App\Controladores;

use App\Modelos\Producto;
use App\Modelos\ProductoDAO;

final class ProductoControlador extends Controlador
{
    private ProductoDAO $dao;

    public function __construct()
    {
        $this->dao = new ProductoDAO();
    }

    // GET /productos  (y GET /productos?categoria=Monitores)
    public function index(): void
    {
        $categoria = trim((string) ($_GET['categoria'] ?? ''));
        $categoria = $categoria === '' ? null : $categoria;

        $this->render('productos/listado', [
            'titulo'     => 'Catálogo',
            'productos'  => $this->dao->todos($categoria),
            'categorias' => $this->dao->categorias(),
            'categoria'  => $categoria,
        ]);
    }

    // GET /productos/{id}
    public function ver(string $id): void
    {
        $producto = $this->dao->buscar((int) $id);

        if ($producto === null) {
            $this->noEncontrado();
            return;
        }

        $this->render('productos/detalle', [
            'titulo'   => $producto->nombre,
            'producto' => $producto,
        ]);
    }

    // GET /productos/nuevo
    public function crear(): void
    {
        $this->mostrarFormulario(
            'Nuevo producto',
            '/productos',
            ['nombre' => '', 'categoria' => '', 'precio' => '', 'stock' => '0']
        );
    }

    // POST /productos
    public function guardar(): void
    {
        [$datos, $errores] = $this->validar($_POST);

        if ($errores !== []) {
            $this->mostrarFormulario('Nuevo producto', '/productos', $datos, $errores);
            return;
        }

        $id = $this->dao->crear($this->construir(null, $datos));
        $this->redirigir('/productos/' . $id, 'Producto creado correctamente.');
    }

    // GET /productos/{id}/editar
    public function editar(string $id): void
    {
        $producto = $this->dao->buscar((int) $id);

        if ($producto === null) {
            $this->noEncontrado();
            return;
        }

        $this->mostrarFormulario('Editar producto', "/productos/$id/editar", [
            'nombre'    => $producto->nombre,
            'categoria' => $producto->categoria,
            'precio'    => number_format($producto->precio, 2, '.', ''),
            'stock'     => (string) $producto->stock,
        ]);
    }

    // POST /productos/{id}/editar
    public function actualizar(string $id): void
    {
        if ($this->dao->buscar((int) $id) === null) {
            $this->noEncontrado();
            return;
        }

        [$datos, $errores] = $this->validar($_POST);

        if ($errores !== []) {
            $this->mostrarFormulario('Editar producto', "/productos/$id/editar", $datos, $errores);
            return;
        }

        $this->dao->actualizar($this->construir((int) $id, $datos));
        $this->redirigir('/productos/' . $id, 'Producto actualizado correctamente.');
    }

    // POST /productos/{id}/eliminar
    public function eliminar(string $id): void
    {
        if ($this->dao->buscar((int) $id) === null) {
            $this->noEncontrado();
            return;
        }

        $this->dao->eliminar((int) $id);
        $this->redirigir('/productos', 'Producto eliminado.');
    }

    /**
     * @param array<string, string> $datos
     * @param array<string, string> $errores
     */
    private function mostrarFormulario(string $titulo, string $accion, array $datos, array $errores = []): void
    {
        $this->render('productos/formulario', [
            'titulo'     => $titulo,
            'accion'     => $accion,
            'datos'      => $datos,
            'errores'    => $errores,
            'categorias' => $this->dao->categorias(),
        ], $errores === [] ? 200 : 422);
    }

    /**
     * Limpia y valida lo que llega del formulario.
     *
     * @param  array<string, mixed> $entrada
     * @return array{0: array<string, string>, 1: array<string, string>}  [datos, errores]
     */
    private function validar(array $entrada): array
    {
        $datos = [
            'nombre'    => trim((string) ($entrada['nombre'] ?? '')),
            'categoria' => trim((string) ($entrada['categoria'] ?? '')),
            'precio'    => trim(str_replace(',', '.', (string) ($entrada['precio'] ?? ''))),
            'stock'     => trim((string) ($entrada['stock'] ?? '')),
        ];

        $errores = [];

        if ($datos['nombre'] === '' || mb_strlen($datos['nombre']) > 100) {
            $errores['nombre'] = 'El nombre es obligatorio (máximo 100 caracteres).';
        }
        if ($datos['categoria'] === '' || mb_strlen($datos['categoria']) > 50) {
            $errores['categoria'] = 'La categoría es obligatoria (máximo 50 caracteres).';
        }
        if (preg_match('/^\d{1,6}(\.\d{1,2})?$/', $datos['precio']) !== 1) {
            $errores['precio'] = 'El precio debe ser un número positivo con hasta 2 decimales.';
        }
        $opcionesStock = ['options' => ['min_range' => 0, 'max_range' => 1000000]];
        if (filter_var($datos['stock'], FILTER_VALIDATE_INT, $opcionesStock) === false) {
            $errores['stock'] = 'El stock debe ser un número entero entre 0 y 1.000.000.';
        }

        return [$datos, $errores];
    }

    /** @param array<string, string> $datos  datos ya validados */
    private function construir(?int $id, array $datos): Producto
    {
        return new Producto(
            $id,
            $datos['nombre'],
            $datos['categoria'],
            (float) $datos['precio'],
            (int) $datos['stock'],
        );
    }
}
