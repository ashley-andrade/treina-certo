<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst'));

// Turmas disponiveis (com o titulo do treinamento)
$turmas = $conexao
    ->query('SELECT t.id_turma, t.data_inicio, t.data_fim, tr.titulo
             FROM turma t
             JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
             ORDER BY tr.titulo, t.data_inicio DESC')
    ->fetchAll(PDO::FETCH_ASSOC);

// Colaboradores agrupados por departamento
$colaboradores = $conexao
    ->query('SELECT c.id_colaborador, c.nome, d.nome AS departamento
             FROM colaborador c
             LEFT JOIN departamento d ON d.id_departamento = c.id_departamento
             ORDER BY d.nome, c.nome')
    ->fetchAll(PDO::FETCH_ASSOC);

$departamentos = $conexao
    ->query('SELECT * FROM departamento ORDER BY nome')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2>Atribuir treinamento</h2>

<?php if (isset($_GET['msg'])): ?>
  <p class="mensagem-ok"><?php echo (int) $_GET['msg']; ?> colaborador(es) receberam a atribuicao.</p>
<?php elseif (isset($_GET['erro'])): ?>
  <p class="mensagem-erro">Escolha a turma e ao menos um colaborador ou departamento.</p>
<?php endif; ?>

<form method="post" action="atribuir_salvar.php">
  <label>Turma:</label>
  <select name="id_turma" required>
    <option value="0">-- Selecione --</option>
    <?php foreach ($turmas as $t): ?>
      <option value="<?php echo $t['id_turma']; ?>">
        <?php echo htmlspecialchars($t['titulo']); ?>
        (<?php echo htmlspecialchars($t['data_inicio'] ?? 'sem data'); ?> a <?php echo htmlspecialchars($t['data_fim'] ?? 'sem data'); ?>)
      </option>
    <?php endforeach; ?>
  </select>

  <label>Prazo para concluir (opcional):</label>
  <input type="date" name="prazo">

  <label>Departamento inteiro (opcional):</label>
  <select name="departamentos[]" multiple size="5">
    <?php foreach ($departamentos as $d): ?>
      <option value="<?php echo $d['id_departamento']; ?>"><?php echo htmlspecialchars($d['nome']); ?></option>
    <?php endforeach; ?>
  </select>
  <p><small>Segure Ctrl para escolher mais de um departamento.</small></p>

  <label>Colaboradores:</label>
  <div style="max-height: 320px; overflow: auto; border: 1px solid var(--roxo-borda); border-radius: 8px; padding: 10px 14px;">
    <?php foreach ($colaboradores as $c): ?>
      <label style="font-weight: normal; margin-top: 4px;">
        <input type="checkbox" name="colaboradores[]" value="<?php echo $c['id_colaborador']; ?>">
        <?php echo htmlspecialchars($c['nome']); ?>
        <?php if (!empty($c['departamento'])): ?>
          <small>(<?php echo htmlspecialchars($c['departamento']); ?>)</small>
        <?php endif; ?>
      </label>
    <?php endforeach; ?>
  </div>

  <button type="submit">Atribuir</button>
  <a class="botao" href="index.php">Cancelar</a>
</form>

<?php require '../includes/rodape.php'; ?>
