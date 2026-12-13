-- =============================================================
--  BD del ejercicio 2: videojuegos
-- =============================================================
SET NAMES utf8mb4;
DROP DATABASE IF EXISTS videojuegos;
CREATE DATABASE videojuegos CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE videojuegos;

CREATE TABLE plataformas (
    id INT NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(50) NOT NULL,
    PRIMARY KEY (id)
);

CREATE TABLE juegos (
    id INT NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(100) NOT NULL,
    plataforma_id INT NOT NULL,
    fecha_lanzamiento DATE NOT NULL,
    precio DECIMAL(6,2) NOT NULL,
    pegi INT NOT NULL,                       -- 3, 7, 12, 16 o 18
    multijugador BOOLEAN NOT NULL DEFAULT FALSE,
    PRIMARY KEY (id),
    FOREIGN KEY (plataforma_id) REFERENCES plataformas(id)
);

-- usuario admin / contraseña 1234
CREATE TABLE usuarios (
    id INT NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO plataformas (nombre) VALUES ('PC'), ('PlayStation 5'), ('Nintendo Switch'), ('Xbox Series');

INSERT INTO juegos (titulo, plataforma_id, fecha_lanzamiento, precio, pegi, multijugador) VALUES
('Minecraft', 1, '2011-11-18', 26.95, 7, TRUE),
('Stardew Valley', 1, '2016-02-26', 13.99, 7, TRUE),
('Hades', 1, '2020-09-17', 24.50, 12, FALSE),
('Celeste', 3, '2018-01-25', 19.99, 7, FALSE),
('Mario Kart 8 Deluxe', 3, '2017-04-28', 59.99, 3, TRUE),
('Zelda: Tears of the Kingdom', 3, '2023-05-12', 69.99, 12, FALSE),
('Spider-Man 2', 2, '2023-10-20', 79.99, 16, FALSE),
('Gran Turismo 7', 2, '2022-03-04', 69.99, 3, TRUE),
('Elden Ring', 2, '2022-02-25', 59.99, 16, TRUE),
('Halo Infinite', 4, '2021-12-08', 0.00, 16, TRUE),
('Forza Horizon 5', 4, '2021-11-09', 69.99, 3, TRUE),
('Hollow Knight', 1, '2017-02-24', 14.99, 7, FALSE);

INSERT INTO usuarios (usuario, password) VALUES
('admin', '$2y$10$Ejgq9Xb6.Ssnok0JZ1CIAOPtTUoc6u8gW8oF.Zg3CU4FnuDlbWMDC');
