<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));
require '../includes/cabecalho.php';

// Busca todos os treinamentos em ordem de titulo
$treinamentos = $conexao
    ->query('SELECT * FROM treinamento ORDER BY titulo')
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Treinamentos</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'erro'): ?>
  <p class="mensagem-erro">Nao foi possivel excluir: este treinamento tem turmas cadastradas.</p>
<?php endif; ?>

<?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
  <p><a class="botao" href="formulario.php">Novo treinamento</a></p>
<?php endif; ?>

<table>
  <tr>
    <th>ID</th>
    <th>Titulo</th>
    <th>Carga horaria</th>
    <th>Modalidade</th>
    <th>Obrigatorio</th>
    <th>Validade (meses)</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($treinamentos as $t): ?>
    <tr>
      <td><?php echo $t['id_treinamento']; ?></td>
      <td><?php echo htmlspecialchars($t['titulo']); ?></td>
      <td><?php echo htmlspecialchars($t['carga_horaria'] ?? ''); ?> h</td>
      <td><?php echo htmlspecialchars($t['modalidade'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($t['obrigatorio'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($t['validade_meses'] ?? ''); ?></td>
      <td>
        <?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
          <a href="formulario.php?id=<?php echo $t['id_treinamento']; ?>">Editar</a> |
          <a href="excluir.php?id=<?php echo $t['id_treinamento']; ?>">Excluir</a>
        <?php else: ?>
          -
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
