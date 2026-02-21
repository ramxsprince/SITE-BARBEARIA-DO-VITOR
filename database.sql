-- database.sql - Banco de Dados MySQL
CREATE DATABASE IF NOT EXISTS vgducorte CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE vgducorte;

CREATE TABLE IF NOT EXISTS agendamentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20) NOT NULL,
    servico VARCHAR(100) NOT NULL,
    barbeiro VARCHAR(100) NOT NULL,
    data DATE NOT NULL,
    horario TIME NOT NULL,
    pagamento VARCHAR(50) NOT NULL,
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Índices para performance
CREATE INDEX idx_data_horario ON agendamentos(data, horario);
CREATE INDEX idx_barbeiro ON agendamentos(barbeiro);
CREATE INDEX idx_pagamento ON agendamentos(pagamento);

-- Tabela de barbeiros
CREATE TABLE IF NOT EXISTS barbeiros (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    telefone VARCHAR(20),
    instagram VARCHAR(255),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir barbeiros padrão
INSERT INTO barbeiros (nome, telefone, instagram) VALUES
('Brayan', '', 'https://instagram.fpoa34-1.fna.fbcdn.net/v/t51.2885-19/619392765_18067454198540777_2293819470591551068_n.jpg?stp=dst-jpg_s150x150_tt6&efg=eyJ2ZW5jb2RlX3RhZyI6InByb2ZpbGVfcGljLmRqYW5nby4xMDgwLmMyIn0&_nc_ht=instagram.fpoa34-1.fna.fbcdn.net&_nc_cat=105&_nc_oc=Q6cZ2QHxr_3ABTT7qc0ShPlRWWXz0e9LUVHiJLi7h_7FrcFOUWQpGk73bNha4WByDE7hBWizOsCK8JyAdD_IYWku2pH0&_nc_ohc=WqeEj_UIaJ4Q7kNvwFheKtt&_nc_gid=zft52RI7Wry_yImEKBmKQw&edm=AE-LrgUBAAAA&ccb=7-5&oh=00_Afs-kzAaaMQ9YyKchMR-mqjMseIh84ifFNB_l47gBPxR5w&oe=699854A0&_nc_sid=8353fa'),
('Vitor Gruszczynski', '', 'https://instagram.fpoa34-1.fna.fbcdn.net/v/t51.2885-19/621148235_17845292250672875_4368971448203564606_n.jpg?stp=dst-jpg_s150x150_tt6&efg=eyJ2ZW5jb2RlX3RhZyI6InByb2ZpbGVfcGljLmRqYW5nby4xMDgwLmMyIn0&_nc_ht=instagram.fpoa34-1.fna.fbcdn.net&_nc_cat=111&_nc_oc=Q6cZ2QHXhFWRfKvoLd0-94rn3si1psnJFIqr_IRtEyiYrp5vVBVukpynGJBSL5J9hvx1gph4Av0ZLIMgyQRYxBdjeQr1&_nc_ohc=CXfuBE1NQQ8Q7kNvwHByRmi&_nc_gid=KIw7U3OZT1Gk8AkA_uWhkw&edm=AHzjunoBAAAA&ccb=7-5&oh=00_AfudXttF3qsY8GLpndEp-bcyJgQmfivA5HUTQBwMIJ6aGw&oe=6998467F&_nc_sid=ba8368');

-- Tabela de serviços e preços
CREATE TABLE IF NOT EXISTS servicos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(255) NOT NULL,
    preco DECIMAL(10,2) NOT NULL,
    descricao VARCHAR(500),
    criado_em TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Inserir serviços padrão
INSERT INTO servicos (nome, preco, descricao) VALUES
('Corte', 30.00, 'Corte masculino tradicional e moderno'),
('Corte + Pigmentação', 45.00, 'Corte com pigmentação para uniforme dos fios'),
('Luzes', 90.00, 'Luzes para clareamento parcial'),
('Platinado', 130.00, 'Descoloração e platinação profissional');