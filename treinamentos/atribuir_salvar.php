<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id_turma      = (int) ($_POST['id_turma'] ?? 0);
$prazo         = $_POST['prazo'] ?? '';
$colaboradores = $_POST['colaboradores'] ?? array();
$departamentos = $_POST['departamentos'] ?? array();

$prazo = $prazo != '' ? $prazo : null;

if ($id_turma <= 0) {
    header('Location: atribuir.php?erro=1');
    exit;
}

// Junta os colaboradores marcados individualmente
$todos = array_map('intval', $colaboradores);

// E os colaboradores dos departamentos escolhidos
if ($departamentos) {
    $ids = array_map('intval', $departamentos);
    $marcadores = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $conexao->prepare("SELECT id_colaborador FROM colaborador WHERE id_departamento IN ($marcadores)");
    $stmt->execute($ids);
    $todos = array_merge($todos, $stmt->fetchAll(PDO::FETCH_COLUMN));
}

$todos = array_unique(array_filter($todos));

if (!$todos) {
    header('Location: atribuir.php?erro=1');
    exit;
}

// INSERT IGNORE: quem ja esta na turma e simplesmente ignorado
$stmt = $conexao->prepare(
    "INSERT IGNORE INTO inscricao (id_colaborador, id_turma, data_inscricao, status, prazo)
     VALUES (?, ?, CURDATE(), 'inscricao', ?)"
);

$contagem = 0;
foreach ($todos as $id_colaborador) {
    $stmt->execute(array($id_colaborador, $id_turma, $prazo));
    $contagem += $stmt->rowCount();
}

header('Location: atribuir.php?msg=' . $contagem);
exit;
