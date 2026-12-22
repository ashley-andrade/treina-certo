<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id_treinamento = (int) ($_POST['id_treinamento'] ?? 0);
$enunciado      = trim($_POST['enunciado'] ?? '');
$alternativas   = $_POST['alternativas'] ?? array();
$correta        = (int) ($_POST['correta'] ?? 0);

if ($id_treinamento <= 0 || $enunciado == '') {
    header('Location: quiz.php?id_treinamento=' . $id_treinamento . '&erro=1');
    exit;
}

// Conta quantas alternativas vieram preenchidas
$preenchidas = 0;
foreach ($alternativas as $texto) {
    if (trim($texto) != '') {
        $preenchidas++;
    }
}

if ($preenchidas < 2) {
    header('Location: quiz.php?id_treinamento=' . $id_treinamento . '&erro=1');
    exit;
}

// Cria a pergunta
$stmt = $conexao->prepare('INSERT INTO questao (id_treinamento, enunciado) VALUES (?, ?)');
$stmt->execute(array($id_treinamento, $enunciado));
$id_questao = (int) $conexao->lastInsertId();

// Cria as alternativas (mantendo o indice original para saber qual e a correta)
$stmt = $conexao->prepare('INSERT INTO alternativa (id_questao, texto, correta) VALUES (?, ?, ?)');
foreach ($alternativas as $i => $texto) {
    $texto = trim($texto);
    if ($texto == '') {
        continue;
    }
    $stmt->execute(array($id_questao, $texto, $i == $correta ? 1 : 0));
}

header('Location: quiz.php?id_treinamento=' . $id_treinamento);
exit;
