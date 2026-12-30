-- Cria o banco de dados em uma instalação nova.
-- Instalação nova
-- Cria o banco
CREATE DATABASE IF NOT EXISTS plannerGo DEFAULT CHARACTER SET utf8mb4;
USE plannerGo;

-- Tabela de usuários
CREATE TABLE IF NOT EXISTS usuario (
  -- Número único do usuário
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  -- Nome
  nome VARCHAR(120) NOT NULL,
  -- E-mail, sem repetir
  email VARCHAR(190) NOT NULL UNIQUE,
  -- Senha protegida
  senha VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabela de eventos
CREATE TABLE IF NOT EXISTS events (
  -- Número único do evento
  id INT AUTO_INCREMENT PRIMARY KEY,
  -- Dono do evento
  id_usuario INT NOT NULL,
  -- Nome do evento
  title VARCHAR(220) NOT NULL,
  -- Cor (categoria)
  color VARCHAR(10) NOT NULL,
  -- Início
  start DATETIME NOT NULL,
  -- Fim
  end DATETIME NULL,
  -- Anotações
  note VARCHAR(220) NULL,
  INDEX (id_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
