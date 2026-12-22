<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));

$id_treinamento = (int) ($_POST['id_treinamento'] ?? 0);
$respostas      = $_POST['resposta'] ?? array();
$id_colaborador = (int) ($_SESSION['id_colaborador'] ?? 0);

if ($id_treinamento <= 0 || $id_colaborador <= 0) {
    header('Location: index.php');
    exit;
}

// Alternativa correta de cada pergunta
$stmt = $conexao->prepare(
    'SELECT q.id_questao, a.id_alternativa AS correta
     FROM questao q
     LEFT JOIN alternativa a ON a.id_questao = q.id_questao AND a.correta = 1
     WHERE q.id_treinamento = ?'
);
$stmt->execute(array($id_treinamento));
$gabarito = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Corrige
$total   = count($gabarito);
$acertos = 0;
foreach ($gabarito as $g) {
    $marcada = (int) ($respostas[$g['id_questao']] ?? 0);
    if ($g['correta'] && $marcada == (int) $g['correta']) {
        $acertos++;
    }
}

$nota = $total > 0 ? round($acertos / $total * 10, 2) : 0;

// Guarda a tentativa
$stmt = $conexao->prepare('INSERT INTO tentativa (id_colaborador, id_treinamento, nota) VALUES (?, ?, ?)');
$stmt->execute(array($id_colaborador, $id_treinamento, $nota));

// Aprovado: conclui as inscricoes pendentes desse treinamento
if ($nota >= 7) {
    $stmt = $conexao->prepare('SELECT validade_meses FROM treinamento WHERE id_treinamento = ?');
    $stmt->execute(array($id_treinamento));
    $validade_meses = (int) $stmt->fetchColumn();

    $data_conclusao = date('Y-m-d');
    $data_validade  = null;

    if ($validade_meses > 0) {
        $data = new DateTime($data_conclusao);
        $data->add(new DateInterval('P' . $validade_meses . 'M'));
        $data_validade = $data->format('Y-m-d');
    }

    $stmt = $conexao->prepare(
        "UPDATE inscricao i
         JOIN turma t ON t.id_turma = i.id_turma
         SET i.status = 'concluido', i.nota = ?, i.data_conclusao = ?, i.data_validade = ?
         WHERE i.id_colaborador = ? AND t.id_treinamento = ? AND i.status = 'inscricao'"
    );
    $stmt->execute(array($nota, $data_conclusao, $data_validade, $id_colaborador, $id_treinamento));

    header('Location: ver.php?id=' . $id_treinamento . '&msg=aprovado&nota=' . $nota);
} else {
    header('Location: ver.php?id=' . $id_treinamento . '&msg=reprovado&nota=' . $nota);
}
exit;
