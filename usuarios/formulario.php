<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador'));

// Se veio ?id= na URL, e edicao; senao, e cadastro novo
$id = (int) ($_GET['id'] ?? 0);

$usuario = array(
    'id_colaborador' => 0,
    'perfil' => 'colaborador',
    'ativo' => 1
);

if ($id > 0) {
    $stmt = $conexao->prepare('SELECT * FROM usuario WHERE id_usuario = ?');
    $stmt->execute(array($id));
    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$usuario) {
        header('Location: index.php');
        exit;
    }
}

// Colaboradores para preencher o campo select
$colaboradores = $conexao
    ->query('SELECT * FROM colaborador ORDER BY nome')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2><?php echo $id > 0 ? 'Editar' : 'Novo'; ?> usuario</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == 'colaborador'): ?>
  <p class="mensagem-erro">Escolha um colaborador.</p>
<?php elseif (isset($_GET['erro']) && $_GET['erro'] == 'senha'): ?>
  <p class="mensagem-erro">A senha e obrigatoria no cadastro.</p>
<?php endif; ?>

<form method="post" action="salvar.php">
  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <label>Colaborador:</label>
  <select name="id_colaborador">
    <option value="0">-- Selecione --</option>
    <?php foreach ($colaboradores as $c): ?>
      <option value="<?php echo $c['id_colaborador']; ?>"
        <?php echo ($c['id_colaborador'] == ($usuario['id_colaborador'] ?? 0)) ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($c['nome']); ?> (<?php echo htmlspecialchars($c['email'] ?? 'sem email'); ?>)
      </option>
    <?php endforeach; ?>
  </select>

  <label>Perfil:</label>
  <select name="perfil">
    <?php foreach (array('administrador', 'tecnico_sst', 'instrutor', 'colaborador') as $p): ?>
      <option value="<?php echo $p; ?>" <?php echo ($usuario['perfil'] == $p) ? 'selected' : ''; ?>>
        <?php echo $p; ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Ativo:</label>
  <select name="ativo">
    <option value="1" <?php echo ($usuario['ativo'] == 1) ? 'selected' : ''; ?>>sim</option>
    <option value="0" <?php echo ($usuario['ativo'] == 0) ? 'selected' : ''; ?>>nao</option>
  </select>

  <label>Senha: <?php echo $id > 0 ? '(deixe em branco para manter)' : ''; ?></label>
  <input type="password" name="senha" <?php echo $id == 0 ? 'required' : ''; ?>>

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
