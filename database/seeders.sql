-- Insertar usuarios de prueba
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Admin', 'admin@example.com', 'adminpassword', 'admin'),
('Usuario1', 'user1@example.com', 'user1password', 'usuario'),
('Usuario2', 'user2@example.com', 'user2password', 'usuario');

-- Insertar categorías
INSERT INTO categorias (nombre, descripcion) VALUES
('Tecnología', 'Noticias sobre tecnología'),
('Salud', 'Noticias sobre salud'),
('Deportes', 'Noticias sobre deportes'),
('Cultura', 'Noticias sobre cultura'),
('Economía', 'Noticias sobre economía');

-- Insertar planes
INSERT INTO planes (nombre, precio_mensual, precio_anual, limite_articulos) VALUES
('Básico', 5.99, 59.99, 10),
('Premium', 9.99, 99.99, 100),
('VIP', 14.99, 149.99, 500);
