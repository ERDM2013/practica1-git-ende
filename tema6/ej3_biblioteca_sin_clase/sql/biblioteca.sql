-- =============================================================
--  BD del ejercicio 1: biblioteca
--  Importar en phpMyAdmin (pestaña Importar) o pegar en la pestaña SQL
-- =============================================================
SET NAMES utf8mb4;
DROP DATABASE IF EXISTS biblioteca;
CREATE DATABASE biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE biblioteca;

-- Tabla "padre": los géneros (para el <select> del formulario y del filtro)
CREATE TABLE generos (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
);

-- Tabla "hija": cada libro pertenece a un género (clave ajena genero_id)
CREATE TABLE libros (
    id INT NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(100) NOT NULL,
    autor VARCHAR(100) NOT NULL,
    anio INT NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    genero_id INT NOT NULL,
    prestado BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id),
    FOREIGN KEY (genero_id) REFERENCES generos(id)
);

-- Usuarios para el login. La contraseña de "admin" es 1234 (guardada con password_hash)
CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO generos (nombre) VALUES ('Novela'), ('Fantasía'), ('Ciencia ficción'), ('Ensayo'), ('Poesía');

INSERT INTO libros (titulo, autor, anio, precio, genero_id, prestado) VALUES
('Cien años de soledad', 'Gabriel García Márquez', 1967, 19.90, 1, FALSE),
('La sombra del viento', 'Carlos Ruiz Zafón', 2001, 21.50, 1, TRUE),
('El nombre del viento', 'Patrick Rothfuss', 2007, 24.95, 2, FALSE),
('El Hobbit', 'J. R. R. Tolkien', 1937, 12.00, 2, TRUE),
('Dune', 'Frank Herbert', 1965, 22.00, 3, FALSE),
('Fundación', 'Isaac Asimov', 1951, 10.50, 3, FALSE),
('Sapiens', 'Yuval Noah Harari', 2011, 23.90, 4, TRUE),
('Veinte poemas de amor', 'Pablo Neruda', 1924, 8.50, 5, FALSE);

INSERT INTO usuarios (usuario, password) VALUES
('admin', '$2y$10$Ejgq9Xb6.Ssnok0JZ1CIAOPtTUoc6u8gW8oF.Zg3CU4FnuDlbWMDC');
