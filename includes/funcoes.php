<?php
    // Escapa um texto antes de exibir na página (evita injeção de HTML)
    function h($texto)
    {
        return htmlspecialchars((string) $texto, ENT_QUOTES, "UTF-8");
    }

    // Formata o preço no padrão brasileiro: R$ 1.234,56
    function formatarPreco($valor)
    {
        return "R$ " . number_format((float) $valor, 2, ",", ".");
    }

    // Converte a data do banco (aaaa-mm-dd) para dd/mm/aaaa
    function formatarData($data)
    {
        return date("d/m/Y", strtotime($data));
    }

    // Desenha a tabela com a lista de perfumes
    function exibirTabelaPerfumes($perfumes)
    {
        echo "<table class='striped responsive-table'>";
        echo "<thead class='deep-orange white-text'>";
        echo "<tr>";
        echo "<th>Código</th>";
        echo "<th>Nome</th>";
        echo "<th>Marca</th>";
        echo "<th>Fragrância</th>";
        echo "<th>Volume</th>";
        echo "<th>Preço</th>";
        echo "<th>Data de Fabricação</th>";
        echo "</tr>";
        echo "</thead>";
        echo "<tbody>";
        foreach ($perfumes as $perfume) {
            echo "<tr>";
            echo "<td>" . h($perfume["perCodigo"]) . "</td>";
            echo "<td>" . h($perfume["perNome"]) . "</td>";
            echo "<td>" . h($perfume["perMarca"]) . "</td>";
            echo "<td>" . h($perfume["perFragrancia"]) . "</td>";
            echo "<td>" . h($perfume["perVolume"]) . " ml</td>";
            echo "<td>" . formatarPreco($perfume["perPreco"]) . "</td>";
            echo "<td>" . formatarData($perfume["perDataFabricacao"]) . "</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    }

    // Links de navegação exibidos ao final das telas de resultado
    function exibirLinksVoltar()
    {
        echo "<div class='section'>";
        echo "<a class='deep-orange-text' href='formIncluirPerfume.php'>Voltar para a Inclusão de Perfumes</a><br/>";
        echo "<a class='deep-orange-text' href='formAlterarPerfume.php'>Voltar para a Alteração de Perfumes</a><br/>";
        echo "<a class='deep-orange-text' href='formExcluirPerfume.php'>Voltar para a Exclusão de Perfumes</a><br/>";
        echo "<a class='deep-orange-text' href='menuPesquisarPerfume.php'>Voltar para a Pesquisa de Perfumes</a><br/>";
        echo "<a class='deep-orange-text' href='index.php'>Voltar para o menu de Opções Gerenciamento de Perfumes</a>";
        echo "</div>";
    }
?>
