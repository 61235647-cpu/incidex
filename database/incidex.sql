-- INCIDEX - Esquema inicial de base de datos
-- Motor: MySQL 8.0+ / MariaDB compatible
-- Importar este archivo dentro de la base de datos "incidex".
-- No se crea un usuario administrador por defecto: las cuentas se crearán
-- mediante el futuro flujo seguro de administración.

SET NAMES utf8mb4;
SET time_zone = '+00:00';

CREATE TABLE IF NOT EXISTS roles (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(30) NOT NULL,
    nombre VARCHAR(80) NOT NULL,
    descripcion VARCHAR(255) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_codigo (codigo)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS usuarios (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    rol_id BIGINT UNSIGNED NOT NULL,
    consultor_id BIGINT UNSIGNED NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(30) NULL,
    activo TINYINT(1) NOT NULL DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email),
    KEY idx_usuarios_rol (rol_id),
    KEY idx_usuarios_consultor (consultor_id),
    CONSTRAINT fk_usuarios_rol FOREIGN KEY (rol_id) REFERENCES roles (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS consultores (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(30) NOT NULL,
    tipo_documento VARCHAR(20) NULL,
    numero_documento VARCHAR(30) NULL,
    nombres VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(190) NULL,
    telefono VARCHAR(30) NULL,
    especialidad VARCHAR(120) NULL,
    empresa VARCHAR(150) NULL,
    fecha_inicio DATE NULL,
    fecha_fin DATE NULL,
    estado ENUM('activo','inactivo','suspendido') NOT NULL DEFAULT 'activo',
    observaciones TEXT NULL,
    creado_por BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_consultores_codigo (codigo),
    UNIQUE KEY uq_consultores_documento (tipo_documento, numero_documento),
    KEY idx_consultores_nombre (apellidos, nombres),
    KEY idx_consultores_estado (estado),
    CONSTRAINT fk_consultores_creado_por FOREIGN KEY (creado_por) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

ALTER TABLE usuarios
    ADD CONSTRAINT fk_usuarios_consultor FOREIGN KEY (consultor_id) REFERENCES consultores (id)
    ON UPDATE CASCADE ON DELETE SET NULL;

CREATE TABLE IF NOT EXISTS categorias (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion VARCHAR(255) NULL,
    activa TINYINT(1) NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categorias_nombre (nombre)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS prioridades (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(30) NOT NULL,
    nombre VARCHAR(60) NOT NULL,
    nivel TINYINT UNSIGNED NOT NULL,
    color VARCHAR(20) NOT NULL DEFAULT '#64748b',
    PRIMARY KEY (id),
    UNIQUE KEY uq_prioridades_codigo (codigo),
    UNIQUE KEY uq_prioridades_nivel (nivel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS estados_incidencia (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(30) NOT NULL,
    nombre VARCHAR(60) NOT NULL,
    orden TINYINT UNSIGNED NOT NULL,
    es_final TINYINT(1) NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    UNIQUE KEY uq_estados_codigo (codigo),
    UNIQUE KEY uq_estados_orden (orden)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS incidencias (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(40) NOT NULL,
    titulo VARCHAR(180) NOT NULL,
    descripcion TEXT NOT NULL,
    categoria_id BIGINT UNSIGNED NULL,
    prioridad_id BIGINT UNSIGNED NOT NULL,
    estado_id BIGINT UNSIGNED NOT NULL,
    consultor_id BIGINT UNSIGNED NULL,
    reportado_por BIGINT UNSIGNED NOT NULL,
    responsable_id BIGINT UNSIGNED NULL,
    fecha_limite DATETIME NULL,
    fecha_resuelta DATETIME NULL,
    fecha_cierre DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_incidencias_codigo (codigo),
    KEY idx_incidencias_estado_fecha (estado_id, created_at),
    KEY idx_incidencias_consultor (consultor_id),
    KEY idx_incidencias_responsable (responsable_id),
    KEY idx_incidencias_prioridad (prioridad_id),
    CONSTRAINT fk_incidencias_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_incidencias_prioridad FOREIGN KEY (prioridad_id) REFERENCES prioridades (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_incidencias_estado FOREIGN KEY (estado_id) REFERENCES estados_incidencia (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_incidencias_consultor FOREIGN KEY (consultor_id) REFERENCES consultores (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_incidencias_reportado FOREIGN KEY (reportado_por) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_incidencias_responsable FOREIGN KEY (responsable_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS seguimientos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    incidencia_id BIGINT UNSIGNED NOT NULL,
    usuario_id BIGINT UNSIGNED NOT NULL,
    estado_anterior_id BIGINT UNSIGNED NULL,
    estado_nuevo_id BIGINT UNSIGNED NULL,
    comentario TEXT NOT NULL,
    tipo ENUM('comentario','cambio_estado','asignacion','sistema') NOT NULL DEFAULT 'comentario',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_seguimientos_incidencia_fecha (incidencia_id, created_at),
    CONSTRAINT fk_seguimientos_incidencia FOREIGN KEY (incidencia_id) REFERENCES incidencias (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_seguimientos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_seguimientos_estado_anterior FOREIGN KEY (estado_anterior_id) REFERENCES estados_incidencia (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_seguimientos_estado_nuevo FOREIGN KEY (estado_nuevo_id) REFERENCES estados_incidencia (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS archivos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    incidencia_id BIGINT UNSIGNED NULL,
    seguimiento_id BIGINT UNSIGNED NULL,
    subido_por BIGINT UNSIGNED NOT NULL,
    nombre_original VARCHAR(255) NOT NULL,
    nombre_guardado VARCHAR(255) NOT NULL,
    ruta_relativa VARCHAR(500) NOT NULL,
    tipo_mime VARCHAR(120) NULL,
    tamano_bytes BIGINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_archivos_incidencia (incidencia_id),
    KEY idx_archivos_seguimiento (seguimiento_id),
    CONSTRAINT fk_archivos_incidencia FOREIGN KEY (incidencia_id) REFERENCES incidencias (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_archivos_seguimiento FOREIGN KEY (seguimiento_id) REFERENCES seguimientos (id)
        ON UPDATE CASCADE ON DELETE CASCADE,
    CONSTRAINT fk_archivos_usuario FOREIGN KEY (subido_por) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS disenos (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    codigo VARCHAR(40) NOT NULL,
    titulo VARCHAR(180) NOT NULL,
    descripcion TEXT NULL,
    consultor_id BIGINT UNSIGNED NULL,
    incidencia_id BIGINT UNSIGNED NULL,
    solicitado_por BIGINT UNSIGNED NOT NULL,
    responsable_id BIGINT UNSIGNED NULL,
    estado ENUM('solicitado','en_proceso','en_revision','aprobado','observado','entregado','cancelado') NOT NULL DEFAULT 'solicitado',
    fecha_limite DATE NULL,
    fecha_entrega DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_disenos_codigo (codigo),
    KEY idx_disenos_estado_fecha (estado, created_at),
    KEY idx_disenos_consultor (consultor_id),
    CONSTRAINT fk_disenos_consultor FOREIGN KEY (consultor_id) REFERENCES consultores (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_disenos_incidencia FOREIGN KEY (incidencia_id) REFERENCES incidencias (id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_disenos_solicitante FOREIGN KEY (solicitado_por) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_disenos_responsable FOREIGN KEY (responsable_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notificaciones (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id BIGINT UNSIGNED NOT NULL,
    titulo VARCHAR(160) NOT NULL,
    mensaje VARCHAR(500) NOT NULL,
    tipo VARCHAR(40) NOT NULL DEFAULT 'general',
    entidad_tipo VARCHAR(40) NULL,
    entidad_id BIGINT UNSIGNED NULL,
    leida TINYINT(1) NOT NULL DEFAULT 0,
    leida_at DATETIME NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_notificaciones_usuario_leida_fecha (usuario_id, leida, created_at),
    CONSTRAINT fk_notificaciones_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS registro_actividad (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    usuario_id BIGINT UNSIGNED NULL,
    accion VARCHAR(100) NOT NULL,
    entidad_tipo VARCHAR(60) NOT NULL,
    entidad_id BIGINT UNSIGNED NULL,
    detalle JSON NULL,
    direccion_ip VARCHAR(45) NULL,
    user_agent VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_actividad_usuario_fecha (usuario_id, created_at),
    KEY idx_actividad_entidad (entidad_tipo, entidad_id),
    CONSTRAINT fk_actividad_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Datos iniciales de catálogos. Las claves únicas hacen que la importación
-- pueda repetirse sin duplicar estos registros.
INSERT INTO roles (codigo, nombre, descripcion) VALUES
    ('admin', 'Administrador', 'Administra usuarios, configuración y todos los módulos.'),
    ('supervisor', 'Supervisor', 'Supervisa consultores, incidencias y seguimiento.'),
    ('consultor', 'Consultor', 'Consulta y actualiza los casos que tiene asignados.')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), descripcion = VALUES(descripcion);

INSERT INTO prioridades (codigo, nombre, nivel, color) VALUES
    ('baja', 'Baja', 1, '#64748b'),
    ('media', 'Media', 2, '#2563eb'),
    ('alta', 'Alta', 3, '#d97706'),
    ('critica', 'Crítica', 4, '#dc2626')
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), color = VALUES(color);

INSERT INTO estados_incidencia (codigo, nombre, orden, es_final) VALUES
    ('registrada', 'Registrada', 1, 0),
    ('asignada', 'Asignada', 2, 0),
    ('en_proceso', 'En proceso', 3, 0),
    ('en_revision', 'En revisión', 4, 0),
    ('resuelta', 'Resuelta', 5, 1),
    ('cerrada', 'Cerrada', 6, 1),
    ('cancelada', 'Cancelada', 7, 1)
ON DUPLICATE KEY UPDATE nombre = VALUES(nombre), es_final = VALUES(es_final);

INSERT INTO categorias (nombre, descripcion) VALUES
    ('Acceso y cuentas', 'Problemas de acceso, credenciales o permisos.'),
    ('Plataforma', 'Errores o comportamientos inesperados de la plataforma.'),
    ('Contenido', 'Incidencias relacionadas con materiales y contenidos.'),
    ('Diseño', 'Solicitudes u observaciones de diseño.'),
    ('Datos y reportes', 'Inconsistencias de información o reportes.'),
    ('Otro', 'Incidencias que no corresponden a otra categoría.')
ON DUPLICATE KEY UPDATE descripcion = VALUES(descripcion);
