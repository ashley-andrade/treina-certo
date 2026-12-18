<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor'));

// Se veio id_colaborador e id_turma na URL, e edicao; senao, e inscricao nova
$id_colaborador = (int) ($_GET['id_colaborador'] ?? 0);
$id_turma       = (int) ($_GET['id_turma'] ?? 0);
$edicao         = ($id_colaborador > 0 && $id_turma > 0);

$inscricao = array(
    'presenca' => '',
    'nota' => '',
    'status' => 'inscricao',
    'data_conclusao' => ''
);

if ($edicao) {
    // Busca a inscricao junto com os nomes para mostrar na tela
    $stmt = $conexao->prepare(
        'SELECT i.*, c.nome AS colaborador, tr.titulo
         FROM inscricao i
         JOIN colaborador c ON c.id_colaborador = i.id_colaborador
         JOIN turma t ON t.id_turma = i.id_turma
         JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
         WHERE i.id_colaborador = ? AND i.id_turma = ?'
    );
    $stmt->execute(array($id_colaborador, $id_turma));
    $inscricao = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se nao existe, volta para a lista
    if (!$inscricao) {
        header('Location: index.php');
        exit;
    }
} else {
    // Para a inscricao nova: listas de colaboradores e turmas
    $colaboradores = $conexao
        ->query('SELECT * FROM colaborador ORDER BY nome')
        ->fetchAll(PDO::FETCH_ASSOC);

    $turmas = $conexao
        ->query('SELECT t.id_turma, t.data_inicio, t.data_fim, tr.titulo
                 FROM turma t
                 JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
                 ORDER BY tr.titulo, t.data_inicio')
        ->fetchAll(PDO::FETCH_ASSOC);
}

require '../includes/cabecalho.php';
?>

<h2><?php echo $edicao ? 'Lancar dados da inscricao' : 'Nova inscricao'; ?></h2>

<?php if (isset($_GET['erro']) && $_GET['erro'] == 'dados'): ?>
  <p class="mensagem-erro">Escolha o colaborador e a turma.</p>
<?php endif; ?>

<form method="post" action="salvar.php">
  <!-- Diz ao salvar.php se e UPDATE (1) ou INSERT (0) -->
  <input type="hidden" name="edicao" value="<?php echo $edicao ? 1 : 0; ?>">
  <input type="hidden" name="id_colaborador" value="<?php echo $id_colaborador; ?>">
  <input type="hidden" name="id_turma" value="<?php echo $id_turma; ?>">

  <?php if (!$edicao): ?>
    <!-- Modo inscricao nova: escolher colaborador e turma -->
    <label>Colaborador:</label>
    <select name="id_colaborador">
      <option value="0">-- Selecione --</option>
      <?php foreach ($colaboradores as $c): ?>
        <option value="<?php echo $c['id_colaborador']; ?>">
          <?php echo htmlspecialchars($c['nome']); ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Turma:</label>
    <select name="id_turma">
      <option value="0">-- Selecione --</option>
      <?php foreach ($turmas as $t): ?>
        <option value="<?php echo $t['id_turma']; ?>">
          <?php echo htmlspecialchars($t['titulo']); ?>
          (<?php echo htmlspecialchars($t['data_inicio'] ?? 'sem data'); ?> a <?php echo htmlspecialchars($t['data_fim'] ?? 'sem data'); ?>)
        </option>
      <?php endforeach; ?>
    </select>
  <?php else: ?>
    <!-- Modo edicao: mostra quem e a inscricao e pede os dados -->
    <p><strong>Colaborador:</strong> <?php echo htmlspecialchars($inscricao['colaborador']); ?></p>
    <p><strong>Treinamento:</strong> <?php echo htmlspecialchars($inscricao['titulo']); ?></p>

    <label>Presenca (%):</label>
    <input type="number" name="presenca" min="0" max="100" step="0.01" value="<?php echo htmlspecialchars($inscricao['presenca'] ?? ''); ?>">

    <label>Nota:</label>
    <input type="number" name="nota" min="0" max="10" step="0.01" value="<?php echo htmlspecialchars($inscricao['nota'] ?? ''); ?>">

    <label>Status:</label>
    <select name="status">
      <?php foreach (array('inscricao', 'concluido', 'reprovado', 'cancelado') as $s): ?>
        <option value="<?php echo $s; ?>" <?php echo ($inscricao['status'] == $s) ? 'selected' : ''; ?>>
          <?php echo $s; ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label>Data de conclusao:</label>
    <input type="date" name="data_conclusao" value="<?php echo htmlspecialchars($inscricao['data_conclusao'] ?? ''); ?>">

    <p><small>Se o status for "concluido", a data de validade e calculada sozinha usando a validade do treinamento.</small></p>
  <?php endif; ?>

  <button type="submit">Salvar</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
