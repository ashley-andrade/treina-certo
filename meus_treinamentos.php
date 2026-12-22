<?php
require 'config/conexao.php';
require 'config/sessao.php';
exigirLogin();

$id_colaborador = (int) ($_SESSION['id_colaborador'] ?? 0);

// Inscricoes do usuario logado, pendentes primeiro
$stmt = $conexao->prepare(
    "SELECT i.*, tr.id_treinamento, tr.titulo, tr.imagem, t.data_inicio, t.data_fim
     FROM inscricao i
     JOIN turma t ON t.id_turma = i.id_turma
     JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
     WHERE i.id_colaborador = ?
     ORDER BY (i.status = 'inscricao') DESC, i.prazo IS NULL, i.prazo, tr.titulo"
);
$stmt->execute(array($id_colaborador));
$itens = $stmt->fetchAll(PDO::FETCH_ASSOC);

$hoje = date('Y-m-d');

require 'includes/cabecalho.php';
?>

<h2>Meus treinamentos</h2>

<?php if (!$itens): ?>
  <p>Voce ainda nao tem treinamentos atribuidos.</p>
<?php else: ?>
  <table>
    <tr>
      <th>Curso</th>
      <th>Prazo</th>
      <th>Situacao</th>
      <th>Nota</th>
      <th>Validade</th>
      <th>Acao</th>
    </tr>

    <?php foreach ($itens as $it): ?>
      <?php
        $pendente = $it['status'] == 'inscricao';
        $vencido  = $pendente && !empty($it['prazo']) && $it['prazo'] < $hoje;
      ?>
      <tr>
        <td><?php echo htmlspecialchars($it['titulo']); ?></td>
        <td><?php echo htmlspecialchars($it['prazo'] ?? '-'); ?></td>
        <td>
          <?php if ($pendente): ?>
            <span class="badge" style="<?php echo $vencido ? 'background:#f8d7d7;color:#6b2020;' : ''; ?>">
              <?php echo $vencido ? 'Vencido' : 'Pendente'; ?>
            </span>
          <?php else: ?>
            <?php echo htmlspecialchars($it['status']); ?>
          <?php endif; ?>
        </td>
        <td><?php echo htmlspecialchars($it['nota'] ?? '-'); ?></td>
        <td><?php echo htmlspecialchars($it['data_validade'] ?? '-'); ?></td>
        <td>
          <a href="treinamentos/ver.php?id=<?php echo $it['id_treinamento']; ?>">
            <?php echo $pendente ? 'Fazer' : 'Abrir'; ?>
          </a>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
<?php endif; ?>

<?php require 'includes/rodape.php'; ?>
