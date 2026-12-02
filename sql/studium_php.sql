-- crear la bd (si ya existe, no hace nada)
CREATE SCHEMA IF NOT EXISTS studium_php
    CHARSET utf8mb4
    COLLATE utf8mb4_spanish_ci;

-- usar la bd
USE studium_php;

-- borrar tablas si existen (orden inverso por las claves ajenas)
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS regalos;
DROP TABLE IF EXISTS reyes;
DROP TABLE IF EXISTS ninos;

-- crear tabla ninos
CREATE TABLE ninos (
    idNino INT AUTO_INCREMENT,
    nombreNino VARCHAR(45) NOT NULL,
    apellidosNino VARCHAR(100) NOT NULL,
    fechaNacimientoNino DATE NOT NULL,
    esBuenoNino TINYINT(1) NOT NULL,
    PRIMARY KEY (idNino)
);

-- crear tabla reyes
CREATE TABLE reyes (
    idRey INT AUTO_INCREMENT,
    nombreRey VARCHAR(45) NOT NULL,
    PRIMARY KEY (idRey)
);

-- crear tabla regalos
CREATE TABLE regalos (
    idRegalo INT AUTO_INCREMENT,
    nombreRegalo VARCHAR(100) NOT NULL,
    precioRegalo DECIMAL(6, 2) NOT NULL,
    idReyFK INT NOT NULL,
    PRIMARY KEY (idRegalo),
    FOREIGN KEY (idReyFK) REFERENCES reyes (idRey)
);

-- crear tabla pedidos (relación N:M entre ninos y regalos)
CREATE TABLE pedidos (
    idNinoFK INT NOT NULL,
    idRegaloFK INT NOT NULL,
    PRIMARY KEY (idNinoFK, idRegaloFK),
    FOREIGN KEY (idNinoFK) REFERENCES ninos (idNino),
    FOREIGN KEY (idRegaloFK) REFERENCES regalos (idRegalo)
);

-- datos ninos (1 = bueno, 0 = malo)
INSERT INTO ninos (idNino, nombreNino, apellidosNino, fechaNacimientoNino, esBuenoNino) VALUES
    (1, 'Alberto', 'Alcántara', '2016-10-13', 0),
    (2, 'Beatriz', 'Bueno', '2010-04-18', 1),
    (3, 'Carlos', 'Crespo', '2020-12-01', 1),
    (4, 'Diana', 'Domínguez', '2013-09-02', 0),
    (5, 'Emilio', 'Enamorado', '2018-08-12', 1),
    (6, 'Francisca', 'Fernández', '2012-07-28', 1);

-- datos reyes
INSERT INTO reyes (idRey, nombreRey) VALUES
    (1, 'Melchor'),
    (2, 'Gaspar'),
    (3, 'Baltasar');

-- datos regalos (el rey asignado es inventado)
INSERT INTO regalos (idRegalo, nombreRegalo, precioRegalo, idReyFK) VALUES
    (1, 'Aula de ciencia: Robot Mini ERP', 159.95, 1),
    (2, 'Carbón', 0.00, 3),
    (3, 'Cochecito Classic', 99.95, 2),
    (4, 'Consola PS5 1 TB', 549.90, 1),
    (5, 'Lego Villa familiar modular', 64.99, 2),
    (6, 'Magia Borrás Clásica 150 trucos con luz', 32.95, 3),
    (7, 'Meccano Excavadora construcción', 30.99, 1),
    (8, 'Nenuco Hace pompas', 29.95, 2),
    (9, 'Peluche delfín rosa', 34.00, 3),
    (10, 'Pequeordenador', 22.95, 1),
    (11, 'Robot Coji', 69.95, 2),
    (12, 'Telescopio astronómico terrestre', 72.00, 3),
    (13, 'Twister', 17.95, 3);

-- datos pedidos (inventados)
INSERT INTO pedidos (idNinoFK, idRegaloFK) VALUES
    (1, 4), (1, 13),
    (2, 1), (2, 6), (2, 12),
    (3, 3), (3, 8),
    (4, 7), (4, 11),
    (5, 5), (5, 9), (5, 10),
    (6, 12), (6, 13);
