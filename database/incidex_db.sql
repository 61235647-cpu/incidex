CREATE DATABASE IF NOT EXISTS incidex_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE incidex_db;

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo_institucional VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('Jefe de Contenidos', 'Coordinador de diseño', 'Personal de consulta') NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE consultores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(120) NOT NULL,
    correo VARCHAR(150) NOT NULL UNIQUE,
    especialidad VARCHAR(120) NOT NULL,
    estado ENUM('Activo', 'Inactivo') NOT NULL DEFAULT 'Activo',
    fecha_registro DATE NOT NULL
);

CREATE TABLE disenos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultor_id INT NOT NULL,
    codigo VARCHAR(30) NOT NULL UNIQUE,
    nombre_diseno VARCHAR(150) NOT NULL,
    programa VARCHAR(150) NOT NULL,
    fecha_entrega DATE NOT NULL,
    estado ENUM('Pendiente', 'En revisión', 'Observado', 'Aprobado') NOT NULL DEFAULT 'En revisión',
    CONSTRAINT fk_diseno_consultor FOREIGN KEY (consultor_id) REFERENCES consultores(id) ON DELETE CASCADE
);

CREATE TABLE incidencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    consultor_id INT NOT NULL,
    diseno_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha DATE NOT NULL,
    tipo ENUM('Formato', 'Contenido', 'Plazo', 'Objetivos') NOT NULL,
    gravedad ENUM('Alta', 'Media', 'Baja') NOT NULL,
    descripcion TEXT NOT NULL,
    estado ENUM('Abierta', 'En corrección', 'Cerrada') NOT NULL DEFAULT 'Abierta',
    dias_retraso INT NOT NULL DEFAULT 0,
    fecha_cierre DATE NULL,
    CONSTRAINT fk_inc_consultor FOREIGN KEY (consultor_id) REFERENCES consultores(id) ON DELETE CASCADE,
    CONSTRAINT fk_inc_diseno FOREIGN KEY (diseno_id) REFERENCES disenos(id) ON DELETE CASCADE,
    CONSTRAINT fk_inc_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Usuarios de prueba (clave inicial: Certus2026*)
INSERT INTO usuarios (nombre, correo_institucional, password_hash, rol, estado) VALUES
('Jefe de Contenidos', 'jefe.contenidos@certus.edu.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Jefe de Contenidos', 'Activo'),
('Coordinador de Diseño', 'coordinador.diseno@certus.edu.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Coordinador de diseño', 'Activo'),
('Personal de Consulta', 'consulta.contenidos@certus.edu.pe', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Personal de consulta', 'Activo');

INSERT INTO consultores (nombre, correo, especialidad, estado, fecha_registro) VALUES
('María López', 'mlopez@consultor.com', 'Diseño Instruccional', 'Activo', '2026-03-01'),
('Carlos Ramírez', 'cramirez@consultor.com', 'Evaluaciones', 'Activo', '2026-03-05'),
('Ana Torres', 'atorres@consultor.com', 'Sílabos', 'Activo', '2026-03-10'),
('Luis Paredes', 'lparedes@consultor.com', 'Recursos educativos', 'Inactivo', '2026-02-20');

INSERT INTO disenos (consultor_id, codigo, nombre_diseno, programa, fecha_entrega, estado) VALUES
(1, 'DIS-001', 'Sílabo de Desarrollo Web', 'Diseño y Desarrollo de Software', '2026-05-10', 'Observado'),
(2, 'DIS-002', 'Guía de Pruebas de Software', 'Diseño y Desarrollo de Software', '2026-05-12', 'En revisión'),
(3, 'DIS-003', 'Ficha de Diseño Digital', 'Diseño Gráfico y Digital', '2026-05-08', 'Observado'),
(4, 'DIS-004', 'Evaluación de Gestión de TI', 'Administración de Sistemas', '2026-05-05', 'Aprobado');

INSERT INTO incidencias (consultor_id, diseno_id, usuario_id, fecha, tipo, gravedad, descripcion, estado, dias_retraso, fecha_cierre) VALUES
(1, 1, 1, '2026-05-12', 'Formato', 'Alta', 'El sílabo no cumple con la estructura actualizada del formato Minedu.', 'Abierta', 3, NULL),
(2, 2, 2, '2026-05-10', 'Contenido', 'Media', 'Faltan casos prácticos alineados a la competencia del módulo.', 'En corrección', 2, NULL),
(3, 3, 1, '2026-05-08', 'Plazo', 'Alta', 'Entrega enviada fuera de la fecha programada.', 'Abierta', 5, NULL),
(1, 1, 2, '2026-05-05', 'Objetivos', 'Baja', 'Ajuste menor en la redacción de los logros de sesión.', 'Cerrada', 0, '2026-05-06'),
(4, 4, 1, '2026-05-02', 'Formato', 'Media', 'Observación en encabezados de rúbrica corregida y validada.', 'Cerrada', 1, '2026-05-04');