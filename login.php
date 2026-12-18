<?php
require 'config/sessao.php';

// Se ja esta logado, nao precisa ver a tela de login
if (isset($_SESSION['id_usuario'])) {
    header('Location: index.php');
    exit;
}

$erro = isset($_GET['erro']);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Entrar - TreinaCert</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/auth.css">
  <link rel="icon" type="image/x-icon" href="public/favicon.ico">
</head>
<body>

<div class="login-caixa">
  <h1>TreinaCert</h1>
  <p>Acesso ao sistema</p>

  <?php if ($erro): ?>
    <p class="mensagem-erro">Email ou senha invalidos. Tente novamente.</p>
  <?php endif; ?>

  <form method="post" action="autenticar.php">
    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <button type="submit">Entrar</button>
  </form>
</div>

</body>
</html>
