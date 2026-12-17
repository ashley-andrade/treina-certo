-- Banco do sistema de Gestao de Treinamentos
-- Importe este arquivo no phpMyAdmin (aba Importar)

CREATE DATABASE IF NOT EXISTS gestao_treinamentos
  DEFAULT CHARACTER SET utf8mb4;

USE gestao_treinamentos;

-- Departamentos da empresa
CREATE TABLE departamento (
  id_departamento INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(100) NOT NULL,
  responsavel VARCHAR(100)
);

-- Funcionarios, cada um em um departamento
CREATE TABLE colaborador (
  id_colaborador INT AUTO_INCREMENT PRIMARY KEY,
  id_departamento INT,
  nome VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  cargo VARCHAR(100),
  data_admissao DATE,
  FOREIGN KEY (id_departamento) REFERENCES departamento(id_departamento)
);

-- Tipos de treinamento
CREATE TABLE treinamento (
  id_treinamento INT AUTO_INCREMENT PRIMARY KEY,
  titulo VARCHAR(150) NOT NULL,
  descricao TEXT,
  carga_horaria INT,
  modalidade ENUM('presencial','online','hibrido'),
  obrigatorio ENUM('sim','nao') DEFAULT 'nao',
  validade_meses INT
);

-- Cada turma e uma "edicao" de um treinamento, com datas
CREATE TABLE turma (
  id_turma INT AUTO_INCREMENT PRIMARY KEY,
  id_treinamento INT NOT NULL,
  data_inicio DATE,
  data_fim DATE,
  FOREIGN KEY (id_treinamento) REFERENCES treinamento(id_treinamento)
);

-- Inscricao: o par colaborador + turma identifica cada linha
CREATE TABLE inscricao (
  id_colaborador INT NOT NULL,
  id_turma INT NOT NULL,
  data_inscricao DATE,
  status ENUM('inscricao','concluido','reprovado','cancelado') DEFAULT 'inscricao',
  presenca DECIMAL(5,2),
  nota DECIMAL(4,2),
  data_conclusao DATE,
  data_validade DATE,
  PRIMARY KEY (id_colaborador, id_turma),
  FOREIGN KEY (id_colaborador) REFERENCES colaborador(id_colaborador),
  FOREIGN KEY (id_turma) REFERENCES turma(id_turma)
);

-- Dados de exemplo para testar
INSERT INTO departamento (nome, responsavel)
  VALUES ('Recursos Humanos', 'Ana Souza');

INSERT INTO colaborador (id_departamento, nome, email, cargo, data_admissao)
  VALUES (1, 'Carlos Lima', 'carlos@empresa.com', 'Analista', '2024-02-01');

INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses)
  VALUES ('Seguranca no Trabalho', 'Uso correto de EPIs', 8, 'presencial', 'sim', 12);

INSERT INTO turma (id_treinamento, data_inicio, data_fim)
  VALUES (1, '2026-01-10', '2026-01-11');

INSERT INTO inscricao (id_colaborador, id_turma, data_inscricao)
  VALUES (1, 1, '2026-01-05');
