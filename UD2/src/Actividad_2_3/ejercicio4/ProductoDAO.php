<?php

require_once __DIR__ . '/Producto.php';

final class ProductoDAO
{
    public function __construct(private PDO $conexion) {}

    /** @return Producto[] */
    public function listar(): array
    {
        $sql = '
            SELECT id, nombre, precio, imagen_url
            FROM PRODUCTO
            ORDER BY id
        ';

        $filas = $this->conexion
            ->query($sql)
            ->fetchAll(PDO::FETCH_ASSOC);

        $productos = [];

        foreach ($filas as $fila) {
            $productos[] = new Producto(
                (int) $fila['id'],
                (string) $fila['nombre'],
                (string) $fila['precio'],
                (string) $fila['imagen_url']
            );
        }

        return $productos;
    }
}