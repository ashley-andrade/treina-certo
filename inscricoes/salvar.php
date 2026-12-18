<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor'));

// Pega os dados enviados pelo formulario
$id_colaborador = (int) ($_POST['id_colaborador'] ?? 0);
$id_turma       = (int) ($_POST['id_turma'] ?? 0);
$edicao         = (int) ($_POST['edicao'] ?? 0);

// Os dois ids sao obrigatorios
if ($id_colaborador <= 0 || $id_turma <= 0) {
    header('Location: formulario.php?erro=dados');
    exit;
}

if ($edicao == 1) {
    // ---- Edicao: lancar presenca, nota e status ----
    $presenca       = $_POST['presenca'] ?? '';
    $nota           = $_POST['nota'] ?? '';
    $status         = $_POST['status'] ?? 'inscricao';
    $data_conclusao = $_POST['data_conclusao'] ?? '';

    // Campo vazio vira NULL
    $presenca = $presenca != '' ? (float) $presenca : null;
    $nota     = $nota != '' ? (float) $nota : null;

    // Se concluiu e nao informou a data, usa hoje
    if ($status == 'concluido' && $data_conclusao == '') {
        $data_conclusao = date('Y-m-d');
    }
    $data_conclusao = $data_conclusao != '' ? $data_conclusao : null;

    // Calcula a validade: data de conclusao + meses de validade do treinamento
    $data_validade = null;
    if ($status == 'concluido' && $data_conclusao != null) {
        $stmt = $conexao->prepare(
            'SELECT tr.validade_meses
             FROM turma t
             JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
             WHERE t.id_turma = ?'
        );
        $stmt->execute(array($id_turma));
        $validade_meses = $stmt->fetchColumn();

        if ($validade_meses > 0) {
            // DateTime e DateInterval fazem a conta de meses para nos
            $data = new DateTime($data_conclusao);
            $data->add(new DateInterval('P' . (int) $validade_meses . 'M'));
            $data_validade = $data->format('Y-m-d');
        }
    }

    $stmt = $conexao->prepare(
        'UPDATE inscricao
         SET status = ?, presenca = ?, nota = ?, data_conclusao = ?, data_validade = ?
         WHERE id_colaborador = ? AND id_turma = ?'
    );
    $stmt->execute(array($status, $presenca, $nota, $data_conclusao, $data_validade, $id_colaborador, $id_turma));

    header('Location: index.php?msg=ok');
    exit;
}

// ---- Inscricao nova ----
// Nao permite a mesma dupla colaborador + turma duas vezes
$stmt = $conexao->prepare('SELECT COUNT(*) FROM inscricao WHERE id_colaborador = ? AND id_turma = ?');
$stmt->execute(array($id_colaborador, $id_turma));
if ($stmt->fetchColumn() > 0) {
    header('Location: index.php?msg=duplicado');
    exit;
}

$stmt = $conexao->prepare(
    'INSERT INTO inscricao (id_colaborador, id_turma, data_inscricao, status)
     VALUES (?, ?, ?, ?)'
);
$stmt->execute(array($id_colaborador, $id_turma, date('Y-m-d'), 'inscricao'));

header('Location: index.php?msg=ok');
exit;
