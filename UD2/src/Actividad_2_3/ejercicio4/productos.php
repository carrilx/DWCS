<?php

session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['nic'])) {
    http_response_code(401);
    echo json_encode(['error' => 'No autorizado'], JSON_UNESCAPED_UNICODE);
    exit;
}

require_once __DIR__ . '/funciones.php';
require_once __DIR__ . '/ProductoDAO.php';

try {
    $productos = (new ProductoDAO(conexion_bd()))->listar();

    $respuesta = array_map(
        static fn(Producto $producto): array => [
            'id' => $producto->id,
            'title' => $producto->nombre,
            'precio' => $producto->precio,
            'thumbnailUrl' => $producto->imagenUrl,
        ],
        $productos
    );

    echo json_encode(
        $respuesta,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR
    );
} catch (PDOException | JsonException $e) {
    error_log('Error al cargar productos: ' . $e->getMessage());
    http_response_code(500);
    echo json_encode(
        ['error' => 'No se pudieron cargar los productos'],
        JSON_UNESCAPED_UNICODE
    );
}