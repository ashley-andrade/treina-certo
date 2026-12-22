<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id_questao     = (int) ($_GET['id_questao'] ?? 0);
$id_treinamento = (int) ($_GET['id_treinamento'] ?? 0);

// Apaga as alternativas e depois a pergunta
$stmt = $conexao->prepare('DELETE FROM alternativa WHERE id_questao = ?');
$stmt->execute(array($id_questao));

$stmt = $conexao->prepare('DELETE FROM questao WHERE id_questao = ?');
$stmt->execute(array($id_questao));

header('Location: quiz.php?id_treinamento=' . $id_treinamento);
exit;
