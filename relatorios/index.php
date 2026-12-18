<?php
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));
require '../includes/cabecalho.php';
?>

<h2>Relatorios</h2>
<p>Os relatorios saem em PDF, prontos para imprimir.</p>

<ul>
  <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
    <li><a href="inscritos_por_turma.php">Inscritos por turma (PDF)</a></li>
  <?php endif; ?>
  <li><a href="vencidos.php">Treinamentos vencidos por colaborador (PDF)</a></li>
</ul>

<?php require '../includes/rodape.php'; ?>
