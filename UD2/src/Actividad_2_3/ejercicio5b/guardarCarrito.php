<?php
session_start();

if (!isset($_SESSION['nic'])) {
    http_response_code(401);
    exit();
}

$carrito = json_decode(file_get_contents("php://input"), true);

if (!is_array($carrito)) {
    http_response_code(400);
    exit();
}

$_SESSION['carrito'] = $carrito;

http_response_code(204);