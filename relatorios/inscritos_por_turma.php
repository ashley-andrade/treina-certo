<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor'));

$id_turma = (int) ($_GET['id_turma'] ?? 0);

// Se escolheu uma turma, gera o PDF
if ($id_turma > 0) {
    require '../fpdf/fpdf.php';
    require 'funcoes_pdf.php';

    // Dados da turma escolhida
    $stmt = $conexao->prepare(
        'SELECT t.*, tr.titulo
         FROM turma t
         JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
         WHERE t.id_turma = ?'
    );
    $stmt->execute(array($id_turma));
    $turma = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$turma) {
        die('Turma nao encontrada.');
    }

    // Colaboradores inscritos nessa turma
    $stmt = $conexao->prepare(
        'SELECT c.nome, c.email, i.status, i.presenca, i.nota
         FROM inscricao i
         JOIN colaborador c ON c.id_colaborador = i.id_colaborador
         WHERE i.id_turma = ?
         ORDER BY c.nome'
    );
    $stmt->execute(array($id_turma));
    $inscritos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Datas no formato brasileiro
    $inicio = $turma['data_inicio'] ? date('d/m/Y', strtotime($turma['data_inicio'])) : 'sem data';
    $fim    = $turma['data_fim'] ? date('d/m/Y', strtotime($turma['data_fim'])) : 'sem data';

    $pdf = new RelatorioPDF();
    $pdf->titulo = 'Inscritos por turma';
    $pdf->subtitulo = $turma['titulo'] . ' (' . $inicio . ' a ' . $fim . ')';
    $pdf->AddPage();

    $pdf->linhaTabela(
        array('Nome', 'Email', 'Status', 'Presenca', 'Nota'),
        array(65, 60, 25, 20, 20)
    );

    if (count($inscritos) == 0) {
        $pdf->Cell(0, 8, txt('Nenhum colaborador inscrito nesta turma.'), 0, 1);
    }

    foreach ($inscritos as $i) {
        $pdf->Cell(65, 7, txt($i['nome']), 1);
        $pdf->Cell(60, 7, txt($i['email']), 1);
        $pdf->Cell(25, 7, txt($i['status']), 1);
        $pdf->Cell(20, 7, txt($i['presenca']), 1, 0, 'R');
        $pdf->Cell(20, 7, txt($i['nota']), 1, 0, 'R');
        $pdf->Ln();
    }

    $pdf->Output();
    exit;
}

// Sem turma escolhida: mostra o formulario
$turmas = $conexao
    ->query('SELECT t.id_turma, t.data_inicio, t.data_fim, tr.titulo
             FROM turma t
             JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
             ORDER BY tr.titulo, t.data_inicio')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2>Inscritos por turma</h2>
<p>Escolha uma turma para gerar o PDF com todos os inscritos nela.</p>

<form method="get" action="inscritos_por_turma.php">
  <label>Turma:</label>
  <select name="id_turma">
    <?php foreach ($turmas as $t): ?>
      <option value="<?php echo $t['id_turma']; ?>">
        <?php echo htmlspecialchars($t['titulo']); ?>
        (<?php echo htmlspecialchars($t['data_inicio'] ?? 'sem data'); ?> a <?php echo htmlspecialchars($t['data_fim'] ?? 'sem data'); ?>)
      </option>
    <?php endforeach; ?>
  </select>

  <button type="submit">Gerar PDF</button>
</form>

<?php require '../includes/rodape.php'; ?>
