<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador'));

$id = (int) ($_GET['id'] ?? 0);

// Nao deixa excluir o proprio usuario logado
if ($id == $_SESSION['id_usuario']) {
    header('Location: index.php?msg=proprio');
    exit;
}

$stmt = $conexao->prepare('DELETE FROM usuario WHERE id_usuario = ?');
$stmt->execute(array($id));

header('Location: index.php?msg=ok');
exit;
