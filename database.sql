-- ============================================
-- BASE DE DATOS: PremiumNews
-- Sistema de gestión de noticias con suscripciones
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS premiumnews CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE premiumnews;

-- ============================================
-- TABLA: usuarios
-- ============================================

CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'redactor', 'suscriptor', 'lector') DEFAULT 'lector',
    estado ENUM('activo', 'bloqueado') DEFAULT 'activo',
    avatar VARCHAR(255) DEFAULT NULL,
    telefono VARCHAR(20) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: categorias
-- ============================================

CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    slug VARCHAR(50) NOT NULL UNIQUE,
    icono VARCHAR(50) DEFAULT 'fa-folder',
    color VARCHAR(7) DEFAULT '#3498db',
    orden INT DEFAULT 0,
    activa BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_activa (activa)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: noticias
-- ============================================

CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    bajada TEXT NOT NULL,
    contenido TEXT NOT NULL,
    imagen_principal VARCHAR(255) DEFAULT NULL,
    tipo ENUM('gratuito', 'premium') DEFAULT 'gratuito',
    estado ENUM('borrador', 'publicado', 'archivado') DEFAULT 'borrador',
    categoria_id INT NOT NULL,
    redactor_id INT NOT NULL,
    visitas INT DEFAULT 0,
    slug VARCHAR(255) NOT NULL UNIQUE,
    meta_description VARCHAR(160) DEFAULT NULL,
    meta_keywords VARCHAR(255) DEFAULT NULL,
    fecha_publicacion DATETIME DEFAULT NULL,
    destacada BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (redactor_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_tipo (tipo),
    INDEX idx_estado (estado),
    INDEX idx_categoria (categoria_id),
    INDEX idx_redactor (redactor_id),
    INDEX idx_slug (slug),
    INDEX idx_fecha_publicacion (fecha_publicacion),
    INDEX idx_destacada (destacada),
    FULLTEXT idx_fulltext (titulo, bajada, contenido)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: planes
-- ============================================

CREATE TABLE planes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    precio_mensual DECIMAL(10,2) DEFAULT 0.00,
    precio_anual DECIMAL(10,2) DEFAULT 0.00,
    limite_articulos INT DEFAULT NULL COMMENT 'NULL = ilimitado',
    acceso_archivo BOOLEAN DEFAULT FALSE,
    acceso_club BOOLEAN DEFAULT FALSE,
    activo BOOLEAN DEFAULT TRUE,
    caracteristicas JSON DEFAULT NULL,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_activo (activo),
    INDEX idx_orden (orden)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: suscripciones
-- ============================================

CREATE TABLE suscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    plan_id INT NOT NULL,
    periodicidad ENUM('mensual', 'anual') DEFAULT 'mensual',
    estado ENUM('activo', 'vencido', 'cancelado') DEFAULT 'activo',
    fecha_inicio DATE NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    autorenovacion BOOLEAN DEFAULT TRUE,
    cancelado_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (plan_id) REFERENCES planes(id) ON DELETE RESTRICT,
    INDEX idx_usuario (usuario_id),
    INDEX idx_plan (plan_id),
    INDEX idx_estado (estado),
    INDEX idx_fecha_vencimiento (fecha_vencimiento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: pagos
-- ============================================

CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    suscripcion_id INT NOT NULL,
    monto DECIMAL(10,2) NOT NULL,
    metodo_pago ENUM('culqi', 'paypal', 'transferencia') DEFAULT 'culqi',
    estado ENUM('pendiente', 'exitoso', 'rechazado', 'reembolsado') DEFAULT 'pendiente',
    transaction_id VARCHAR(255) DEFAULT NULL,
    culqi_charge_id VARCHAR(255) DEFAULT NULL,
    culqi_order_id VARCHAR(255) DEFAULT NULL,
    metadata JSON DEFAULT NULL,
    fecha_pago DATETIME DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (suscripcion_id) REFERENCES suscripciones(id) ON DELETE CASCADE,
    INDEX idx_usuario (usuario_id),
    INDEX idx_suscripcion (suscripcion_id),
    INDEX idx_estado (estado),
    INDEX idx_transaction (transaction_id),
    INDEX idx_culqi_charge (culqi_charge_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: lecturas (historial de lectura)
-- ============================================

CREATE TABLE lecturas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    noticia_id INT NOT NULL,
    progreso INT DEFAULT 0 COMMENT 'Porcentaje leído',
    tiempo_lectura INT DEFAULT 0 COMMENT 'Segundos',
    fecha_lectura DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    UNIQUE KEY uk_usuario_noticia (usuario_id, noticia_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_noticia (noticia_id),
    INDEX idx_fecha (fecha_lectura)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: comentarios
-- ============================================

CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id INT NOT NULL,
    usuario_id INT NOT NULL,
    contenido TEXT NOT NULL,
    estado ENUM('pendiente', 'aprobado', 'rechazado') DEFAULT 'pendiente',
    parent_id INT DEFAULT NULL COMMENT 'Para respuestas',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comentarios(id) ON DELETE CASCADE,
    INDEX idx_noticia (noticia_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_estado (estado),
    INDEX idx_parent (parent_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- TABLA: favoritos
-- ============================================

CREATE TABLE favoritos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    noticia_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    UNIQUE KEY uk_usuario_noticia (usuario_id, noticia_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_noticia (noticia_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- INSERTAR DATOS INICIALES
-- ============================================

-- Categorías
INSERT INTO categorias (nombre, descripcion, slug, icono, color, orden) VALUES
('Política', 'Noticias sobre política nacional e internacional', 'politica', 'fa-landmark', '#e74c3c', 1),
('Economía', 'Análisis económico y finanzas', 'economia', 'fa-chart-line', '#27ae60', 2),
('Tecnología', 'Innovación y tecnología', 'tecnologia', 'fa-laptop-code', '#3498db', 3),
('Deportes', 'Noticias deportivas', 'deportes', 'fa-futbol', '#f39c12', 4),
('Cultura', 'Arte, música y entretenimiento', 'cultura', 'fa-palette', '#9b59b6', 5),
('Ciencia', 'Descubrimientos científicos', 'ciencia', 'fa-flask', '#1abc9c', 6);

-- Usuario administrador (password: admin123)
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@premiumnews.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Planes de suscripción
INSERT INTO planes (nombre, descripcion, precio_mensual, precio_anual, limite_articulos, acceso_archivo, acceso_club, orden) VALUES
('Gratuito', 'Acceso limitado a contenido básico', 0.00, 0.00, 5, FALSE, FALSE, 1),
('Digital', 'Acceso completo a contenido digital', 9.90, 95.00, NULL, TRUE, FALSE, 2),
('Premium', 'Acceso total y beneficios exclusivos', 19.90, 190.00, NULL, TRUE, TRUE, 3);

-- ============================================
-- VISTAS ÚTILES
-- ============================================

-- Vista de noticias con información completa
CREATE OR REPLACE VIEW v_noticias_completas AS
SELECT 
    n.*,
    c.nombre AS categoria_nombre,
    c.slug AS categoria_slug,
    c.color AS categoria_color,
    u.nombre AS redactor_nombre,
    u.email AS redactor_email
FROM noticias n
LEFT JOIN categorias c ON n.categoria_id = c.id
LEFT JOIN usuarios u ON n.redactor_id = u.id;

-- Vista de suscripciones activas
CREATE OR REPLACE VIEW v_suscripciones_activas AS
SELECT 
    s.*,
    u.nombre AS usuario_nombre,
    u.email AS usuario_email,
    p.nombre AS plan_nombre,
    p.precio_mensual,
    p.precio_anual,
    p.limite_articulos,
    p.acceso_archivo,
    p.acceso_club,
    DATEDIFF(s.fecha_vencimiento, CURDATE()) AS dias_restantes
FROM suscripciones s
JOIN usuarios u ON s.usuario_id = u.id
JOIN planes p ON s.plan_id = p.id
WHERE s.estado = 'activo';

-- Vista de pagos con detalles
CREATE OR REPLACE VIEW v_pagos_detallados AS
SELECT 
    p.*,
    u.nombre AS usuario_nombre,
    u.email AS usuario_email,
    s.plan_id,
    pl.nombre AS plan_nombre
FROM pagos p
JOIN usuarios u ON p.usuario_id = u.id
JOIN suscripciones s ON p.suscripcion_id = s.id
JOIN planes pl ON s.plan_id = pl.id;

-- ============================================
-- PROCEDIMIENTOS ALMACENADOS
-- ============================================

DELIMITER //

-- Verificar acceso a noticia premium
CREATE PROCEDURE sp_verificar_acceso_noticia(
    IN p_usuario_id INT,
    IN p_noticia_id INT,
    OUT p_tiene_acceso BOOLEAN
)
BEGIN
    DECLARE v_tipo_noticia VARCHAR(20);
    DECLARE v_suscripcion_activa INT;
    
    -- Obtener tipo de noticia
    SELECT tipo INTO v_tipo_noticia FROM noticias WHERE id = p_noticia_id;
    
    -- Si es gratuita, tiene acceso
    IF v_tipo_noticia = 'gratuito' THEN
        SET p_tiene_acceso = TRUE;
    ELSE
        -- Verificar si tiene suscripción activa
        SELECT COUNT(*) INTO v_suscripcion_activa
        FROM suscripciones
        WHERE usuario_id = p_usuario_id
        AND estado = 'activo'
        AND fecha_vencimiento >= CURDATE();
        
        SET p_tiene_acceso = (v_suscripcion_activa > 0);
    END IF;
END //

-- Actualizar visitas de noticia
CREATE PROCEDURE sp_registrar_visita(
    IN p_noticia_id INT
)
BEGIN
    UPDATE noticias 
    SET visitas = visitas + 1 
    WHERE id = p_noticia_id;
END //

DELIMITER ;

-- ============================================
-- EVENTOS AUTOMÁTICOS
-- ============================================

-- Habilitar el programador de eventos
SET GLOBAL event_scheduler = ON;

-- Evento para vencer suscripciones
DELIMITER //

CREATE EVENT IF NOT EXISTS evento_vencer_suscripciones
ON SCHEDULE EVERY 1 DAY
STARTS CURRENT_TIMESTAMP
DO
BEGIN
    UPDATE suscripciones 
    SET estado = 'vencido' 
    WHERE fecha_vencimiento < CURDATE() 
    AND estado = 'activo';
    
    -- Actualizar rol de usuarios con suscripciones vencidas
    UPDATE usuarios u
    JOIN suscripciones s ON u.id = s.usuario_id
    SET u.rol = 'lector'
    WHERE s.estado = 'vencido'
    AND u.rol = 'suscriptor';
END //

DELIMITER ;

-- ============================================
-- FIN DEL SCRIPT
-- ============================================
