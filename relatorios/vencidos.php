<?php
require '../config/conexao.php';
require '../config/sessao.php';
exigirPerfil(array('administrador', 'tecnico_sst', 'instrutor', 'colaborador'));

$id_colaborador = (int) ($_GET['id_colaborador'] ?? 0);

// Colaborador so pode ver os seus proprios treinamentos
if (perfilLogado() == 'colaborador') {
    $id_colaborador = (int) $_SESSION['id_colaborador'];
}

// Se pediu para gerar, monta o PDF
if (isset($_GET['gerar'])) {
    require '../fpdf/fpdf.php';
    require 'funcoes_pdf.php';

    // Treinamentos com validade ja passada
    $sql = 'SELECT c.nome AS colaborador, tr.titulo, i.data_conclusao, i.data_validade
            FROM inscricao i
            JOIN colaborador c ON c.id_colaborador = i.id_colaborador
            JOIN turma t ON t.id_turma = i.id_turma
            JOIN treinamento tr ON tr.id_treinamento = t.id_treinamento
            WHERE i.data_validade IS NOT NULL AND i.data_validade < CURDATE()';

    $parametros = array();

    // Filtro opcional por colaborador
    if ($id_colaborador > 0) {
        $sql .= ' AND i.id_colaborador = ?';
        $parametros[] = $id_colaborador;
    }

    $sql .= ' ORDER BY c.nome, i.data_validade';

    $stmt = $conexao->prepare($sql);
    $stmt->execute($parametros);
    $vencidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Agrupa por colaborador: a chave e o nome, o valor e a lista de treinamentos
    $porColaborador = array();
    foreach ($vencidos as $v) {
        $porColaborador[$v['colaborador']][] = $v;
    }

    $pdf = new RelatorioPDF();
    $pdf->titulo = 'Treinamentos vencidos por colaborador';
    $pdf->subtitulo = 'Validade anterior a ' . date('d/m/Y');
    $pdf->AddPage();

    if (count($porColaborador) == 0) {
        $pdf->Cell(0, 8, txt('Nenhum treinamento vencido encontrado.'), 0, 1);
    }

    foreach ($porColaborador as $nome => $lista) {
        // Nome do colaborador em destaque
        $pdf->SetFont('Arial', 'B', 10);
        $pdf->Cell(0, 8, txt($nome), 0, 1);
        $pdf->SetFont('Arial', '', 9);

        $pdf->linhaTabela(
            array('Treinamento', 'Conclusao', 'Validade'),
            array(120, 35, 35)
        );

        foreach ($lista as $v) {
            $conclusao = $v['data_conclusao'] ? date('d/m/Y', strtotime($v['data_conclusao'])) : '';

            $pdf->Cell(120, 7, txt($v['titulo']), 1);
            $pdf->Cell(35, 7, $conclusao, 1, 0, 'C');
            $pdf->Cell(35, 7, date('d/m/Y', strtotime($v['data_validade'])), 1, 0, 'C');
            $pdf->Ln();
        }

        $pdf->Ln(4);
    }

    $pdf->Output();
    exit;
}

// Sem gerar: mostra o formulario
$colaboradores = $conexao
    ->query('SELECT * FROM colaborador ORDER BY nome')
    ->fetchAll(PDO::FETCH_ASSOC);

require '../includes/cabecalho.php';
?>

<h2>Treinamentos vencidos por colaborador</h2>
<p>Gera um PDF com os treinamentos cuja validade ja passou, agrupados por colaborador.</p>

<form method="get" action="vencidos.php">
  <input type="hidden" name="gerar" value="1">

  <?php if (temPerfil(array('administrador', 'tecnico_sst', 'instrutor'))): ?>
    <label>Colaborador (opcional):</label>
    <select name="id_colaborador">
      <option value="0">-- Todos --</option>
      <?php foreach ($colaboradores as $c): ?>
        <option value="<?php echo $c['id_colaborador']; ?>">
          <?php echo htmlspecialchars($c['nome']); ?>
        </option>
      <?php endforeach; ?>
    </select>
  <?php endif; ?>

  <button type="submit">Gerar PDF</button>
</form>

<?php require '../includes/rodape.php'; ?>
