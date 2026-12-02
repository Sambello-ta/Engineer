CREATE DATABASE IF NOT EXISTS engineer_db CHARACTER SET utf8mb4;
USE engineer_db;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    semestre VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS materias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_materia VARCHAR(100) NOT NULL,
    semestre_sugerido VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS tutorias_ofrecidas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    materia VARCHAR(100) NOT NULL,
    tutor VARCHAR(100) NOT NULL,
    semestre VARCHAR(50) NOT NULL,
    horario VARCHAR(255),
    telefono VARCHAR(50),
    usuario_teams VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

SET @cambio = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'tutorias_ofrecidas' AND column_name = 'horario'),
    'DO 0', 'ALTER TABLE tutorias_ofrecidas ADD COLUMN horario VARCHAR(255)');
PREPARE migracion FROM @cambio;
EXECUTE migracion;
DEALLOCATE PREPARE migracion;

SET @cambio = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'tutorias_ofrecidas' AND column_name = 'telefono'),
    'DO 0', 'ALTER TABLE tutorias_ofrecidas ADD COLUMN telefono VARCHAR(50)');
PREPARE migracion FROM @cambio;
EXECUTE migracion;
DEALLOCATE PREPARE migracion;

SET @cambio = IF(EXISTS(SELECT 1 FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = 'tutorias_ofrecidas' AND column_name = 'usuario_teams'),
    'DO 0', 'ALTER TABLE tutorias_ofrecidas ADD COLUMN usuario_teams VARCHAR(255)');
PREPARE migracion FROM @cambio;
EXECUTE migracion;
DEALLOCATE PREPARE migracion;

CREATE TABLE IF NOT EXISTS agendamientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT,
    tutoria_id INT,
    estado VARCHAR(50) DEFAULT 'Confirmado',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id),
    FOREIGN KEY (tutoria_id) REFERENCES tutorias_ofrecidas(id)
);

INSERT INTO materias (nombre_materia, semestre_sugerido)
SELECT catalogo.nombre_materia, catalogo.semestre_sugerido
FROM (
    SELECT 'Programación Orientada a Objetos' AS nombre_materia, '3° Semestre' AS semestre_sugerido
    UNION ALL SELECT 'Cálculo Integral / Diferencial', '2° Semestre'
    UNION ALL SELECT 'Administración de Redes', '5° Semestre'
    UNION ALL SELECT 'Estructura de Datos', '4° Semestre'
) AS catalogo
WHERE NOT EXISTS (
    SELECT 1 FROM materias WHERE materias.nombre_materia = catalogo.nombre_materia
);
