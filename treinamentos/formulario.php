<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Se veio ?id= na URL, e edicao; senao, e cadastro novo
$id = (int) ($_GET['id'] ?? 0);

$treinamento = array(
    'titulo' => '',
    'descricao' => '',
    'carga_horaria' => '',
    'modalidade' => 'presencial',
    'obrigatorio' => 'nao',
    'validade_meses' => ''
);

if ($id > 0) {
    // Busca o registro que sera editado
    $stmt = $conexao->prepare('SELECT * FROM treinamento WHERE id_treinamento = ?');
    $stmt->execute(array($id));
    $treinamento = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se o id nao existe, volta para a lista
    if (!$treinamento) {
        header('Location: index.php');
        exit;
    }
}

require '../includes/cabecalho.php';
?>

<h2><?php echo $id > 0 ? 'Editar' : 'Novo'; ?> treinamento</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == 'titulo'): ?>
  <p class="mensagem-erro">O titulo do treinamento e obrigatorio.</p>
<?php endif; ?>

<form method="post" action="salvar.php">
  <!-- Guarda o id para o salvar.php saber se e UPDATE ou INSERT -->
  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <label>Titulo:</label>
  <input type="text" name="titulo" value="<?php echo htmlspecialchars($treinamento['titulo']); ?>" required>

  <label>Descricao:</label>
  <textarea name="descricao" rows="3"><?php echo htmlspecialchars($treinamento['descricao'] ?? ''); ?></textarea>

  <label>Carga horaria (horas):</label>
  <input type="number" name="carga_horaria" min="0" value="<?php echo htmlspecialchars($treinamento['carga_horaria'] ?? ''); ?>">

  <label>Modalidade:</label>
  <select name="modalidade">
    <?php foreach (array('presencial', 'online', 'hibrido') as $m): ?>
      <option value="<?php echo $m; ?>" <?php echo ($treinamento['modalidade'] == $m) ? 'selected' : ''; ?>>
        <?php echo $m; ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Obrigatorio:</label>
  <select name="obrigatorio">
    <?php foreach (array('sim', 'nao') as $o): ?>
      <option value="<?php echo $o; ?>" <?php echo ($treinamento['obrigatorio'] == $o) ? 'selected' : ''; ?>>
        <?php echo $o; ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Validade (meses):</label>
  <input type="number" name="validade_meses" min="0" value="<?php echo htmlspecialchars($treinamento['validade_meses'] ?? ''); ?>">

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
