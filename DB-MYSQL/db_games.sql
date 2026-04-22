create database db_games;
USE db_games;

CREATE TABLE usuarios (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(100) NOT NULL UNIQUE,
  pass VARCHAR(100) NOT NULL,
  roles ENUM('owner','admin','vendedor','cliente') DEFAULT 'cliente' NOT NULL
);

-- Tabla: plataforma
CREATE TABLE plataforma (
  id_plataforma INT AUTO_INCREMENT PRIMARY KEY,
  nombre_plataforma VARCHAR(50) NOT NULL
);

-- Tabla: juegos
CREATE TABLE juegos (
  Plataforma VARCHAR(100) NOT NULL,
  nombre_producto VARCHAR(100) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  imagen_url VARCHAR(500) NOT NULL,
  estado ENUM('Disponible','No Disponible','Agotado') DEFAULT 'Disponible' NOT NULL,
  UNIQUE (Plataforma, nombre_producto)
);

-- Tabla: ventas
CREATE TABLE ventas (
  id_venta INT AUTO_INCREMENT PRIMARY KEY,
  Plataforma VARCHAR(100) NOT NULL,
  nombre_producto VARCHAR(100) NOT NULL,
  id_usuario INT NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  correo VARCHAR(100) NOT NULL,
  FOREIGN KEY (id_usuario) REFERENCES usuarios(id_usuario),
  FOREIGN KEY (Plataforma, nombre_producto) REFERENCES juegos(Plataforma, nombre_producto)
);
select * FROM PLATAFORMA