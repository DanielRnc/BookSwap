-- =====================================================================
-- BookSwap · Script de creación de la base de datos para MySQL/MariaDB
-- Alternativa a "php artisan migrate --seed" para montar la BD a mano,
-- por ejemplo desde phpMyAdmin en XAMPP.
-- Crea las tablas y dos usuarios de prueba. La contraseña de ambos es: password
-- =====================================================================

CREATE DATABASE IF NOT EXISTS bookswap CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bookswap;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS comentarios, prestamos, libros, sessions, password_reset_tokens, users,
    cache, cache_locks, jobs, job_batches, failed_jobs, migrations;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'usuario') NOT NULL DEFAULT 'usuario',
    ciudad VARCHAR(100) NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE password_reset_tokens (
    email VARCHAR(255) PRIMARY KEY,
    token VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NULL
) ENGINE=InnoDB;

CREATE TABLE sessions (
    id VARCHAR(255) PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    payload LONGTEXT NOT NULL,
    last_activity INT NOT NULL,
    INDEX sessions_user_id_index (user_id),
    INDEX sessions_last_activity_index (last_activity)
) ENGINE=InnoDB;

CREATE TABLE cache (
    `key` VARCHAR(255) PRIMARY KEY,
    value MEDIUMTEXT NOT NULL,
    expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE cache_locks (
    `key` VARCHAR(255) PRIMARY KEY,
    owner VARCHAR(255) NOT NULL,
    expiration INT NOT NULL
) ENGINE=InnoDB;

CREATE TABLE libros (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    titulo VARCHAR(200) NOT NULL,
    autor VARCHAR(150) NOT NULL,
    isbn VARCHAR(17) NULL UNIQUE,
    genero VARCHAR(50) NOT NULL,
    anio SMALLINT UNSIGNED NULL,
    estado ENUM('disponible', 'prestado') NOT NULL DEFAULT 'disponible',
    sinopsis TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX libros_titulo_index (titulo),
    INDEX libros_autor_index (autor),
    INDEX libros_genero_index (genero),
    CONSTRAINT libros_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE prestamos (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    libro_id BIGINT UNSIGNED NOT NULL,
    solicitante_id BIGINT UNSIGNED NOT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NOT NULL,
    estado ENUM('pendiente', 'aceptado', 'rechazado', 'devuelto', 'cancelado') NOT NULL DEFAULT 'pendiente',
    mensaje VARCHAR(500) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    INDEX prestamos_estado_index (estado),
    CONSTRAINT prestamos_libro_id_foreign FOREIGN KEY (libro_id) REFERENCES libros (id) ON DELETE CASCADE,
    CONSTRAINT prestamos_solicitante_id_foreign FOREIGN KEY (solicitante_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE comentarios (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    libro_id BIGINT UNSIGNED NOT NULL,
    user_id BIGINT UNSIGNED NOT NULL,
    texto VARCHAR(1000) NOT NULL,
    valoracion TINYINT UNSIGNED NULL,
    visible TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    CONSTRAINT comentarios_libro_id_foreign FOREIGN KEY (libro_id) REFERENCES libros (id) ON DELETE CASCADE,
    CONSTRAINT comentarios_user_id_foreign FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Usuarios de prueba, contraseña: password
INSERT INTO users (name, email, password, role, ciudad, created_at, updated_at) VALUES
('Administrador', 'admin@bookswap.test', '$2y$12$23vgw0yY.AQeQUvkRPRuDuTR96jo6UXaph3ApNatKqYSyVBUzOk06', 'admin', 'Alcázar de San Juan', NOW(), NOW()),
('Usuario Demo', 'usuario@bookswap.test', '$2y$12$23vgw0yY.AQeQUvkRPRuDuTR96jo6UXaph3ApNatKqYSyVBUzOk06', 'usuario', 'Ciudad Real', NOW(), NOW());

-- Unos libros de ejemplo. Para tener los 1000 de prueba usa: php artisan db:seed
INSERT INTO libros (user_id, titulo, autor, isbn, genero, anio, estado, sinopsis, created_at, updated_at) VALUES
(2, 'Don Quijote de la Mancha', 'Miguel de Cervantes', '978-84-376-0494-7', 'Novela', 1605, 'disponible', 'Las aventuras de un hidalgo manchego que se cree caballero andante.', NOW(), NOW()),
(2, 'La sombra del viento', 'Carlos Ruiz Zafón', NULL, 'Misterio', 2001, 'disponible', 'Un niño descubre un libro maldito en el Cementerio de los Libros Olvidados.', NOW(), NOW()),
(1, 'Clean Code', 'Robert C. Martin', NULL, 'Informática', 2008, 'disponible', 'Buenas prácticas para escribir código limpio.', NOW(), NOW());
