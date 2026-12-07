-- Base de datos para el ejericio
CREATE DATABASE IF NOT EXISTS e_332;
USE e_332;
CREATE TABLE IF NOT EXISTS USUARIO(
    nic VARCHAR(30) PRIMARY KEY,
    nombre VARCHAR(60) NOT NULL,
    apellido1 VARCHAR(100) NOT NULL,
    apellido2 VARCHAR(100),
    mail VARCHAR(320) NOT NULL,
    pass CHAR(40) NOT NULL
);

CREATE TABLE IF NOT EXISTS PRODUCTO (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(120) NOT NULL,
    precio DECIMAL(10, 2) UNSIGNED NOT NULL,
    imagen_url VARCHAR(2048) NOT NULL,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO PRODUCTO (id, nombre, precio, imagen_url) VALUES
    (1, 'Café', 500.00, 'https://picsum.photos/id/0/600'),
    (2, 'Pizza', 300.00, 'https://picsum.photos/id/10/600'),
    (3, 'Agua', 100.00, 'https://picsum.photos/id/20/600'),
    (4, 'Sandía', 50.00, 'https://picsum.photos/id/30/600'),
    (5, 'Mango', 10.00, 'https://picsum.photos/id/40/600'),
    (6, 'Chela', 150.00, 'https://picsum.photos/id/50/600')
ON DUPLICATE KEY UPDATE
    nombre = VALUES(nombre),
    precio = VALUES(precio),
    imagen_url = VALUES(imagen_url);
