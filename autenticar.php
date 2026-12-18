<?php
require 'config/sessao.php';
require 'config/conexao.php';

$email = trim($_POST['email'] ?? '');
$senha = $_POST['senha'] ?? '';

// Busca o usuario pelo email do colaborador
$stmt = $conexao->prepare(
    'SELECT u.*, c.nome
     FROM usuario u
     JOIN colaborador c ON c.id_colaborador = u.id_colaborador
     WHERE c.email = ?'
);
$stmt->execute(array($email));
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// Confere a senha (guardada como hash) e se o usuario esta ativo
if ($usuario && $usuario['ativo'] == 1 && password_verify($senha, $usuario['senha'])) {
    // Gera um id novo de sessao (seguranca) e guarda os dados do usuario
    session_regenerate_id(true);

    $_SESSION['id_usuario']     = $usuario['id_usuario'];
    $_SESSION['id_colaborador'] = $usuario['id_colaborador'];
    $_SESSION['nome']           = $usuario['nome'];
    $_SESSION['perfil']         = $usuario['perfil'];

    header('Location: index.php');
} else {
    header('Location: login.php?erro=1');
}
exit;
