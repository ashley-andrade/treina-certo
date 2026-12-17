<?php
// Converte texto UTF-8 (do banco) para ISO-8859-1, que o FPDF entende.
// Assim os acentos aparecem certos sem usar utf8_decode.
function txt($texto)
{
    return mb_convert_encoding((string) $texto, 'ISO-8859-1', 'UTF-8');
}

// Classe base dos relatorios: cabecalho e rodape iguais em todos
class RelatorioPDF extends FPDF
{
    public $titulo = '';
    public $subtitulo = '';

    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, txt($this->titulo), 0, 1, 'C');

        if ($this->subtitulo != '') {
            $this->SetFont('Arial', '', 10);
            $this->Cell(0, 8, txt($this->subtitulo), 0, 1, 'C');
        }

        $this->Ln(4);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . ' - Gerado em ' . date('d/m/Y H:i'), 0, 0, 'C');
    }

    // Desenha a primeira linha de uma tabela (titulos com fundo)
    function linhaTabela($titulos, $larguras)
    {
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(230, 225, 240);

        foreach ($titulos as $pos => $titulo) {
            $this->Cell($larguras[$pos], 7, txt($titulo), 1, 0, 'L', true);
        }

        $this->Ln();
        $this->SetFont('Arial', '', 9);
    }
}
