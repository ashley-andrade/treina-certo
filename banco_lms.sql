-- Evolucao do banco: recursos de LMS
-- (imagem do curso, material, prazo da inscricao e quiz)
--
-- Importe DEPOIS de banco.sql e banco_auth.sql, e ANTES de dados_exemplo.sql.
-- Importe uma unica vez no phpMyAdmin (aba Importar).

USE gestao_treinamentos;

-- Capa e material do treinamento
ALTER TABLE treinamento ADD COLUMN imagem VARCHAR(255) NULL;
ALTER TABLE treinamento ADD COLUMN conteudo TEXT NULL;

-- Prazo para o colaborador concluir a inscricao
ALTER TABLE inscricao ADD COLUMN prazo DATE NULL;

-- ===== Quiz =====
-- Uma pergunta pertence a um treinamento
CREATE TABLE questao (
  id_questao INT AUTO_INCREMENT PRIMARY KEY,
  id_treinamento INT NOT NULL,
  enunciado TEXT NOT NULL,
  FOREIGN KEY (id_treinamento) REFERENCES treinamento(id_treinamento)
    ON DELETE CASCADE
);

-- Cada pergunta tem alternativas; uma (ou mais) marcada como correta
CREATE TABLE alternativa (
  id_alternativa INT AUTO_INCREMENT PRIMARY KEY,
  id_questao INT NOT NULL,
  texto TEXT NOT NULL,
  correta TINYINT(1) NOT NULL DEFAULT 0,
  FOREIGN KEY (id_questao) REFERENCES questao(id_questao)
    ON DELETE CASCADE
);

-- Historico de tentativas do quiz
CREATE TABLE tentativa (
  id_tentativa INT AUTO_INCREMENT PRIMARY KEY,
  id_colaborador INT NOT NULL,
  id_treinamento INT NOT NULL,
  nota DECIMAL(4,2),
  data_tentativa DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_colaborador) REFERENCES colaborador(id_colaborador),
  FOREIGN KEY (id_treinamento) REFERENCES treinamento(id_treinamento)
);
