<?php

class Router
{
    private array $routes = [
        'GET' => [],
        'POST' => [],
    ];

    /**
     * Registra una ruta GET
     * 
     * @param string $path La ruta (ej: '/cuadrado')
     * @param callable|array $handler [ClaseControlador::class, 'metodo']
     */
    public function get(string $path, $handler): void
    {
        $this->routes['GET'][$this->normalizePath($path)] = $handler;
    }

    /**
     * Registra una ruta POST
     * 
     * @param string $path La ruta
     * @param callable|array $handler
     */
    public function post(string $path, $handler): void
    {
        $this->routes['POST'][$this->normalizePath($path)] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $path = parse_url($requestUri, PHP_URL_PATH);
        $path = $this->normalizePath($path);

        $handler = $this->routes[$method][$path] ?? null;

        if (!$handler) {
            http_response_code(404);
            echo "Página no encontrada";
            exit;
        }

        if (is_callable($handler)) {
            call_user_func($handler);
        } elseif (is_array($handler) && count($handler) === 2) {
            [$class, $method] = $handler;
            if (class_exists($class) && method_exists($class, $method)) {
                $controller = new $class();
                $controller->$method();
            } else {
                http_response_code(500);
                echo "Error: Controlador o método no encontrado";
            }
        } else {
            http_response_code(500);
            echo "Error interno del servidor";
        }
    }

    private function normalizePath(string $path): string
    {
        if ($path === '') {
            return '/';
        }
        if ($path !== '/' && substr($path, -1) === '/') {
            $path = rtrim($path, '/');
        }

        return $path;
    }
}
