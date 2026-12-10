<?php
session_start();

if (!isset($_SESSION['nic'])) {
    http_response_code(401);
    exit();
}

header("Content-Type: application/json");

echo json_encode($_SESSION['carrito'] ?? []);