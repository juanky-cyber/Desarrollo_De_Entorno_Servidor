CREATE DATABASE IF NOT EXISTS parking_db
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE parking_db;


CREATE TABLE IF NOT EXISTS coches (
    id INT AUTO_INCREMENT PRIMARY KEY,
    matricula VARCHAR(20) NOT NULL UNIQUE,
    modelo VARCHAR(100) NOT NULL,
    velocidad INT NOT NULL DEFAULT 0
);

CREATE TABLE IF NOT EXISTS plazas_parking (
    id INT PRIMARY KEY,
    total_plazas INT NOT NULL,
    plazas_ocupadas INT NOT NULL
);