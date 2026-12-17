<?php
// Pagina inicial com atalhos para as partes do sistema
require 'includes/cabecalho.php';
?>

<div class="inicio-hero">
  <h2>Bem-vindo(a)</h2>
  <p>Gerencie treinamentos, colaboradores e inscricoes em um so lugar.</p>
</div>

<div class="cards">
  <a class="card" href="departamentos/index.php">
    <strong>Departamentos</strong>
    <span>Setores da empresa e seus responsaveis</span>
  </a>

  <a class="card" href="colaboradores/index.php">
    <strong>Colaboradores</strong>
    <span>Funcionarios cadastrados</span>
  </a>

  <a class="card" href="treinamentos/index.php">
    <strong>Treinamentos</strong>
    <span>Cursos, carga horaria e validade</span>
  </a>

  <a class="card" href="turmas/index.php">
    <strong>Turmas</strong>
    <span>Datas de cada edicao dos treinamentos</span>
  </a>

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
