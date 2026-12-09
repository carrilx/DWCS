<?php

require_once __DIR__ . '/../Config/Database.php';
require_once __DIR__ . '/../Models/ProductoDAO.php';
require_once __DIR__ . '/../Sesion.php';

final class ProductoController
{
    public function mostrar(): void
    {
        if (!Sesion::autenticada()) {
            header('Location: index.php?pagina=login');
            exit;
        }

        Sesion::renovarSiExpirada();
        require __DIR__ . '/../Views/productos.php';
    }

    public function listarJson(): void
    {
        header('Content-Type: application/json; charset=utf-8');

        if (!Sesion::autenticada()) {
            http_response_code(401);
            echo json_encode(['error' => 'No autorizado'], JSON_UNESCAPED_UNICODE);
            return;
        }

        try {
            $productos = (new ProductoDAO(Database::connect()))->listar();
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
        } catch (PDOException | JsonException $exception) {
            error_log('Error al cargar productos: ' . $exception->getMessage());
            http_response_code(500);
            echo json_encode(
                ['error' => 'No se pudieron cargar los productos'],
                JSON_UNESCAPED_UNICODE
            );
        }
    }
}
