<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Pega os dados enviados pelo formulario
$id             = (int) ($_POST['id'] ?? 0);
$id_treinamento = (int) ($_POST['id_treinamento'] ?? 0);
$data_inicio    = $_POST['data_inicio'] ?? '';
$data_fim       = $_POST['data_fim'] ?? '';

// Toda turma precisa de um treinamento
if ($id_treinamento <= 0) {
    header('Location: formulario.php?erro=treinamento');
    exit;
}

// Campo vazio deve virar NULL no banco
$data_inicio = $data_inicio != '' ? $data_inicio : null;
$data_fim    = $data_fim != '' ? $data_fim : null;

if ($id > 0) {
    // Edicao: UPDATE com prepared statement
    $stmt = $conexao->prepare(
        'UPDATE turma
         SET id_treinamento = ?, data_inicio = ?, data_fim = ?
         WHERE id_turma = ?'
    );
    $stmt->execute(array($id_treinamento, $data_inicio, $data_fim, $id));
} else {
    // Cadastro novo: INSERT com prepared statement
    $stmt = $conexao->prepare(
        'INSERT INTO turma (id_treinamento, data_inicio, data_fim)
         VALUES (?, ?, ?)'
    );
    $stmt->execute(array($id_treinamento, $data_inicio, $data_fim));
}

// Volta para a lista mostrando a mensagem de sucesso
header('Location: index.php?msg=ok');
exit;
