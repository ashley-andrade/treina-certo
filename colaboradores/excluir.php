<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id = (int) ($_GET['id'] ?? 0);

try {
    $stmt = $conexao->prepare('DELETE FROM colaborador WHERE id_colaborador = ?');
    $stmt->execute(array($id));

    // Deu certo
    header('Location: index.php?msg=ok');
} catch (PDOException $erro) {
    // O MySQL recusou porque o colaborador tem inscricao
    header('Location: index.php?msg=erro');
}
exit;
