<?php
require 'config/sessao.php';
require 'config/conexao.php';
exigirLogin();

// Treinamentos pendentes do usuario logado (para o aviso da home)
$stmtPend = $conexao->prepare("SELECT COUNT(*) FROM inscricao WHERE id_colaborador = ? AND status = 'inscricao'");
$stmtPend->execute(array($_SESSION['id_colaborador'] ?? 0));
$pendenciasInicio = (int) $stmtPend->fetchColumn();

// Pagina inicial com atalhos para as partes do sistema
require 'includes/cabecalho.php';
?>

<div class="inicio-hero">
  <h2>Bem-vindo(a), <?php echo htmlspecialchars(nomeLogado()); ?></h2>
  <p>Gerencie treinamentos, colaboradores e inscricoes em um so lugar.</p>
</div>

<?php if ($pendenciasInicio > 0): ?>
  <p class="mensagem-erro">
    Voce tem <?php echo $pendenciasInicio; ?> treinamento(s) pendente(s).
    <a href="meus_treinamentos.php">Ver meus treinamentos</a>
  </p>
<?php endif; ?>

<div class="cards">
  <?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
    <a class="card" href="departamentos/index.php">
      <strong>Departamentos</strong>
      <span>Setores da empresa e seus responsaveis</span>
    </a>
  <?php endif; ?>

  <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
    <a class="card" href="colaboradores/index.php">
      <strong>Colaboradores</strong>
      <span>Funcionarios cadastrados</span>
    </a>
  <?php endif; ?>

  <?php if (temPerfil(array('administrador'))): ?>
    <a class="card" href="usuarios/index.php">
      <strong>Usuarios</strong>
      <span>Acessos, perfis e senhas</span>
    </a>
  <?php endif; ?>

  <a class="card" href="treinamentos/index.php">
    <strong>Treinamentos</strong>
    <span>Cursos, carga horaria e validade</span>
  </a>

  <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
    <a class="card" href="turmas/index.php">
      <strong>Turmas</strong>
      <span>Datas de cada edicao dos treinamentos</span>
    </a>
  <?php endif; ?>

  <a class="card" href="inscricoes/index.php">
    <strong>Inscricoes</strong>
    <span>Presenca, nota e status dos participantes</span>
  </a>

  <a class="card" href="relatorios/index.php">
    <strong>Relatorios</strong>
    <span>PDFs de inscritos e treinamentos vencidos</span>
  </a>
</div>

<?php require 'includes/rodape.php'; ?>
