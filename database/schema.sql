CREATE DATABASE IF NOT EXISTS barberagenda
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE barberagenda;

CREATE TABLE IF NOT EXISTS usuarios (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(100) NOT NULL,
    telefone VARCHAR(15) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    senha_hash VARCHAR(255) NOT NULL
);
