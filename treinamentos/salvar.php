<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Pega os dados enviados pelo formulario
$id             = (int) ($_POST['id'] ?? 0);
$titulo         = trim($_POST['titulo'] ?? '');
$descricao      = trim($_POST['descricao'] ?? '');
$carga_horaria  = $_POST['carga_horaria'] ?? '';
$modalidade     = $_POST['modalidade'] ?? 'presencial';
$obrigatorio    = $_POST['obrigatorio'] ?? 'nao';
$validade_meses = $_POST['validade_meses'] ?? '';

// Titulo e obrigatorio
if ($titulo == '') {
    header('Location: formulario.php?erro=titulo');
    exit;
}

// Campo vazio deve virar NULL no banco
$carga_horaria  = $carga_horaria != '' ? (int) $carga_horaria : null;
$validade_meses = $validade_meses != '' ? (int) $validade_meses : null;

if ($id > 0) {
    // Edicao: UPDATE com prepared statement
    $stmt = $conexao->prepare(
        'UPDATE treinamento
         SET titulo = ?, descricao = ?, carga_horaria = ?, modalidade = ?, obrigatorio = ?, validade_meses = ?
         WHERE id_treinamento = ?'
    );
    $stmt->execute(array($titulo, $descricao, $carga_horaria, $modalidade, $obrigatorio, $validade_meses, $id));
} else {
    // Cadastro novo: INSERT com prepared statement
    $stmt = $conexao->prepare(
        'INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute(array($titulo, $descricao, $carga_horaria, $modalidade, $obrigatorio, $validade_meses));
}

// Volta para a lista mostrando a mensagem de sucesso
header('Location: index.php?msg=ok');
exit;
