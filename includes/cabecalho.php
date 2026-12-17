<?php
// Pasta do projeto dentro do htdocs do XAMPP.
// Usamos isso para os links funcionarem de qualquer subpasta.
$base = '/projeto-ph';
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Gestao de Treinamentos</title>
  <link rel="stylesheet" href="<?php echo $base; ?>/css/style.css">
  <link rel="icon" type="image/x-icon" href="<?php echo $base; ?>/public/favicon.ico">
</head>
<body>

<header>
  <h1><img src="<?php echo $base; ?>/public/favicon.ico" alt="Logo" class="logo"> Gestao de Treinamentos Corporativos</h1>
  <nav>
    <a href="<?php echo $base; ?>/index.php">Inicio</a>

    <!-- Submenu de Recursos Humanos (abre ao clicar) -->
    <details class="menu-grupo">
      <summary>Recursos Humanos</summary>
      <ul>
        <li><a href="<?php echo $base; ?>/departamentos/index.php">Departamentos</a></li>
        <li><a href="<?php echo $base; ?>/colaboradores/index.php">Colaboradores</a></li>
      </ul>
    </details>

    <!-- Submenu de Gestao de Treinamentos -->
    <details class="menu-grupo">
      <summary>Gestao T&amp;D</summary>
      <ul>
        <li><a href="<?php echo $base; ?>/treinamentos/index.php">Treinamentos</a></li>
        <li><a href="<?php echo $base; ?>/turmas/index.php">Turmas</a></li>
        <li><a href="<?php echo $base; ?>/inscricoes/index.php">Inscricoes</a></li>
        <li><a href="<?php echo $base; ?>/relatorios/index.php">Relatorios</a></li>
      </ul>
    </details>
  </nav>
</header>

<main>
