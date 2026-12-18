<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor'));
require '../includes/cabecalho.php';

// Busca as turmas junto com o titulo do treinamento
$turmas = $conexao
    ->query('SELECT t.*, tr.titulo
             FROM turma t
             JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
             ORDER BY t.data_inicio DESC')
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Turmas</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'erro'): ?>
  <p class="mensagem-erro">Nao foi possivel excluir: esta turma tem inscricoes.</p>
<?php endif; ?>

<?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
  <p><a class="botao" href="formulario.php">Nova turma</a></p>
<?php endif; ?>

<table>
  <tr>
    <th>ID</th>
    <th>Treinamento</th>
    <th>Inicio</th>
    <th>Fim</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($turmas as $t): ?>
    <tr>
      <td><?php echo $t['id_turma']; ?></td>
      <td><?php echo htmlspecialchars($t['titulo']); ?></td>
      <td><?php echo htmlspecialchars($t['data_inicio'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($t['data_fim'] ?? ''); ?></td>
      <td>
        <?php if (temPerfil(array('administrador', 'tecnico_sst'))): ?>
          <a href="formulario.php?id=<?php echo $t['id_turma']; ?>">Editar</a> |
          <a href="excluir.php?id=<?php echo $t['id_turma']; ?>">Excluir</a>
        <?php else: ?>
          -
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
