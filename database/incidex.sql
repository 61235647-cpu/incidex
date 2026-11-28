CREATE DATABASE IF NOT EXISTS incidex CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE incidex;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    correo VARCHAR(120) NOT NULL UNIQUE,
    clave VARCHAR(255) NOT NULL,
    rol ENUM('Jefe de Contenidos', 'Coordinador de diseño', 'Personal de consulta') NOT NULL
);

CREATE TABLE consultores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(120),
    telefono VARCHAR(30),
    estado ENUM('Activo', 'Inactivo') DEFAULT 'Activo'
);

CREATE TABLE disenos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    consultor_id INT,
    fecha_entrega DATE,
    FOREIGN KEY (consultor_id) REFERENCES consultores(id) ON DELETE SET NULL
);

CREATE TABLE incidencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    diseno_id INT,
    tipo VARCHAR(100) NOT NULL,
    gravedad ENUM('Baja', 'Media', 'Alta') DEFAULT 'Media',
    descripcion TEXT NOT NULL,
    fecha_registro DATE NOT NULL,
    estado ENUM('Abierta', 'En proceso', 'Cerrada') DEFAULT 'Abierta',
    dias_retraso INT DEFAULT 0,
    FOREIGN KEY (diseno_id) REFERENCES disenos(id) ON DELETE SET NULL
);

-- Para crear un usuario de prueba, genera primero un hash con PHP password_hash().
-- No guardes contraseñas en texto plano.
