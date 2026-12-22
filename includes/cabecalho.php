<?php
require_once __DIR__ . '/../config/sessao.php';
$base = BASE_URL;

// Descobre a secao/arquivo atual para destacar o item do menu
$arquivoAtual = basename($_SERVER['PHP_SELF'] ?? '');
$secaoAtual   = basename(dirname($_SERVER['PHP_SELF'] ?? ''));
$classeAtivo  = function ($secao) use ($secaoAtual) {
    return $secao === $secaoAtual ? ' class="ativo"' : '';
};

// Quantas inscricoes pendentes o usuario logado tem (para o badge)
$pendencias = 0;
if (isset($conexao) && isset($_SESSION['id_colaborador'])) {
    try {
        $stmtPend = $conexao->prepare(
            "SELECT COUNT(*) FROM inscricao WHERE id_colaborador = ? AND status = 'inscricao'"
        );
        $stmtPend->execute(array($_SESSION['id_colaborador']));
        $pendencias = (int) $stmtPend->fetchColumn();
    } catch (PDOException $e) {
        $pendencias = 0;
    }
}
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
    <a href="<?php echo $base; ?>/index.php"<?php echo ($secaoAtual === basename($base) && $arquivoAtual === 'index.php') ? ' class="ativo"' : ''; ?>>Inicio</a>

    <a href="<?php echo $base; ?>/meus_treinamentos.php"<?php echo ($arquivoAtual === 'meus_treinamentos.php') ? ' class="ativo"' : ''; ?>>Meus treinamentos<?php if ($pendencias > 0): ?><span class="badge"><?php echo $pendencias; ?></span><?php endif; ?></a>

    <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
      <!-- Submenu de Recursos Humanos (abre ao clicar) -->
      <details class="menu-grupo">
        <summary>Recursos Humanos</summary>
        <ul>
          <?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
            <li><a href="<?php echo $base; ?>/departamentos/index.php"<?php echo $classeAtivo('departamentos'); ?>>Departamentos</a></li>
          <?php endif; ?>
          <li><a href="<?php echo $base; ?>/colaboradores/index.php"<?php echo $classeAtivo('colaboradores'); ?>>Colaboradores</a></li>
          <?php if (temPerfil(array('administrador'))): ?>
            <li><a href="<?php echo $base; ?>/usuarios/index.php"<?php echo $classeAtivo('usuarios'); ?>>Usuarios</a></li>
          <?php endif; ?>
        </ul>
      </details>
    <?php endif; ?>

    <!-- Submenu de Gestao de Treinamentos -->
    <details class="menu-grupo">
      <summary>Gestao T&amp;D</summary>
      <ul>
        <li><a href="<?php echo $base; ?>/treinamentos/index.php"<?php echo $classeAtivo('treinamentos'); ?>>Treinamentos</a></li>
        <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
          <li><a href="<?php echo $base; ?>/turmas/index.php"<?php echo $classeAtivo('turmas'); ?>>Turmas</a></li>
        <?php endif; ?>
        <li><a href="<?php echo $base; ?>/inscricoes/index.php"<?php echo $classeAtivo('inscricoes'); ?>>Inscricoes</a></li>
        <li><a href="<?php echo $base; ?>/relatorios/index.php"<?php echo $classeAtivo('relatorios'); ?>>Relatorios</a></li>
      </ul>
    </details>
  </nav>
</header>

<main>
