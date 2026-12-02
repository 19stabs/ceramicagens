CREATE DATABASE IF NOT EXISTS margem_papelaria
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE margem_papelaria;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(80) NOT NULL,
    categoria VARCHAR(20) NOT NULL,
    preco DECIMAL(8, 2) UNSIGNED NOT NULL,
    estoque INT UNSIGNED NOT NULL
);

INSERT IGNORE INTO produtos (id, nome, categoria, preco, estoque) VALUES
    (1, 'Caderno brochura A5', 'Cadernos', 24.90, 12),
    (2, 'Caneta gel azul', 'Escrita', 8.50, 30),
    (3, 'Estojo de lona', 'Acessórios', 32.00, 5);
