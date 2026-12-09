<?php

final readonly class Producto
{
    public function __construct(
        public int $id,
        public string $nombre,
        public string $precio,
        public string $imagenUrl
    ) {}
}
