-- Dados de exemplo para demonstracao do sistema
--
-- ORDEM DE IMPORTACAO no phpMyAdmin:
--   1) banco.sql
--   2) banco_auth.sql
--   3) banco_lms.sql
--   4) dados_exemplo.sql  (este arquivo)
--
-- Pode ser importado em um banco que ja tem dados: nao duplica
-- treinamentos, turmas nem inscricoes, e usa os colaboradores existentes.

USE gestao_treinamentos;

-- ============================================================
-- 1. Treinamentos (cria apenas os que ainda nao existem)
-- ============================================================
SET @t_nr10 := (SELECT id_treinamento FROM treinamento WHERE titulo = 'NR-10 - Seguranca em Instalacoes Eletricas' LIMIT 1);
INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses, conteudo)
SELECT 'NR-10 - Seguranca em Instalacoes Eletricas', 'Formacao obrigatoria para trabalho com eletricidade.', 40, 'presencial', 'sim', 24, 'Material: normas de seguranca, desligamento seguro, uso de EPIs e procedimentos de emergencia.'
WHERE @t_nr10 IS NULL;

SET @t_socorros := (SELECT id_treinamento FROM treinamento WHERE titulo = 'Primeiros Socorros' LIMIT 1);
INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses, conteudo)
SELECT 'Primeiros Socorros', 'Atendimento inicial em emergencias.', 8, 'presencial', 'sim', 12, 'Conteudo: avaliacao da vitima, RCP, hemorragias e acionamento do SAMU (192).'
WHERE @t_socorros IS NULL;

SET @t_brigada := (SELECT id_treinamento FROM treinamento WHERE titulo = 'Brigada de Incendio' LIMIT 1);
INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses, conteudo)
SELECT 'Brigada de Incendio', 'Prevencao e combate a incendios.', 16, 'presencial', 'sim', 12, 'Conteudo: classes de fogo, extintores, evasao e ponto de encontro.'
WHERE @t_brigada IS NULL;

SET @t_lgpd := (SELECT id_treinamento FROM treinamento WHERE titulo = 'LGPD e Seguranca da Informacao' LIMIT 1);
INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses, conteudo)
SELECT 'LGPD e Seguranca da Informacao', 'Protecao de dados pessoais no dia a dia.', 4, 'online', 'nao', 12, 'Conteudo: bases legais, boas praticas, senhas fortes e golpes de phishing.'
WHERE @t_lgpd IS NULL;

-- Recarrega os ids
SET @t_nr10     := (SELECT id_treinamento FROM treinamento WHERE titulo = 'NR-10 - Seguranca em Instalacoes Eletricas' LIMIT 1);
SET @t_socorros := (SELECT id_treinamento FROM treinamento WHERE titulo = 'Primeiros Socorros' LIMIT 1);
SET @t_brigada  := (SELECT id_treinamento FROM treinamento WHERE titulo = 'Brigada de Incendio' LIMIT 1);
SET @t_lgpd     := (SELECT id_treinamento FROM treinamento WHERE titulo = 'LGPD e Seguranca da Informacao' LIMIT 1);

-- ============================================================
-- 2. Turmas antigas (uma edicao por treinamento, criada uma unica vez)
-- ============================================================
SET @tu_nr10 := (SELECT id_turma FROM turma WHERE id_treinamento = @t_nr10 AND data_inicio = '2024-02-05' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_nr10, '2024-02-05', '2024-02-09' WHERE @tu_nr10 IS NULL;
SET @tu_nr10 := (SELECT id_turma FROM turma WHERE id_treinamento = @t_nr10 AND data_inicio = '2024-02-05' LIMIT 1);

SET @tu_socorros := (SELECT id_turma FROM turma WHERE id_treinamento = @t_socorros AND data_inicio = '2024-03-12' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_socorros, '2024-03-12', '2024-03-13' WHERE @tu_socorros IS NULL;
SET @tu_socorros := (SELECT id_turma FROM turma WHERE id_treinamento = @t_socorros AND data_inicio = '2024-03-12' LIMIT 1);

SET @tu_brigada := (SELECT id_turma FROM turma WHERE id_treinamento = @t_brigada AND data_inicio = '2024-04-22' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_brigada, '2024-04-22', '2024-04-24' WHERE @tu_brigada IS NULL;
SET @tu_brigada := (SELECT id_turma FROM turma WHERE id_treinamento = @t_brigada AND data_inicio = '2024-04-22' LIMIT 1);

SET @tu_lgpd := (SELECT id_turma FROM turma WHERE id_treinamento = @t_lgpd AND data_inicio = '2024-06-10' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_lgpd, '2024-06-10', '2024-06-10' WHERE @tu_lgpd IS NULL;
SET @tu_lgpd := (SELECT id_turma FROM turma WHERE id_treinamento = @t_lgpd AND data_inicio = '2024-06-10' LIMIT 1);

-- ============================================================
-- 3. Colaboradores existentes (primeiros 5, com fallback)
-- ============================================================
SET @c1 := (SELECT id_colaborador FROM colaborador ORDER BY id_colaborador LIMIT 1);
SET @c2 := (SELECT id_colaborador FROM colaborador ORDER BY id_colaborador LIMIT 1 OFFSET 1);
SET @c3 := (SELECT id_colaborador FROM colaborador ORDER BY id_colaborador LIMIT 1 OFFSET 2);
SET @c4 := (SELECT id_colaborador FROM colaborador ORDER BY id_colaborador LIMIT 1 OFFSET 3);
SET @c5 := (SELECT id_colaborador FROM colaborador ORDER BY id_colaborador LIMIT 1 OFFSET 4);

SET @c2 := COALESCE(@c2, @c1);
SET @c3 := COALESCE(@c3, @c1);
SET @c4 := COALESCE(@c4, @c1);
SET @c5 := COALESCE(@c5, @c1);

-- ============================================================
-- 4. Inscricoes CONCLUIDAS no passado
--    data_validade < hoje  =>  aparecem no relatorio de vencidos
-- ============================================================
INSERT IGNORE INTO inscricao
  (id_colaborador, id_turma, data_inscricao, status, presenca, nota, data_conclusao, data_validade, prazo)
VALUES
  (@c1, @tu_nr10,     '2024-01-20', 'concluido', 100, 9.5, '2024-02-09', '2026-02-09', '2024-02-09'),
  (@c2, @tu_nr10,     '2024-01-22', 'concluido',  95, 8.0, '2024-02-09', '2026-02-09', '2024-02-09'),
  (@c1, @tu_socorros, '2024-03-01', 'concluido', 100, 9.0, '2024-03-13', '2025-03-13', '2024-03-13'),
  (@c3, @tu_socorros, '2024-03-02', 'concluido',  90, 8.5, '2024-03-13', '2025-03-13', '2024-03-13'),
  (@c4, @tu_brigada,  '2024-04-10', 'concluido', 100, 9.8, '2024-04-24', '2025-04-24', '2024-04-24'),
  (@c5, @tu_brigada,  '2024-04-11', 'concluido',  85, 7.5, '2024-04-24', '2025-04-24', '2024-04-24'),
  (@c3, @tu_lgpd,     '2024-06-01', 'concluido', 100, 10.0, '2024-06-10', '2025-06-10', '2024-06-10');

-- Um treinamento ainda VALIDO (nao deve aparecer em vencidos)
SET @tu_socorros_nova := (SELECT id_turma FROM turma WHERE id_treinamento = @t_socorros AND data_inicio = '2026-12-09' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_socorros, '2026-12-09', '2026-12-10' WHERE @tu_socorros_nova IS NULL;
SET @tu_socorros_nova := (SELECT id_turma FROM turma WHERE id_treinamento = @t_socorros AND data_inicio = '2026-12-09' LIMIT 1);

INSERT IGNORE INTO inscricao
  (id_colaborador, id_turma, data_inscricao, status, presenca, nota, data_conclusao, data_validade, prazo)
VALUES
  (@c2, @tu_socorros_nova, '2026-11-20', 'concluido', 100, 9.0, '2026-12-10', '2027-12-10', '2026-12-10');

-- ============================================================
-- 5. Pendencias (para o painel "Meus treinamentos")
-- ============================================================
-- Pendencia com prazo futuro
SET @tu_nr10_nova := (SELECT id_turma FROM turma WHERE id_treinamento = @t_nr10 AND data_inicio = '2027-01-15' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_nr10, '2027-01-15', '2027-01-19' WHERE @tu_nr10_nova IS NULL;
SET @tu_nr10_nova := (SELECT id_turma FROM turma WHERE id_treinamento = @t_nr10 AND data_inicio = '2027-01-15' LIMIT 1);

INSERT IGNORE INTO inscricao (id_colaborador, id_turma, data_inscricao, status, prazo)
VALUES (@c2, @tu_nr10_nova, CURDATE(), 'inscricao', '2027-01-19');

-- Pendencia ja VENCIDA
SET @tu_brigada_antiga := (SELECT id_turma FROM turma WHERE id_treinamento = @t_brigada AND data_inicio = '2026-11-10' LIMIT 1);
INSERT INTO turma (id_treinamento, data_inicio, data_fim) SELECT @t_brigada, '2026-11-10', '2026-11-12' WHERE @tu_brigada_antiga IS NULL;
SET @tu_brigada_antiga := (SELECT id_turma FROM turma WHERE id_treinamento = @t_brigada AND data_inicio = '2026-11-10' LIMIT 1);

INSERT IGNORE INTO inscricao (id_colaborador, id_turma, data_inscricao, status, prazo)
VALUES (@c3, @tu_brigada_antiga, '2026-10-01', 'inscricao', '2026-11-12');

-- ============================================================
-- 6. Quiz de exemplo (Primeiros Socorros)
-- ============================================================
SET @q1 := (SELECT id_questao FROM questao WHERE id_treinamento = @t_socorros AND enunciado = 'Qual e o numero telefonico do SAMU?' LIMIT 1);
INSERT INTO questao (id_treinamento, enunciado) SELECT @t_socorros, 'Qual e o numero telefonico do SAMU?' WHERE @q1 IS NULL;
SET @q1 := (SELECT id_questao FROM questao WHERE id_treinamento = @t_socorros AND enunciado = 'Qual e o numero telefonico do SAMU?' LIMIT 1);

SET @alt := (SELECT COUNT(*) FROM alternativa WHERE id_questao = @q1);
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q1, '190', 0 WHERE @alt = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q1, '192', 1 WHERE @alt = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q1, '193', 0 WHERE @alt = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q1, '180', 0 WHERE @alt = 0;

SET @q2 := (SELECT id_questao FROM questao WHERE id_treinamento = @t_socorros AND enunciado = 'Em uma parada cardiorrespiratoria, o que fazer primeiro?' LIMIT 1);
INSERT INTO questao (id_treinamento, enunciado) SELECT @t_socorros, 'Em uma parada cardiorrespiratoria, o que fazer primeiro?' WHERE @q2 IS NULL;
SET @q2 := (SELECT id_questao FROM questao WHERE id_treinamento = @t_socorros AND enunciado = 'Em uma parada cardiorrespiratoria, o que fazer primeiro?' LIMIT 1);

SET @alt2 := (SELECT COUNT(*) FROM alternativa WHERE id_questao = @q2);
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q2, 'Acionar o SAMU e iniciar compressoes toracicas', 1 WHERE @alt2 = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q2, 'Dar agua a vitima', 0 WHERE @alt2 = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q2, 'Esperar ela acordar', 0 WHERE @alt2 = 0;
INSERT INTO alternativa (id_questao, texto, correta) SELECT @q2, 'Levar a vitima dirigindo', 0 WHERE @alt2 = 0;
