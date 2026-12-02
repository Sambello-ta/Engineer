CREATE DATABASE IF NOT EXISTS engineer_db;
USE engineer_db;

DROP TABLE IF EXISTS agendamientos;
DROP TABLE IF EXISTS tutorias_ofrecidas;
DROP TABLE IF EXISTS materias;
DROP TABLE IF EXISTS usuarios;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    semestre VARCHAR(50) NOT NULL
);

CREATE TABLE materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_materia VARCHAR(100) NOT NULL,
    semestre_sugerido VARCHAR(50) NOT NULL
);

CREATE TABLE tutorias_ofrecidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materia VARCHAR(100) NOT NULL,
    tutor VARCHAR(100) NOT NULL,
    semestre VARCHAR(50) NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE agendamientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    tutoria_id INT,
    estado VARCHAR(50) DEFAULT 'Confirmado',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (tutoria_id) REFERENCES tutorias_ofrecidas(id)
);

INSERT INTO materias (nombre_materia, semestre_sugerido) VALUES
('Programación Orientada a Objetos', '3° Semestre'),
('Cálculo Integral / Diferencial', '2° Semestre'),
('Administración de Redes', '5° Semestre'),
('Estructura de Datos', '4° Semestre');

INSERT INTO tutorias_ofrecidas (materia, tutor, semestre) VALUES
('Programación Orientada a Objetos', 'Carlos M.', '3° Semestre'),
('Cálculo Integral / Diferencial', 'Diego Q.', '2° Semestre'),
('Administración de Redes', 'Samantha B.', '5° Semestre');

