-- Autenticacao: tabela de usuarios do sistema
-- Importe este arquivo no phpMyAdmin DEPOIS do banco.sql

USE gestao_treinamentos;

-- Acesso ao sistema: uma linha por pessoa que pode entrar
-- (os dados da pessoa ficam em colaborador; aqui so a senha e o perfil)
CREATE TABLE IF NOT EXISTS usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  id_colaborador INT NOT NULL UNIQUE,
  senha VARCHAR(255) NOT NULL,
  perfil ENUM('administrador','tecnico_sst','instrutor','colaborador') NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (id_colaborador) REFERENCES colaborador(id_colaborador)
);

-- Colaborador administrador inicial
INSERT INTO colaborador (id_departamento, nome, email, cargo, data_admissao)
VALUES (NULL, 'Administrador', 'admin@empresa.com', 'Administrador', CURDATE());

-- Usuario administrador (senha: admin123)
INSERT INTO usuario (id_colaborador, senha, perfil, ativo)
VALUES (
  LAST_INSERT_ID(),
  '$2y$10$Oc1M7LkYBzU077T1nDT7Nu5PVo/LnpD4v9S9lfnLKiYDthNOiFskm',
  'administrador',
  1
);
