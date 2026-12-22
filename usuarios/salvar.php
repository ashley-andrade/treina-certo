<?php
require '../config/conexao.php';
require '../config/sessao.php';
require '../config/logins.php';
exigirPerfil(array('administrador'));

// Pega os dados enviados pelo formulario
$id             = (int) ($_POST['id'] ?? 0);
$id_colaborador = (int) ($_POST['id_colaborador'] ?? 0);
$perfil         = $_POST['perfil'] ?? 'colaborador';
$ativo          = (int) ($_POST['ativo'] ?? 1);
$senha          = $_POST['senha'] ?? '';

// Colaborador e obrigatorio
if ($id_colaborador <= 0) {
    header('Location: formulario.php?erro=colaborador');
    exit;
}

// No cadastro novo a senha e obrigatoria
if ($id == 0 && $senha == '') {
    header('Location: formulario.php?erro=senha');
    exit;
}

try {
    if ($id > 0) {
        if ($senha != '') {
            // Atualiza tudo, inclusive a senha (sempre guardada como hash)
            $stmt = $conexao->prepare(
                'UPDATE usuario
                 SET id_colaborador = ?, perfil = ?, ativo = ?, senha = ?
                 WHERE id_usuario = ?'
            );
            $stmt->execute(array($id_colaborador, $perfil, $ativo, password_hash($senha, PASSWORD_DEFAULT), $id));
        } else {
            // Atualiza sem mexer na senha
            $stmt = $conexao->prepare(
                'UPDATE usuario SET id_colaborador = ?, perfil = ?, ativo = ? WHERE id_usuario = ?'
            );
            $stmt->execute(array($id_colaborador, $perfil, $ativo, $id));
        }
    } else {
        // Cadastro novo
        $stmt = $conexao->prepare(
            'INSERT INTO usuario (id_colaborador, senha, perfil, ativo) VALUES (?, ?, ?, ?)'
        );
        $stmt->execute(array($id_colaborador, password_hash($senha, PASSWORD_DEFAULT), $perfil, $ativo));
    }

    // Registra a senha no logins.txt local (demonstracao)
    if ($senha != '') {
        $stmtEmail = $conexao->prepare('SELECT email FROM colaborador WHERE id_colaborador = ?');
        $stmtEmail->execute(array($id_colaborador));
        $emailLog = $stmtEmail->fetchColumn();

        registrarLogin($emailLog, $senha, $perfil);
    }

    header('Location: index.php?msg=ok');
} catch (PDOException $erro) {
    // O colaborador ja tem usuario (regra UNIQUE)
    header('Location: index.php?msg=erro');
}
exit;
