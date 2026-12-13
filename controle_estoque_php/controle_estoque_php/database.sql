CREATE DATABASE IF NOT EXISTS controle_estoque
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE controle_estoque;

CREATE TABLE IF NOT EXISTS produtos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(120) NOT NULL,
    descricao TEXT NULL,
    categoria VARCHAR(80) NULL,
    quantidade INT UNSIGNED NOT NULL DEFAULT 0,
    preco DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Dados de exemplo opcionais:
INSERT INTO produtos (nome, descricao, categoria, quantidade, preco) VALUES
('Caderno', 'Caderno universitário de 10 matérias', 'Papelaria', 25, 18.90),
('Caneta azul', 'Caneta esferográfica azul', 'Papelaria', 50, 2.50);
