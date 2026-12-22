<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

$id = (int) ($_GET['id_treinamento'] ?? 0);

$stmt = $conexao->prepare('SELECT * FROM treinamento WHERE id_treinamento = ?');
$stmt->execute(array($id));
$treinamento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$treinamento) {
    header('Location: index.php');
    exit;
}

// Perguntas
$stmt = $conexao->prepare('SELECT * FROM questao WHERE id_treinamento = ? ORDER BY id_questao');
$stmt->execute(array($id));
$questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Alternativas
$alternativasPorQuestao = array();
if ($questoes) {
    $stmt = $conexao->prepare(
        'SELECT a.*
         FROM alternativa a
         JOIN questao q ON q.id_questao = a.id_questao
         WHERE q.id_treinamento = ?
         ORDER BY a.id_alternativa'
    );
    $stmt->execute(array($id));
    foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $a) {
        $alternativasPorQuestao[$a['id_questao']][] = $a;
    }
}

require '../includes/cabecalho.php';
?>

<h2>Quiz: <?php echo htmlspecialchars($treinamento['titulo']); ?></h2>

<?php if (isset($_GET['erro'])): ?>
  <p class="mensagem-erro">Preencha o enunciado e pelo menos duas alternativas.</p>
<?php endif; ?>

<p><a class="botao" href="index.php">Voltar aos treinamentos</a></p>

<?php if (!$questoes): ?>
  <p>Nenhuma pergunta cadastrada ainda.</p>
<?php endif; ?>

<?php foreach ($questoes as $num => $q): ?>
  <div style="border: 1px solid var(--roxo-borda); border-radius: 8px; padding: 12px 16px; margin-bottom: 12px;">
    <p style="margin-top: 0;">
      <strong><?php echo ($num + 1); ?>. <?php echo htmlspecialchars($q['enunciado']); ?></strong>
      <a href="excluir_questao.php?id_questao=<?php echo $q['id_questao']; ?>&id_treinamento=<?php echo $id; ?>"
         style="float: right; color: #b3261e;">Excluir</a>
    </p>
    <ul style="margin: 6px 0 0 0;">
      <?php foreach ($alternativasPorQuestao[$q['id_questao']] ?? array() as $a): ?>
        <li>
          <?php if ($a['correta']): ?><strong>&#10004; <?php echo htmlspecialchars($a['texto']); ?></strong>
          <?php else: ?><?php echo htmlspecialchars($a['texto']); ?><?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endforeach; ?>

<h3>Nova pergunta</h3>
<form method="post" action="salvar_questao.php">
  <input type="hidden" name="id_treinamento" value="<?php echo $id; ?>">

  <label>Enunciado:</label>
  <textarea name="enunciado" rows="2" required></textarea>

  <?php foreach (array('A', 'B', 'C', 'D') as $i => $letra): ?>
    <label>Alternativa <?php echo $letra; ?>:</label>
    <input type="text" name="alternativas[]" <?php echo $i < 2 ? 'required' : ''; ?>>
  <?php endforeach; ?>

  <label>Qual e a alternativa correta?</label>
  <select name="correta">
    <?php foreach (array('A', 'B', 'C', 'D') as $i => $letra): ?>
      <option value="<?php echo $i; ?>"><?php echo $letra; ?></option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Adicionar pergunta</button>
</form>

<?php require '../includes/rodape.php'; ?>
