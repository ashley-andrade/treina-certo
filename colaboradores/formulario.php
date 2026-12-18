<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Se veio ?id= na URL, e edicao; senao, e cadastro novo
$id = (int) ($_GET['id'] ?? 0);

$colaborador = array(
    'nome' => '',
    'email' => '',
    'cargo' => '',
    'data_admissao' => '',
    'id_departamento' => 0
);

if ($id > 0) {
    // Busca o registro que sera editado
    $stmt = $conexao->prepare('SELECT * FROM colaborador WHERE id_colaborador = ?');
    $stmt->execute(array($id));
    $colaborador = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se o id nao existe, volta para a lista
    if (!$colaborador) {
        header('Location: index.php');
        exit;
    }
}

// Departamentos para preencher o campo select
$departamentos = $conexao
    ->query('SELECT * FROM departamento ORDER BY nome')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2><?php echo $id > 0 ? 'Editar' : 'Novo'; ?> colaborador</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == 'nome'): ?>
  <p class="mensagem-erro">O nome do colaborador e obrigatorio.</p>
<?php endif; ?>

<form method="post" action="salvar.php">
  <!-- Guarda o id para o salvar.php saber se e UPDATE ou INSERT -->
  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <label>Nome:</label>
  <input type="text" name="nome" value="<?php echo htmlspecialchars($colaborador['nome']); ?>" required>

  <label>Email:</label>
  <input type="email" name="email" value="<?php echo htmlspecialchars($colaborador['email'] ?? ''); ?>">

  <label>Cargo:</label>
  <input type="text" name="cargo" value="<?php echo htmlspecialchars($colaborador['cargo'] ?? ''); ?>">

  <label>Data de admissao:</label>
  <input type="date" name="data_admissao" value="<?php echo htmlspecialchars($colaborador['data_admissao'] ?? ''); ?>">

  <label>Departamento:</label>
  <select name="id_departamento">
    <option value="0">-- Sem departamento --</option>
    <?php foreach ($departamentos as $d): ?>
      <option value="<?php echo $d['id_departamento']; ?>"
        <?php echo ($d['id_departamento'] == ($colaborador['id_departamento'] ?? 0)) ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($d['nome']); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
