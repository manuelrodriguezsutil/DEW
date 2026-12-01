-- Base de datos, tabla y usuario para el formulario (ejecutar en phpMyAdmin o en la consola de MySQL)

CREATE DATABASE IF NOT EXISTS dew CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE dew;

-- Un campo por cada dato del formulario. El DNI es la clave primaria
CREATE TABLE IF NOT EXISTS usuarios (
    dni        CHAR(9)      NOT NULL PRIMARY KEY,
    nombre     VARCHAR(100) NOT NULL,
    apellido   VARCHAR(100) NOT NULL,
    fecha      DATE         NOT NULL,
    cp         CHAR(5)      NOT NULL,  -- texto para no perder el 0 inicial (01000)
    correo     VARCHAR(100) NOT NULL,
    telefono   VARCHAR(13)  NOT NULL,  -- admite +34 y un espacio
    movil      VARCHAR(13)  NOT NULL,
    tarjeta    VARCHAR(19)  NOT NULL,  -- 16 dígitos con o sin espacios
    iban       VARCHAR(29)  NOT NULL,  -- ES + 22 dígitos con o sin espacios
    contrasena VARCHAR(100) NOT NULL   -- en texto plano solo porque es un ejercicio
);

-- Usuario que usa PHP para conectarse (solo puede leer e insertar)
CREATE USER IF NOT EXISTS 'admin'@'localhost' IDENTIFIED BY '1234';
GRANT SELECT, INSERT ON dew.* TO 'admin'@'localhost';
