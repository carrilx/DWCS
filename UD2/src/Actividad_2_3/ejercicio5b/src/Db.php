<?php

class Db {
    private const DSN = "mysql:host=db;dbname=e_332;charset=utf8mb4";
    private const USER = "root";
    private const PASS = "root";
    private static ?PDO $conexion = null;

    public static function getConnection(): PDO {
        try {
            if (self::$conexion === null) {
                self::$conexion = new PDO(
                    self::DSN,
                    self::USER,
                    self::PASS
                );
            }
            return self::$conexion;
            
        } catch (PDOException $e) {
            error_log("Error de conexión: " . $e->getMessage());
            throw $e;
        }
    }
}