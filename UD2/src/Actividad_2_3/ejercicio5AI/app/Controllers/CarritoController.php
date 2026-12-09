<?php

require_once __DIR__ . '/../Sesion.php';

final class CarritoController
{
    public function guardar(): void
    {
        if (!Sesion::autenticada()) {
            http_response_code(401);
            return;
        }

        $carrito = json_decode(
            file_get_contents('php://input'), true
        );

        if (!is_array($carrito)) {
            http_response_code(400);
            return;
        }

        Sesion::guardarCarrito($carrito);
    }
}