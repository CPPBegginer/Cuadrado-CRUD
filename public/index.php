<?php
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Router.php';

// Autoload simple para cargar controladores y modelos
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/' . $class . '.php',
        __DIR__ . '/../core/' . $class . '.php',
    ];
    foreach ($paths as $file) {
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
});

$router = new Router();

// Define rutas (como ya viste)
$router->get('/', [ControllerCuadrado::class, 'index']);
$router->get('/cuadrado', [ControllerCuadrado::class, 'index']);
$router->get('/cuadrado/create', [ControllerCuadrado::class, 'create']);
$router->post('/cuadrado/store', [ControllerCuadrado::class, 'store']);
$router->get('/cuadrado/show', [ControllerCuadrado::class, 'show']);
$router->get('/cuadrado/edit', [ControllerCuadrado::class, 'edit']);
$router->post('/cuadrado/update', [ControllerCuadrado::class, 'update']);
$router->post('/cuadrado/destroy', [ControllerCuadrado::class, 'destroy']);

$router->dispatch();
