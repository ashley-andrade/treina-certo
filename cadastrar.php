<?php
require 'config/sessao.php';

// Apenas o RH (administrador) pode cadastrar novos colaboradores
exigirPerfil(array('administrador'));

$erro = $_GET['erro'] ?? '';
$nome = $_GET['nome'] ?? '';
$email = $_GET['email'] ?? '';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Cadastrar colaborador - TreinaCert</title>
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/auth.css">
  <link rel="icon" type="image/x-icon" href="public/favicon.ico">
</head>
<body>

<div class="login-caixa">
  <h1>TreinaCert</h1>
  <p>Cadastrar colaborador</p>

  <?php if ($erro == 'campos'): ?>
    <p class="mensagem-erro">Preencha nome, email e senha.</p>
  <?php elseif ($erro == 'email'): ?>
    <p class="mensagem-erro">Informe um email valido.</p>
  <?php elseif ($erro == 'senha_curta'): ?>
    <p class="mensagem-erro">A senha precisa ter pelo menos 6 caracteres.</p>
  <?php elseif ($erro == 'senha'): ?>
    <p class="mensagem-erro">As senhas nao coincidem.</p>
  <?php elseif ($erro == 'existe'): ?>
    <p class="mensagem-erro">Este email ja possui cadastro.</p>
  <?php elseif ($erro == 'banco'): ?>
    <p class="mensagem-erro">Nao foi possivel criar a conta. Tente novamente.</p>
  <?php endif; ?>

  <form method="post" action="salvar_cadastro.php">
    <label>Nome:</label>
    <input type="text" name="nome" value="<?php echo htmlspecialchars($nome); ?>" required>

    <label>Email:</label>
    <input type="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>

    <label>Senha:</label>
    <input type="password" name="senha" required>

    <label>Confirmar senha:</label>
    <input type="password" name="confirmar" required>

    <button type="submit">Cadastrar</button>
  </form>

  <p class="link-conta"><a href="index.php">Voltar ao sistema</a></p>
</div>

</body>
</html>
