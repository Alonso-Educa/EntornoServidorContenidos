-- Campeonato de carreras de Vice City
-- Cada importación restaura el estado de partida de las tablas del examen.
-- La aplicación carga el catálogo de pilotos y equipos desde PHP.
SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS vice_city
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_spanish_ci;

CREATE USER IF NOT EXISTS 'vice_city'@'localhost'
  IDENTIFIED BY 'carreras2027';

GRANT SELECT, INSERT, UPDATE, DELETE ON vice_city.* TO 'vice_city'@'localhost';

USE vice_city;

DROP TABLE IF EXISTS inscripciones;
DROP TABLE IF EXISTS equipos;
DROP TABLE IF EXISTS pilotos;
DROP TABLE IF EXISTS carreras;

CREATE TABLE carreras (
  id INT PRIMARY KEY AUTO_INCREMENT,
  nombre VARCHAR(80) NOT NULL,
  barrio VARCHAR(40) NOT NULL,
  fecha DATE NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE pilotos (
  codigo CHAR(3) PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL,
  apellidos VARCHAR(80) NOT NULL,
  especialidad ENUM('velocidad', 'derrape', 'mecánica') NOT NULL
) ENGINE=InnoDB;

CREATE TABLE equipos (
  codigo VARCHAR(15) PRIMARY KEY,
  piloto_principal CHAR(3) NOT NULL,
  copiloto CHAR(3) NOT NULL,
  lema VARCHAR(150) NOT NULL,
  CONSTRAINT fk_equipo_principal
    FOREIGN KEY (piloto_principal) REFERENCES pilotos (codigo),
  CONSTRAINT fk_equipo_copiloto
    FOREIGN KEY (copiloto) REFERENCES pilotos (codigo),
  CONSTRAINT ck_equipo_pilotos_distintos
    CHECK (piloto_principal <> copiloto)
) ENGINE=InnoDB;

CREATE TABLE inscripciones (
  carrera_id INT NOT NULL,
  equipo VARCHAR(15) NOT NULL,
  fila TINYINT UNSIGNED DEFAULT NULL,
  columna TINYINT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (carrera_id, equipo),
  UNIQUE KEY uq_garaje_carrera (carrera_id, fila, columna),
  CONSTRAINT fk_inscripcion_carrera
    FOREIGN KEY (carrera_id) REFERENCES carreras (id),
  CONSTRAINT fk_inscripcion_equipo
    FOREIGN KEY (equipo) REFERENCES equipos (codigo),
  CONSTRAINT ck_posicion_garaje
    CHECK (
      (fila IS NULL AND columna IS NULL)
      OR (fila IS NOT NULL AND columna IS NOT NULL
          AND fila BETWEEN 0 AND 3 AND columna BETWEEN 0 AND 4)
    )
) ENGINE=InnoDB;

INSERT INTO carreras (id, nombre, barrio, fecha) VALUES
  (1, 'Gran Premio del Puerto', 'Puerto', '2027-01-30'),
  (2, 'Noche de Neón', 'Centro', '2027-02-27'),
  (3, 'Vuelta al Muelle Norte', 'Puerto', '2027-03-12'),
  (4, 'Trofeo de la Avenida', 'Centro', '2027-04-10'),
  (5, 'Desafío de Ocean Beach', 'Ocean Beach', '2027-05-08'),
  (6, 'Copa de Little Havana', 'Little Havana', '2027-06-19'),
  (7, 'Nocturna de Vice Point', 'Vice Point', '2027-08-14'),
  (8, 'Gran Carrera de Starfish', 'Starfish Island', '2027-09-25'),
  (9, 'Reto de Downtown', 'Downtown', '2027-11-13');

-- datos de prueba para el resto de tablas
INSERT INTO pilotos (codigo, nombre, apellidos, especialidad) VALUES
  ('TOM', 'Tommy', 'Vercetti', 'velocidad'),
  ('LAN', 'Lance', 'Vance', 'derrape'),
  ('KEN', 'Ken', 'Rosenberg', 'mecánica'),
  ('SON', 'Sonny', 'Forelli', 'velocidad'),
  ('RIC', 'Ricardo', 'Díaz', 'derrape'),
  ('MER', 'Mercedes', 'Cortez', 'mecánica'),
  ('CAN', 'Candy', 'Suxxx', 'velocidad'),
  ('PHL', 'Phil', 'Cassidy', 'mecánica'),
  ('UMB', 'Umberto', 'Robina', 'derrape'),
  ('AVE', 'Avery', 'Carrington', 'velocidad');

INSERT INTO equipos (codigo, piloto_principal, copiloto, lema) VALUES
  ('VERCETTI', 'TOM', 'KEN', 'Del puerto a la cima, sin frenos'),
  ('NEON', 'LAN', 'CAN', 'Si no derrapas, no corres'),
  ('FORELLI', 'SON', 'UMB', 'La familia siempre llega primero'),
  ('DIAZ', 'RIC', 'MER', 'Velocidad con estilo'),
  ('CARRINGTON', 'AVE', 'PHL', 'El dinero también acelera');