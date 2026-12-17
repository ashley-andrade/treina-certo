<?php
require '../config/conexao.php';
require '../includes/cabecalho.php';

// Busca os colaboradores junto com o nome do departamento
$colaboradores = $conexao
    ->query('SELECT c.*, d.nome AS departamento
             FROM colaborador c
             LEFT JOIN departamento d ON d.id_departamento = c.id_departamento
             ORDER BY c.nome')
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Colaboradores</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'erro'): ?>
  <p class="mensagem-erro">Nao foi possivel excluir: este colaborador esta em uso (tem inscricao).</p>
<?php endif; ?>

<p><a class="botao" href="formulario.php">Novo colaborador</a></p>

<table>
  <tr>
    <th>ID</th>
    <th>Nome</th>
    <th>Email</th>
    <th>Cargo</th>
    <th>Departamento</th>
    <th>Admissao</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($colaboradores as $c): ?>
    <tr>
      <td><?php echo $c['id_colaborador']; ?></td>
      <td><?php echo htmlspecialchars($c['nome']); ?></td>
      <td><?php echo htmlspecialchars($c['email'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($c['cargo'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($c['departamento'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($c['data_admissao'] ?? ''); ?></td>
      <td>
        <a href="formulario.php?id=<?php echo $c['id_colaborador']; ?>">Editar</a> |
        <a href="excluir.php?id=<?php echo $c['id_colaborador']; ?>">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
