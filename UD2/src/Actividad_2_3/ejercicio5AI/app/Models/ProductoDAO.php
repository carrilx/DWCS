<?php

require_once __DIR__ . '/Producto.php';

final class ProductoDAO
{
    public function __construct(private PDO $conexion) {}

    /** @return Producto[] */
    public function listar(): array
    {
        $filas = $this->conexion
            ->query(
                'SELECT id, nombre, precio, imagen_url
                 FROM PRODUCTO
                 ORDER BY id'
            )
            ->fetchAll();

        return array_map(
            static fn(array $fila): Producto => new Producto(
                (int) $fila['id'],
                (string) $fila['nombre'],
                (string) $fila['precio'],
                (string) $fila['imagen_url']
            ),
            $filas
        );
    }
}
