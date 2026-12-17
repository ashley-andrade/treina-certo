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
</head>
<body>

<header>
  <h1>Gestao de Treinamentos Corporativos</h1>
  <nav>
    <a href="<?php echo $base; ?>/index.php">Inicio</a>
    <a href="<?php echo $base; ?>/departamentos/index.php">Departamentos</a>
    <a href="<?php echo $base; ?>/colaboradores/index.php">Colaboradores</a>
    <a href="<?php echo $base; ?>/treinamentos/index.php">Treinamentos</a>
    <a href="<?php echo $base; ?>/turmas/index.php">Turmas</a>
    <a href="<?php echo $base; ?>/inscricoes/index.php">Inscricoes</a>
    <a href="<?php echo $base; ?>/relatorios/index.php">Relatorios</a>
  </nav>
</header>

<main>
