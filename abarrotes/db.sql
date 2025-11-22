-- db.sql
-- Base de datos para Tienda de Abarrotes (CRUD)
CREATE DATABASE IF NOT EXISTS tienda_abarrotes CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE tienda_abarrotes;

-- Tabla usuarios (para login)
CREATE TABLE IF NOT EXISTS usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  rol VARCHAR(50) DEFAULT 'admin',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Tabla categorias
CREATE TABLE IF NOT EXISTS categorias (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

-- Tabla productos
CREATE TABLE IF NOT EXISTS productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(150) NOT NULL,
  descripcion TEXT,
  precio DECIMAL(10,2) NOT NULL DEFAULT 0.00,
  stock INT NOT NULL DEFAULT 0,
  categoria_id INT,
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- Datos de ejemplo: categorias
INSERT IGNORE INTO categorias (nombre) VALUES
('Cereales'),
('Lacteos'),
('Aceites'),
('Endulzantes'),
('Limpieza'),
('Bebidas');

-- Datos de ejemplo: productos
INSERT IGNORE INTO productos (nombre, descripcion, precio, stock, categoria_id) VALUES
('Arroz 1kg', 'Arroz blanco paquete 1 kg', 2.20, 120, (SELECT id FROM categorias WHERE nombre='Cereales' LIMIT 1)),
('Leche Entera 1L', 'Leche entera en envase de 1 litro', 1.30, 200, (SELECT id FROM categorias WHERE nombre='Lacteos' LIMIT 1)),
('Aceite Vegetal 1L', 'Aceite vegetal para cocinar 1L', 3.50, 60, (SELECT id FROM categorias WHERE nombre='Aceites' LIMIT 1)),
('Azúcar 1kg', 'Azúcar blanca paquete 1 kg', 1.80, 90, (SELECT id FROM categorias WHERE nombre='Endulzantes' LIMIT 1)),
('Detergente 1kg', 'Detergente en polvo 1 kg', 4.00, 40, (SELECT id FROM categorias WHERE nombre='Limpieza' LIMIT 1)),
('Refresco 2L', 'Refresco soda 2 litros', 2.50, 80, (SELECT id FROM categorias WHERE nombre='Bebidas' LIMIT 1));

-- Usuario administrador de ejemplo (password: admin123)
INSERT IGNORE INTO usuarios (nombre, email, password, rol)
VALUES ('Administrador', 'admin@abarrotes.local', MD5('admin123'), 'admin');
