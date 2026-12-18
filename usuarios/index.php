<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador'));
require '../includes/cabecalho.php';

// Usuarios junto com os dados do colaborador
$usuarios = $conexao
    ->query('SELECT u.*, c.nome, c.email
             FROM usuario u
             JOIN colaborador c ON c.id_colaborador = u.id_colaborador
             ORDER BY c.nome')
    ->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Usuarios</h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'ok'): ?>
  <p class="mensagem-ok">Operacao realizada com sucesso!</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'erro'): ?>
  <p class="mensagem-erro">Nao foi possivel salvar: este colaborador ja tem usuario.</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'proprio'): ?>
  <p class="mensagem-erro">Voce nao pode excluir o seu proprio usuario.</p>
<?php endif; ?>

<p><a class="botao" href="formulario.php">Novo usuario</a></p>

<table>
  <tr>
    <th>ID</th>
    <th>Colaborador</th>
    <th>Email</th>
    <th>Perfil</th>
    <th>Ativo</th>
    <th>Acoes</th>
  </tr>

  <?php foreach ($usuarios as $u): ?>
    <tr>
      <td><?php echo $u['id_usuario']; ?></td>
      <td><?php echo htmlspecialchars($u['nome']); ?></td>
      <td><?php echo htmlspecialchars($u['email'] ?? ''); ?></td>
      <td><?php echo htmlspecialchars($u['perfil']); ?></td>
      <td><?php echo $u['ativo'] == 1 ? 'sim' : 'nao'; ?></td>
      <td>
        <a href="formulario.php?id=<?php echo $u['id_usuario']; ?>">Editar</a> |
        <a href="excluir.php?id=<?php echo $u['id_usuario']; ?>">Excluir</a>
      </td>
    </tr>
  <?php endforeach; ?>
</table>

<?php require '../includes/rodape.php'; ?>
