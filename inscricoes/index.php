<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));
require '../includes/cabecalho.php';

// O colaborador so ve as suas proprias inscricoes
$sql = 'SELECT i.*, c.nome AS colaborador, tr.titulo
        FROM inscricao i
        JOIN colaborador c ON c.id_colaborador = i.id_colaborador
        JOIN turma t ON t.id_turma = i.id_turma
        JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento';

if (perfilLogado() == 'colaborador') {
    $sql .= ' WHERE i.id_colaborador = ?';
}

$sql .= ' ORDER BY c.nome';

$stmt = $conexao->prepare($sql);

if (perfilLogado() == 'colaborador') {
    $stmt->execute(array($_SESSION['id_colaborador']));
} else {
    $stmt->execute();
}

$inscricoes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Inscricoes</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'duplicado'): ?>
  <p class="mensagem-erro">Este colaborador ja esta inscrito nesta turma.</p>
<?php endif; ?>

<?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
  <p><a class="botao" href="formulario.php">Nova inscricao</a></p>
<?php endif; ?>

<table>
  <tr>
    <th>Colaborador</th>
    <th>Treinamento</th>
    <th>Status</th>
    <th>Presenca</th>
    <th>Nota</th>
    <th>Conclusao</th>
    <th>Validade</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($inscricoes as $i): ?>
    <tr>
      <td><?php echo htmlspecialchars($i['colaborador']); ?></td>
      <td><?php echo htmlspecialchars($i['titulo']); ?></td>
      <td><?php echo htmlspecialchars($i['status']); ?></td>
      <td><?php echo htmlspecialchars($i['presenca'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($i['nota'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($i['data_conclusao'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($i['data_validade'] ?? ''); ?></td>
      <td>
        <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
          <a href="formulario.php?id_colaborador=<?php echo $i['id_colaborador']; ?>&id_turma=<?php echo $i['id_turma']; ?>">Lancar dados</a>
        <?php else: ?>
          -
        <?php endif; ?>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
