CREATE DATABASE IF NOT EXISTS wayama_auto_bd 
DEFAULT CHARACTER SET utf8mb4 
COLLATE utf8mb4_unicode_ci;

USE wayama_auto_bd;

CREATE TABLE avaliacoes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nome VARCHAR(150) NOT NULL,
    telefone VARCHAR(30) NOT NULL,
    marca_veiculo VARCHAR(100) NOT NULL,
    modelo_veiculo VARCHAR(100) NOT NULL,
    ano INT NULL,
    quilometragem VARCHAR(50) NULL,
    servico VARCHAR(150) DEFAULT 'Não sei / preciso de diagnóstico',
    descricao_problema TEXT NOT NULL,
    foto_avaria VARCHAR(255) NULL,
    status VARCHAR(50) DEFAULT 'Pendente',
    data_solicitacao TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
