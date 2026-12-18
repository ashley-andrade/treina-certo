<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Se veio ?id= na URL, e edicao; senao, e cadastro novo
$id = (int) ($_GET['id'] ?? 0);

$turma = array(
    'id_treinamento' => 0,
    'data_inicio' => '',
    'data_fim' => ''
);

if ($id > 0) {
    // Busca o registro que sera editado
    $stmt = $conexao->prepare('SELECT * FROM turma WHERE id_turma = ?');
    $stmt->execute(array($id));
    $turma = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se o id nao existe, volta para a lista
    if (!$turma) {
        header('Location: index.php');
        exit;
    }
}

// Treinamentos para preencher o campo select
$treinamentos = $conexao
    ->query('SELECT * FROM treinamento ORDER BY titulo')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2><?php echo $id > 0 ? 'Editar' : 'Nova'; ?> turma</h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == 'treinamento'): ?>
  <p class="mensagem-erro">Escolha um treinamento para a turma.</p>
<?php endif; ?>

<form method="post" action="salvar.php">
  <!-- Guarda o id para o salvar.php saber se e UPDATE ou INSERT -->
  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <label>Treinamento:</label>
  <select name="id_treinamento">
    <option value="0">-- Selecione --</option>
    <?php foreach ($treinamentos as $t): ?>
      <option value="<?php echo $t['id_treinamento']; ?>"
        <?php echo ($t['id_treinamento'] == ($turma['id_treinamento'] ?? 0)) ? 'selected' : ''; ?>>
        <?php echo htmlspecialchars($t['titulo']); ?>
      </option>
    <?php endforeach; ?>
  </select>

  <label>Data de inicio:</label>
  <input type="date" name="data_inicio" value="<?php echo htmlspecialchars($turma['data_inicio'] ?? ''); ?>">

  <label>Data de fim:</label>
  <input type="date" name="data_fim" value="<?php echo htmlspecialchars($turma['data_fim'] ?? ''); ?>">

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
