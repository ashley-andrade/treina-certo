<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Pega os dados enviados pelo formulario
$id              = (int) ($_POST['id'] ?? 0);
$nome            = trim($_POST['nome'] ?? '');
$email           = trim($_POST['email'] ?? '');
$cargo           = trim($_POST['cargo'] ?? '');
$data_admissao   = $_POST['data_admissao'] ?? '';
$id_departamento = (int) ($_POST['id_departamento'] ?? 0);

// Nome e obrigatorio
if ($nome == '') {
    header('Location: formulario.php?erro=nome');
    exit;
}

// Campo vazio deve virar NULL no banco
$data_admissao   = $data_admissao != '' ? $data_admissao : null;
$id_departamento = $id_departamento > 0 ? $id_departamento : null;

if ($id > 0) {
    // Edicao: UPDATE com prepared statement
    $stmt = $conexao->prepare(
        'UPDATE colaborador
         SET id_departamento = ?, nome = ?, email = ?, cargo = ?, data_admissao = ?
         WHERE id_colaborador = ?'
    );
    $stmt->execute(array($id_departamento, $nome, $email, $cargo, $data_admissao, $id));
} else {
    // Cadastro novo: INSERT com prepared statement
    $stmt = $conexao->prepare(
        'INSERT INTO colaborador (id_departamento, nome, email, cargo, data_admissao)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute(array($id_departamento, $nome, $email, $cargo, $data_admissao));
}

// Volta para a lista mostrando a mensagem de sucesso
header('Location: index.php?msg=ok');
exit;
