<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = $conexao->prepare('DELETE FROM turma WHERE id_turma = ?');
    $stmt->execute(array($id));

    // Deu certo
    header('Location: index.php?msg=ok');
} catch (PDOException $erro) {
    // O MySQL recusou porque a turma tem inscricao
    header('Location: index.php?msg=erro');
}
exit;
