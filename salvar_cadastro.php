<?php
require 'config/sessao.php';
require 'config/conexao.php';
require 'config/logins.php';
exigirPerfil(array('administrador'));

$nome      = trim($_POST['nome'] ?? '');
$email     = trim($_POST['email'] ?? '');
$senha     = $_POST['senha'] ?? '';
$confirmar = $_POST['confirmar'] ?? '';

// Para voltar ao formulario mantendo o que a pessoa digitou
$voltar = 'cadastrar.php?nome=' . urlencode($nome) . '&email=' . urlencode($email);

// Campos obrigatorios
if ($nome == '' || $email == '' || $senha == '') {
    header('Location: ' . $voltar . '&erro=campos');
    exit;
}

// Email valido
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ' . $voltar . '&erro=email');
    exit;
}

// Senha com tamanho minimo
if (strlen($senha) < 6) {
    header('Location: ' . $voltar . '&erro=senha_curta');
    exit;
}

// As duas senhas precisam ser iguais
if ($senha !== $confirmar) {
    header('Location: ' . $voltar . '&erro=senha');
    exit;
}

// Email ja usado por outro colaborador?
$stmt = $conexao->prepare('SELECT id_colaborador FROM colaborador WHERE email = ?');
$stmt->execute(array($email));
if ($stmt->fetch()) {
    header('Location: ' . $voltar . '&erro=existe');
    exit;
}

try {
    // Cria o colaborador e o usuario juntos: ou salva tudo, ou nada
    $conexao->beginTransaction();

    $stmt = $conexao->prepare(
        'INSERT INTO colaborador (id_departamento, nome, email, cargo, data_admissao)
         VALUES (NULL, ?, ?, NULL, CURDATE())'
    );
    $stmt->execute(array($nome, $email));
    $idColaborador = $conexao->lastInsertId();

    // Conta entra ativa, com o perfil de menor privilegio
    $stmt = $conexao->prepare(
        'INSERT INTO usuario (id_colaborador, senha, perfil, ativo) VALUES (?, ?, ?, 1)'
    );
    $stmt->execute(array($idColaborador, password_hash($senha, PASSWORD_DEFAULT), 'colaborador'));

    $conexao->commit();

    // Registra a senha no logins.txt local (demonstracao)
    registrarLogin($email, $senha, 'colaborador');
} catch (PDOException $e) {
    $conexao->rollBack();
    header('Location: ' . $voltar . '&erro=banco');
    exit;
}

header('Location: usuarios/index.php?msg=ok');
exit;
