<?php
    require_once("includes/conectarBD.php");
    require_once("fpdf/fpdf.php");

    date_default_timezone_set("America/Sao_Paulo");

    // O FPDF trabalha com ISO-8859-1, então convertemos os textos UTF-8
    function txt($texto)
    {
        return iconv("UTF-8", "windows-1252//TRANSLIT", (string) $texto);
    }

    class RelatorioPerfume extends FPDF
    {
        // Cabeçalho de todas as páginas
        function Header()
        {
            $this->SetFillColor(255, 87, 34);   // deep-orange
            $this->Rect(0, 0, $this->GetPageWidth(), 28, "F");
            $this->SetTextColor(255, 255, 255);
            $this->SetFont("Arial", "B", 18);
            $this->SetXY(10, 7);
            $this->Cell(0, 8, txt("Relatório de Perfumes"), 0, 1, "L");
            $this->SetFont("Arial", "", 10);
            $this->Cell(0, 6, txt("Prova A1 - Grupo 16 · Emitido em " . date("d/m/Y") . " às " . date("H:i")), 0, 1, "L");
            $this->Ln(10);
        }

        // Rodapé de todas as páginas
        function Footer()
        {
            $this->SetY(-15);
            $this->SetDrawColor(255, 87, 34);
            $this->Line(10, $this->GetY(), $this->GetPageWidth() - 10, $this->GetY());
            $this->SetFont("Arial", "I", 8);
            $this->SetTextColor(120, 120, 120);
            $this->Cell(0, 8, txt("Cadastro de Perfumes"), 0, 0, "L");
            $this->Cell(0, 8, txt("Página " . $this->PageNo() . " de {nb}"), 0, 0, "R");
        }
    }

    $resultado = $conexao->query("SELECT * FROM Perfume ORDER BY perNome");
    $perfumes = $resultado->fetch_all(MYSQLI_ASSOC);

    $pdf = new RelatorioPerfume("L", "mm", "A4");
    $pdf->AliasNbPages();
    $pdf->SetMargins(10, 10, 10);
    $pdf->SetAutoPageBreak(true, 20);
    $pdf->AddPage();

    // Títulos e larguras das colunas (soma = 277 mm, largura útil da página A4 deitada)
    $colunas = array(
        array("Código", 20, "C"),
        array("Nome", 62, "L"),
        array("Marca", 50, "L"),
        array("Fragrância", 40, "L"),
        array("Volume", 25, "C"),
        array("Preço", 35, "R"),
        array("Fabricação", 45, "C")
    );

    // Cabeçalho da tabela
    $pdf->SetFont("Arial", "B", 10);
    $pdf->SetFillColor(255, 87, 34);
    $pdf->SetTextColor(255, 255, 255);
    $pdf->SetDrawColor(230, 74, 25);
    foreach ($colunas as $coluna) {
        $pdf->Cell($coluna[1], 9, txt($coluna[0]), 1, 0, "C", true);
    }
    $pdf->Ln();

    // Linhas da tabela, com cores alternadas
    $pdf->SetFont("Arial", "", 10);
    $pdf->SetTextColor(50, 50, 50);
    $alternar = false;
    $totalPreco = 0;
    foreach ($perfumes as $perfume) {
        $pdf->SetFillColor($alternar ? 255 : 251, $alternar ? 255 : 233, $alternar ? 255 : 231);
        $valores = array(
            $perfume["perCodigo"],
            $perfume["perNome"],
            $perfume["perMarca"],
            $perfume["perFragrancia"],
            $perfume["perVolume"] . " ml",
            "R$ " . number_format($perfume["perPreco"], 2, ",", "."),
            date("d/m/Y", strtotime($perfume["perDataFabricacao"]))
        );
        foreach ($colunas as $i => $coluna) {
            $pdf->Cell($coluna[1], 8, txt($valores[$i]), 1, 0, $coluna[2], true);
        }
        $pdf->Ln();
        $alternar = !$alternar;
        $totalPreco += $perfume["perPreco"];
    }

    // Resumo
    $pdf->Ln(4);
    $pdf->SetFont("Arial", "B", 10);
    $pdf->SetTextColor(230, 74, 25);
    $pdf->Cell(0, 7, txt("Total de perfumes cadastrados: " . count($perfumes)), 0, 1, "L");
    if (count($perfumes) > 0) {
        $media = $totalPreco / count($perfumes);
        $pdf->Cell(0, 7, txt("Preço médio: R$ " . number_format($media, 2, ",", ".")), 0, 1, "L");
    }

    $pdf->Output("I", "relatorioPerfume.pdf");
?>
