<?php

declare(strict_types=1);

namespace App\Router;

final class Router
{
    /** @var array<string, array<string, array{0: class-string, 1: string}>> */
    private array $rutas = [];

    /** @var array{0: class-string, 1: string}|null */
    private ?array $accionNoEncontrado = null;

    /** @param array{0: class-string, 1: string} $accion */
    public function get(string $patron, array $accion): void
    {
        $this->registrar('GET', $patron, $accion);
    }

    /** @param array{0: class-string, 1: string} $accion */
    public function post(string $patron, array $accion): void
    {
        $this->registrar('POST', $patron, $accion);
    }

    /** @param array{0: class-string, 1: string} $accion */
    public function siNoExiste(array $accion): void
    {
        $this->accionNoEncontrado = $accion;
    }

    // Convierte /productos/{id} en la expresión regular #^/productos/(?P<id>[^/]+)$#
    private function registrar(string $metodo, string $patron, array $accion): void
    {
        $expresion = '#^' . preg_replace('#\{(\w+)\}#', '(?P<$1>[^/]+)', $patron) . '$#';
        $this->rutas[$metodo][$expresion] = $accion;
    }

    public function despachar(string $metodo, string $uri): void
    {
        $ruta = self::rutaDe($uri);

        foreach ($this->rutas[$metodo] ?? [] as $expresion => [$clase, $accion]) {
            if (preg_match($expresion, $ruta, $coincidencias) === 1) {
                // Nos quedamos solo con los parámetros con nombre: ['id' => '3']
                $parametros = array_filter($coincidencias, 'is_string', ARRAY_FILTER_USE_KEY);
                (new $clase())->$accion(...$parametros);
                return;
            }
        }

        if ($this->accionNoEncontrado === null) {
            http_response_code(404);
            echo 'Página no encontrada';
            return;
        }

        [$clase, $accion] = $this->accionNoEncontrado;
        (new $clase())->$accion();
    }

    // Carpeta donde está instalada la aplicación: '' en la raíz, '/mvc-tienda' en htdocs.
    public static function base(): string
    {
        $directorio = dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php');

        return rtrim(str_replace('\\', '/', $directorio), '/');
    }

    // Construye una URL interna: Router::url('/productos') => '/mvc-tienda/productos'
    public static function url(string $ruta = ''): string
    {
        return self::base() . '/' . ltrim($ruta, '/');
    }

    // Quita la carpeta base y la query string: '/mvc-tienda/productos/3?x=1' => '/productos/3'
    private static function rutaDe(string $uri): string
    {
        $ruta = (string) parse_url($uri, PHP_URL_PATH);
        $base = self::base();

        if ($base !== '' && str_starts_with($ruta, $base)) {
            $ruta = substr($ruta, strlen($base));
        }

        $ruta = '/' . trim($ruta, '/');

        return $ruta === '/index.php' ? '/' : $ruta;
    }
}
