<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Se veio ?id= na URL, e edicao; senao, e cadastro novo
$id = (int) ($_GET['id'] ?? 0);

$departamento = array('nome' => '', 'responsavel' => '');

if ($id > 0) {
    // Busca o registro que sera editado
    $stmt = $conexao->prepare('SELECT * FROM departamento WHERE id_departamento = ?');
    $stmt->execute(array($id));
    $departamento = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se o id nao existe, volta para a lista
    if (!$departamento) {
        header('Location: index.php');
        exit;
    }
}

require '../includes/cabecalho.php';
?>

<h2><?php echo $id > 0 ? 'Editar' : 'Novo'; ?> departamento</h2>

<form method="post" action="salvar.php">
  <!-- Guarda o id para o salvar.php saber se e UPDATE ou INSERT -->
  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <label>Nome:</label>
  <input type="text" name="nome" value="<?php echo htmlspecialchars($departamento['nome']); ?>" required>

  <label>Responsavel:</label>
  <input type="text" name="responsavel" value="<?php echo htmlspecialchars($departamento['responsavel']); ?>">

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
