-- Script do banco de dados da Prova A1 - Grupo 16
-- Cria a base de dados provaA1 e a tabela Perfume

SET NAMES utf8mb4;

CREATE DATABASE IF NOT EXISTS provaA1
    DEFAULT CHARACTER SET utf8mb4;
USE provaA1;

CREATE TABLE IF NOT EXISTS Perfume (
    perCodigo         INT           NOT NULL AUTO_INCREMENT,
    perNome           VARCHAR(100)  NOT NULL,
    perMarca          VARCHAR(60)   NOT NULL,
    perFragrancia     VARCHAR(60)   NOT NULL,
    perVolume         INT           NOT NULL,
    perPreco          DECIMAL(10,2) NOT NULL,
    perDataFabricacao DATE          NOT NULL,
    PRIMARY KEY (perCodigo)
) DEFAULT CHARSET = utf8mb4;

-- Alguns registros de exemplo
INSERT INTO Perfume (perNome, perMarca, perFragrancia, perVolume, perPreco, perDataFabricacao) VALUES
    ('Malbec', 'O Boticário', 'Amadeirado', 100, 189.90, '2024-03-15'),
    ('Kaiak', 'Natura', 'Aquático', 100, 159.90, '2024-05-02'),
    ('Coffee Woman', 'O Boticário', 'Oriental', 100, 179.90, '2024-07-20');
