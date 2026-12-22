<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id = (int) ($_GET['id'] ?? 0);

try {
    // Busca a capa antes de apagar o registro
    $stmt = $conexao->prepare('SELECT imagem FROM treinamento WHERE id_treinamento = ?');
    $stmt->execute(array($id));
    $imagem = $stmt->fetchColumn();

    $stmt = $conexao->prepare('DELETE FROM treinamento WHERE id_treinamento = ?');
    $stmt->execute(array($id));

    // Apaga o arquivo da capa, se existir
    if ($imagem && file_exists(__DIR__ . '/../' . $imagem)) {
        unlink(__DIR__ . '/../' . $imagem);
    }

    // Deu certo
    header('Location: index.php?msg=ok');
} catch (PDOException $erro) {
    // O MySQL recusou porque o treinamento tem turma
    header('Location: index.php?msg=erro');
}
exit;
