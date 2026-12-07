<?php

final class Sesion
{
    public static function iniciar(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public static function autenticada(): bool
    {
        self::iniciar();

        return isset($_SESSION['nic']);
    }

    public static function renovarSiExpirada(): void
    {
        self::iniciar();

        if (!self::autenticada()) {
            return;
        }

        if ((int) ($_SESSION['renovacion'] ?? 0) <= time()) {
            session_regenerate_id(true);
            $_SESSION['renovacion'] = time() + 600;
        }
    }

    public static function guardarCarrito(array $carrito): void
    {
        self::iniciar();
        $_SESSION['carrito'] = $carrito;
    }

    public static function recuperarCarrito(): array
    {
        self::iniciar();
        return $_SESSION['carrito'] ?? [];
    }
}
