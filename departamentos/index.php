<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));
require '../includes/cabecalho.php';

// Busca todos os departamentos em ordem de nome
$departamentos = $conexao
    ->query('SELECT * FROM departamento ORDER BY nome')
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Departamentos</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'erro'): ?>
  <p class="mensagem-erro">Nao foi possivel excluir: este departamento esta em uso.</p>
<?php endif; ?>

<p><a class="botao" href="formulario.php">Novo departamento</a></p>

<table>
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Responsavel</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($departamentos as $d): ?>
    <tr>
      <td><?php echo $d['id_departamento']; ?></td>
      <td><?php echo htmlspecialchars($d['nome']); ?></td>
      <td><?php echo htmlspecialchars($d['responsavel']); ?></td>
      <td>
        <a href="formulario.php?id=<?php echo $d['id_departamento']; ?>">Editar</a> |
        <a href="excluir.php?id=<?php echo $d['id_departamento']; ?>">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
