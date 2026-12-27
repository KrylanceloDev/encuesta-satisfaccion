CREATE DATABASE IF NOT EXISTS encuesta_satisfaccion_db
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE encuesta_satisfaccion_db;

CREATE TABLE IF NOT EXISTS encuestas_satisfaccion (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    correo VARCHAR(255) NOT NULL,
    calificacion TINYINT UNSIGNED NOT NULL DEFAULT 5,
    comentarios VARCHAR(500) NULL,
    fecha_registro TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_correo (correo)
) ENGINE=InnoDB
  DEFAULT CHARACTER SET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;