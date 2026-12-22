<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));

$id = (int) ($_GET['id'] ?? 0);

// Dados do treinamento
$stmt = $conexao->prepare('SELECT * FROM treinamento WHERE id_treinamento = ?');
$stmt->execute(array($id));
$treinamento = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$treinamento) {
    header('Location: index.php');
    exit;
}

// Turmas deste treinamento
$stmt = $conexao->prepare(
    'SELECT t.*, (SELECT COUNT(*) FROM inscricao i WHERE i.id_turma = t.id_turma) AS inscritos
     FROM turma t
     WHERE t.id_treinamento = ?
     ORDER BY t.data_inicio DESC'
);
$stmt->execute(array($id));
$turmas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Perguntas do quiz
$stmt = $conexao->prepare('SELECT * FROM questao WHERE id_treinamento = ? ORDER BY id_questao');
$stmt->execute(array($id));
$questoes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Alternativas de cada pergunta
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

<h2><?php echo htmlspecialchars($treinamento['titulo']); ?></h2>

<?php if (isset($_GET['msg']) && $_GET['msg'] == 'aprovado'): ?>
  <p class="mensagem-ok">Parabens! Voce concluiu o treinamento com nota <?php echo (float) ($_GET['nota'] ?? 0); ?>.</p>
<?php elseif (isset($_GET['msg']) && $_GET['msg'] == 'reprovado'): ?>
  <p class="mensagem-erro">Nota <?php echo (float) ($_GET['nota'] ?? 0); ?>: nao atingiu 7. Revise o material e tente de novo.</p>
<?php endif; ?>

<?php if (!empty($treinamento['imagem'])): ?>
  <p><img src="../<?php echo htmlspecialchars($treinamento['imagem']); ?>" alt="Capa"
          style="max-width: 100%; max-height: 300px; border-radius: 12px;"></p>
<?php endif; ?>

<p><?php echo nl2br(htmlspecialchars($treinamento['descricao'] ?? '')); ?></p>

<p>
  <strong>Carga horaria:</strong> <?php echo (int) ($treinamento['carga_horaria'] ?? 0); ?> h ·
  <strong>Modalidade:</strong> <?php echo htmlspecialchars($treinamento['modalidade'] ?? ''); ?> ·
  <strong>Validade:</strong> <?php echo (int) ($treinamento['validade_meses'] ?? 0); ?> meses
</p>

<?php if (!empty($treinamento['conteudo'])): ?>
  <h3>Material do curso</h3>
  <div style="background: var(--roxo-claro); padding: 14px 18px; border-radius: 10px;">
    <?php echo nl2br(htmlspecialchars($treinamento['conteudo'])); ?>
  </div>
<?php endif; ?>

<h3>Turmas</h3>
<?php if ($turmas): ?>
  <table>
    <tr><th>Periodo</th><th>Inscritos</th></tr>
    <?php foreach ($turmas as $t): ?>
      <tr>
        <td><?php echo htmlspecialchars($t['data_inicio'] ?? 'sem data'); ?> a <?php echo htmlspecialchars($t['data_fim'] ?? 'sem data'); ?></td>
        <td><?php echo (int) $t['inscritos']; ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php else: ?>
  <p>Nenhuma turma cadastrada ainda.</p>
<?php endif; ?>

<h3>Quiz de conclusao</h3>
<?php if (!$questoes): ?>
  <p>Este treinamento ainda nao tem quiz. Assim que tiver, voce podera responde-lo aqui.</p>
<?php else: ?>
  <form method="post" action="responder_quiz.php">
    <input type="hidden" name="id_treinamento" value="<?php echo $id; ?>">

    <?php foreach ($questoes as $num => $q): ?>
      <fieldset style="border: 1px solid var(--roxo-borda); border-radius: 8px; margin-bottom: 14px; padding: 12px 16px;">
        <legend><strong><?php echo ($num + 1); ?>. <?php echo htmlspecialchars($q['enunciado']); ?></strong></legend>
        <?php foreach ($alternativasPorQuestao[$q['id_questao']] ?? array() as $a): ?>
          <label style="margin-top: 6px; font-weight: normal; display: block;">
            <input type="radio" name="resposta[<?php echo $q['id_questao']; ?>]" value="<?php echo $a['id_alternativa']; ?>" required>
            <?php echo htmlspecialchars($a['texto']); ?>
          </label>
        <?php endforeach; ?>
      </fieldset>
    <?php endforeach; ?>

    <button type="submit">Enviar respostas</button>
  </form>
<?php endif; ?>

<?php require '../includes/rodape.php'; ?>
