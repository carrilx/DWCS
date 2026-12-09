<?php

$pagina = $_GET['pagina'] ?? 'login';

switch ($pagina) {
    case 'login':
        require_once __DIR__ . '/app/Controllers/AutenticacionController.php';
        (new AutenticacionController())->login();
        break;

    case 'registro':
        require_once __DIR__ . '/app/Controllers/AutenticacionController.php';
        (new AutenticacionController())->registro();
        break;

    case 'tienda':
        require_once __DIR__ . '/app/Controllers/ProductoController.php';
        (new ProductoController())->mostrar();
        break;

    case 'productos':
        require_once __DIR__ . '/app/Controllers/ProductoController.php';
        (new ProductoController())->listarJson();
        break;
    case 'carrito':
        require_once __DIR__ . '/app/Controllers/CarritoController.php';
        (new CarritoController())->guardar();
        break;

    default:
        http_response_code(404);
        echo 'Página no encontrada.';
}
