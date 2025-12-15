-- =====================================================
-- PremiumNews CMS - Database Schema v2.0 CORREGIDO
-- =====================================================

DROP DATABASE IF EXISTS premiumnews_cms;
CREATE DATABASE premiumnews_cms CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE premiumnews_cms;

-- =====================================================
-- TABLA 1: usuarios (independiente)
-- =====================================================
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'redactor', 'suscriptor', 'lector') DEFAULT 'lector',
    foto_perfil VARCHAR(255) NULL,
    estado ENUM('activo', 'bloqueado') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_rol (rol),
    INDEX idx_estado (estado)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 2: categorias (independiente)
-- =====================================================
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) UNIQUE NOT NULL,
    descripcion TEXT NULL,
    slug VARCHAR(120) UNIQUE NOT NULL,
    icono VARCHAR(50) DEFAULT 'fa-newspaper',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 3: planes (independiente)
-- =====================================================
CREATE TABLE planes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre ENUM('Gratuito', 'Digital', 'Premium') UNIQUE NOT NULL,
    precio_mensual DECIMAL(6,2) NOT NULL,
    precio_anual DECIMAL(7,2) NOT NULL,
    descripcion TEXT NOT NULL,
    limite_articulos INT NULL COMMENT 'NULL = ilimitado',
    acceso_archivo BOOLEAN DEFAULT 0,
    acceso_club BOOLEAN DEFAULT 0,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 4: noticias (depende de usuarios, categorias)
-- =====================================================
CREATE TABLE noticias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    bajada VARCHAR(300) NOT NULL COMMENT 'Resumen corto',
    contenido LONGTEXT NOT NULL,
    imagen_principal VARCHAR(255) NULL,
    categoria_id INT NOT NULL,
    redactor_id INT NOT NULL,
    tipo ENUM('gratuito', 'premium') DEFAULT 'gratuito',
    estado ENUM('borrador', 'publicado', 'archivado') DEFAULT 'borrador',
    visitas INT DEFAULT 0,
    fecha_publicacion DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY fk_noticias_categoria (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY fk_noticias_redactor (redactor_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_tipo (tipo),
    INDEX idx_estado (estado),
    INDEX idx_fecha (fecha_publicacion),
    INDEX idx_categoria (categoria_id),
    INDEX idx_redactor (redactor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 5: comentarios (depende de noticias, usuarios)
-- =====================================================
CREATE TABLE comentarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id INT NOT NULL,
    usuario_id INT NOT NULL,
    contenido TEXT NOT NULL,
    aprobado BOOLEAN DEFAULT 0,
    parent_id INT NULL COMMENT 'Para respuestas a comentarios',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY fk_comentarios_noticia (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    FOREIGN KEY fk_comentarios_usuario (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY fk_comentarios_parent (parent_id) REFERENCES comentarios(id) ON DELETE CASCADE,
    INDEX idx_noticia (noticia_id),
    INDEX idx_aprobado (aprobado),
    INDEX idx_parent (parent_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 6: multimedia (depende de noticias)
-- =====================================================
CREATE TABLE multimedia (
    id INT AUTO_INCREMENT PRIMARY KEY,
    noticia_id INT NOT NULL,
    tipo ENUM('imagen', 'video') NOT NULL,
    url VARCHAR(255) NOT NULL,
    descripcion VARCHAR(255) NULL,
    orden INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY fk_multimedia_noticia (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    INDEX idx_noticia (noticia_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 7: suscripciones (depende de usuarios, planes)
-- =====================================================
CREATE TABLE suscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    plan_id INT NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_vencimiento DATE NOT NULL,
    periodicidad ENUM('mensual', 'anual') NOT NULL,
    estado ENUM('activo', 'vencido', 'cancelado') DEFAULT 'activo',
    auto_renovacion BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY fk_suscripciones_usuario (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY fk_suscripciones_plan (plan_id) REFERENCES planes(id) ON DELETE RESTRICT,
    INDEX idx_usuario (usuario_id),
    INDEX idx_estado (estado),
    INDEX idx_vencimiento (fecha_vencimiento)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 8: pagos (depende de usuarios, suscripciones)
-- =====================================================
CREATE TABLE pagos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    suscripcion_id INT NOT NULL,
    usuario_id INT NOT NULL,
    monto DECIMAL(7,2) NOT NULL,
    metodo_pago VARCHAR(50) NOT NULL DEFAULT 'culqi',
    transaction_id VARCHAR(100) UNIQUE NULL,
    culqi_charge_id VARCHAR(100) UNIQUE NULL,
    estado ENUM('pendiente', 'exitoso', 'rechazado', 'reembolsado') DEFAULT 'pendiente',
    metadata JSON NULL COMMENT 'Datos adicionales de Culqi',
    fecha_pago TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY fk_pagos_suscripcion (suscripcion_id) REFERENCES suscripciones(id) ON DELETE RESTRICT,
    FOREIGN KEY fk_pagos_usuario (usuario_id) REFERENCES usuarios(id) ON DELETE RESTRICT,
    INDEX idx_transaction (transaction_id),
    INDEX idx_estado (estado),
    INDEX idx_usuario (usuario_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 9: beneficios (depende de planes)
-- =====================================================
CREATE TABLE beneficios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    plan_id INT NOT NULL,
    descripcion TEXT NOT NULL,
    FOREIGN KEY fk_beneficios_plan (plan_id) REFERENCES planes(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- TABLA 10: lecturas_gratuitas (para paywall)
-- =====================================================
CREATE TABLE lecturas_gratuitas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'NULL si es usuario anónimo',
    cookie_id VARCHAR(64) NOT NULL COMMENT 'ID único del navegador',
    noticia_id INT NOT NULL,
    ip_address VARCHAR(45) NOT NULL,
    fecha_lectura TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY fk_lecturas_usuario (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
    FOREIGN KEY fk_lecturas_noticia (noticia_id) REFERENCES noticias(id) ON DELETE CASCADE,
    INDEX idx_cookie (cookie_id),
    INDEX idx_usuario (usuario_id),
    INDEX idx_fecha (fecha_lectura),
    INDEX idx_noticia (noticia_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =====================================================
-- SEEDERS: Datos de prueba
-- =====================================================

-- Usuarios (passwords hasheados con bcrypt cost 12)
-- admin123 -> $2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5lj8tJ9S7aCXq
-- redactor123 -> $2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi
-- premium123 -> $2y$12$8K1p/MQH9/kVnWfNkD6tDe8WQ4sUuijj6nWXkY1kJQ4KDLZB1aK.O

INSERT INTO usuarios (nombre, email, password, rol, estado) VALUES
('Admin Principal', 'admin@premiumnews.com', '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5lj8tJ9S7aCXq', 'admin', 'activo'),
('María Redactora', 'redactor@premiumnews.com', '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'redactor', 'activo'),
('Usuario Premium', 'premium@test.com', '$2y$12$8K1p/MQH9/kVnWfNkD6tDe8WQ4sUuijj6nWXkY1kJQ4KDLZB1aK.O', 'suscriptor', 'activo'),
('Usuario Gratis', 'lector@test.com', '$2y$12$8K1p/MQH9/kVnWfNkD6tDe8WQ4sUuijj6nWXkY1kJQ4KDLZB1aK.O', 'lector', 'activo');

-- Categorías
INSERT INTO categorias (nombre, descripcion, slug, icono) VALUES
('Actualidad', 'Noticias de actualidad nacional e internacional', 'actualidad', 'fa-newspaper'),
('Deportes', 'Todo sobre deportes y competencias', 'deportes', 'fa-futbol'),
('Tecnología', 'Innovación, gadgets y tecnología', 'tecnologia', 'fa-laptop'),
('Política', 'Análisis político y elecciones', 'politica', 'fa-landmark'),
('Entretenimiento', 'Cine, música, espectáculos', 'entretenimiento', 'fa-film');

-- Planes de suscripción
INSERT INTO planes (nombre, precio_mensual, precio_anual, descripcion, limite_articulos, acceso_archivo, acceso_club, estado) VALUES
('Gratuito', 0.00, 0.00, '3 artículos gratuitos por mes', 3, 0, 0, 'activo'),
('Digital', 9.90, 99.00, '20 artículos premium al mes + newsletters', 20, 0, 0, 'activo'),
('Premium', 19.90, 199.00, 'Acceso ilimitado + archivo + club exclusivo', NULL, 1, 1, 'activo');

-- Noticias de ejemplo (8 gratuitas, 7 premium)
INSERT INTO noticias (titulo, bajada, contenido, categoria_id, redactor_id, tipo, estado, visitas, fecha_publicacion) VALUES
('Elecciones 2025: Resultados preliminares', 'Los primeros resultados muestran una tendencia clara en las principales ciudades.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.', 4, 2, 'gratuito', 'publicado', 1250, NOW()),
('Nueva tecnología revoluciona el mercado', 'Startup peruana presenta innovación en IA que promete cambiar la industria.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco.', 3, 2, 'gratuito', 'publicado', 980, NOW()),
('Selección nacional clasifica al mundial', 'Con gol en el último minuto, el equipo nacional asegura su pase a la Copa.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis aute irure dolor in reprehenderit in voluptate velit esse.', 2, 2, 'gratuito', 'publicado', 2100, NOW()),
('Análisis económico del tercer trimestre', 'Expertos analizan las cifras y proyecciones para el cierre del año fiscal.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Excepteur sint occaecat cupidatat non proident, sunt in culpa.', 1, 2, 'premium', 'publicado', 450, NOW()),
('Entrevista exclusiva con el director galardonado', 'Conversamos con el cineasta sobre su nueva película y sus próximos proyectos.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed ut perspiciatis unde omnis iste natus error sit voluptatem.', 5, 2, 'premium', 'publicado', 320, NOW()),
('Reforma educativa: Todos los detalles', 'El ministerio presenta el plan completo que se implementará el próximo año.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit.', 4, 2, 'gratuito', 'publicado', 670, NOW()),
('Innovación en energías renovables', 'Proyecto piloto de energía solar alcanza eficiencia récord en la región.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Neque porro quisquam est, qui dolorem ipsum quia dolor sit amet.', 3, 2, 'premium', 'publicado', 210, NOW()),
('Campeonato nacional: Fixture completo', 'Se definieron todos los partidos de la próxima temporada del torneo.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minima veniam, quis nostrum exercitationem ullam corporis.', 2, 2, 'gratuito', 'publicado', 1500, NOW()),
('Crisis política: Análisis en profundidad', 'Especialistas evalúan las consecuencias de la renuncia del gabinete ministerial.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Quis autem vel eum iure reprehenderit qui in ea voluptate velit.', 4, 2, 'premium', 'publicado', 890, NOW()),
('Tecnología 5G llega a más ciudades', 'Operadoras anuncian expansión de cobertura para el segundo semestre.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. At vero eos et accusamus et iusto odio dignissimos ducimus.', 3, 2, 'gratuito', 'publicado', 750, NOW()),
('Festival de cine internacional', 'Programación completa con más de 100 películas de 30 países.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Et harum quidem rerum facilis est et expedita distinctio.', 5, 2, 'premium', 'publicado', 410, NOW()),
('Inflación: Impacto en la economía familiar', 'Estudio revela cómo afecta el aumento de precios al presupuesto del hogar.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nam libero tempore, cum soluta nobis est eligendi optio cumque.', 1, 2, 'gratuito', 'publicado', 1100, NOW()),
('Investigación exclusiva: Corrupción gubernamental', 'Documentos filtrados revelan red de sobornos en ministerios clave.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Temporibus autem quibusdam et aut officiis debitis aut rerum.', 4, 2, 'premium', 'publicado', 1850, NOW()),
('Deportista peruano gana medalla de oro', 'Histórico logro en campeonato mundial de atletismo.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Itaque earum rerum hic tenetur a sapiente delectus.', 2, 2, 'gratuito', 'publicado', 2300, NOW()),
('Startup tech recibe inversión millonaria', 'Fondos internacionales apuestan por desarrollo de plataforma innovadora.', 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed ut perspiciatis unde omnis iste natus error sit.', 3, 2, 'premium', 'publicado', 560, NOW());

-- Suscripción activa para usuario premium@test.com
INSERT INTO suscripciones (usuario_id, plan_id, fecha_inicio, fecha_vencimiento, periodicidad, estado, auto_renovacion) VALUES
(3, 3, DATE_SUB(NOW(), INTERVAL 15 DAY), DATE_ADD(NOW(), INTERVAL 15 DAY), 'mensual', 'activo', 1);

-- Beneficios de planes
INSERT INTO beneficios (plan_id, descripcion) VALUES
(2, 'Acceso a 20 artículos premium por mes'),
(2, 'Newsletters semanales exclusivos'),
(2, 'Sin publicidad intrusiva'),
(3, 'Acceso ilimitado a todo el contenido'),
(3, 'Archivo histórico completo'),
(3, 'Club de lectores con eventos exclusivos'),
(3, 'Newsletters diarios personalizados'),
(3, 'Descuentos en libros y productos partner');
