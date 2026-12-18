<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Pega os dados enviados pelo formulario
$id          = (int) ($_POST['id'] ?? 0);
$nome        = trim($_POST['nome'] ?? '');
$responsavel = trim($_POST['responsavel'] ?? '');

// Nome e obrigatorio
if ($nome == '') {
    header('Location: formulario.php?erro=nome');
    exit;
}

if ($id > 0) {
    // Edicao: UPDATE com prepared statement
    $stmt = $conexao->prepare(
        'UPDATE departamento SET nome = ?, responsavel = ? WHERE id_departamento = ?'
    );
    $stmt->execute(array($nome, $responsavel, $id));
} else {
    // Cadastro novo: INSERT com prepared statement
    $stmt = $conexao->prepare(
        'INSERT INTO departamento (nome, responsavel) VALUES (?, ?)'
    );
    $stmt->execute(array($nome, $responsavel));
}

// Volta para a lista mostrando a mensagem de sucesso
header('Location: index.php?msg=ok');
exit;
