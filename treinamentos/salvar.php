<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Pega os dados enviados pelo formulario
$id             = (int) ($_POST['id'] ?? 0);
$titulo         = trim($_POST['titulo'] ?? '');
$descricao      = trim($_POST['descricao'] ?? '');
$conteudo       = trim($_POST['conteudo'] ?? '');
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
$conteudo       = $conteudo != '' ? $conteudo : null;

// Imagem atual (na edicao) para poder apagar a antiga se trocar
$imagem = null;
if ($id > 0) {
    $stmtAtual = $conexao->prepare('SELECT imagem FROM treinamento WHERE id_treinamento = ?');
    $stmtAtual->execute(array($id));
    $imagem = $stmtAtual->fetchColumn();
}

// Upload da capa (opcional)
if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
    $arquivo = $_FILES['imagem'];
    $info    = @getimagesize($arquivo['tmp_name']);

    // So aceita JPG, PNG ou WEBP com ate 2 MB
    $permitidos = array(
        IMAGETYPE_JPEG => 'jpg',
        IMAGETYPE_PNG  => 'png',
        IMAGETYPE_WEBP => 'webp'
    );

    $voltar = 'formulario.php?erro=imagem' . ($id > 0 ? '&id=' . $id : '');

    if (!$info || !isset($permitidos[$info[2]]) || $arquivo['size'] > 2 * 1024 * 1024) {
        header('Location: ' . $voltar);
        exit;
    }

    $pasta = __DIR__ . '/../public/treinamentos';
    if (!is_dir($pasta)) {
        mkdir($pasta, 0775, true);
    }

    $nomeArquivo = 'curso_' . uniqid() . '.' . $permitidos[$info[2]];
    $destino     = $pasta . '/' . $nomeArquivo;

    if (move_uploaded_file($arquivo['tmp_name'], $destino)) {
        // Apaga a capa antiga, se existia
        if ($imagem && file_exists(__DIR__ . '/../' . $imagem)) {
            unlink(__DIR__ . '/../' . $imagem);
        }
        $imagem = 'public/treinamentos/' . $nomeArquivo;
    }
}

if ($id > 0) {
    // Edicao: UPDATE com prepared statement
    $stmt = $conexao->prepare(
        'UPDATE treinamento
         SET titulo = ?, descricao = ?, carga_horaria = ?, modalidade = ?,
             obrigatorio = ?, validade_meses = ?, conteudo = ?, imagem = ?
         WHERE id_treinamento = ?'
    );
    $stmt->execute(array($titulo, $descricao, $carga_horaria, $modalidade, $obrigatorio, $validade_meses, $conteudo, $imagem, $id));
} else {
    // Cadastro novo: INSERT com prepared statement
    $stmt = $conexao->prepare(
        'INSERT INTO treinamento (titulo, descricao, carga_horaria, modalidade, obrigatorio, validade_meses, conteudo, imagem)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute(array($titulo, $descricao, $carga_horaria, $modalidade, $obrigatorio, $validade_meses, $conteudo, $imagem));
}

// Volta para a lista mostrando a mensagem de sucesso
header('Location: index.php?msg=ok');
exit;
