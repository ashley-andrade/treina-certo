<?php
require_once __DIR__ . '/../config/sessao.php';
$base = BASE_URL;
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gestao de Treinamentos</title>
  <link rel="stylesheet" href="<?php echo $base; ?>/css/style.css">
  <link rel="stylesheet" href="<?php echo $base; ?>/css/auth.css">
  <link rel="icon" type="image/x-icon" href="<?php echo $base; ?>/public/favicon.ico">
</head>
<body>

<header>
  <div class="topo">
    <h1><img src="<?php echo $base; ?>/public/favicon.ico" alt="Logo" class="logo"> Gestao de Treinamentos Corporativos</h1>

    <div class="usuario-info">
      <span>Ola, <?php echo htmlspecialchars(nomeLogado()); ?> (<?php echo perfilLogado(); ?>)</span>
      <a href="<?php echo $base; ?>/logout.php">Sair</a>
    </div>
  </div>

  <nav>
    <a href="<?php echo $base; ?>/index.php">Inicio</a>

    <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
      <!-- Submenu de Recursos Humanos (abre ao clicar) -->
      <details class="menu-grupo">
        <summary>Recursos Humanos</summary>
        <ul>
          <?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
            <li><a href="<?php echo $base; ?>/departamentos/index.php">Departamentos</a></li>
          <?php endif; ?>
          <li><a href="<?php echo $base; ?>/colaboradores/index.php">Colaboradores</a></li>
          <?php if (temPerfil(array('administrador'))): ?>
            <li><a href="<?php echo $base; ?>/usuarios/index.php">Usuarios</a></li>
          <?php endif; ?>
        </ul>
      </details>
    <?php endif; ?>

    <!-- Submenu de Gestao de Treinamentos -->
    <details class="menu-grupo">
      <summary>Gestao T&amp;D</summary>
      <ul>
        <li><a href="<?php echo $base; ?>/treinamentos/index.php">Treinamentos</a></li>
        <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
          <li><a href="<?php echo $base; ?>/turmas/index.php">Turmas</a></li>
        <?php endif; ?>
        <li><a href="<?php echo $base; ?>/inscricoes/index.php">Inscricoes</a></li>
        <li><a href="<?php echo $base; ?>/relatorios/index.php">Relatorios</a></li>
      </ul>
    </details>
  </nav>
</header>

<main>
