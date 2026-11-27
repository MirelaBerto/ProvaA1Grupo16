<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Pesquisa de Perfumes</h4>
<?php
    // Só aceita colunas conhecidas para evitar SQL injection no nome da coluna
    $colunas = array("nome" => "perNome", "marca" => "perMarca", "fragrancia" => "perFragrancia");
    $tipo = $_GET["tipo"] ?? "nome";
    $coluna = $colunas[$tipo] ?? "perNome";
    $termo = trim($_GET["termo"] ?? "");

    $sql = $conexao->prepare("SELECT * FROM Perfume WHERE $coluna LIKE ? ORDER BY perNome");
    $busca = "%" . $termo . "%";
    $sql->bind_param("s", $busca);
    $sql->execute();
    $perfumes = $sql->get_result()->fetch_all(MYSQLI_ASSOC);

    if ($termo != "") {
        echo "<p>Resultado da pesquisa por <b>" . h($termo) . "</b>: " . count($perfumes) . " perfume(s) encontrado(s).</p>";
    } else {
        echo "<p>Todos os perfumes cadastrados: " . count($perfumes) . ".</p>";
    }

    if (count($perfumes) > 0) {
        exibirTabelaPerfumes($perfumes);
    }
    exibirLinksVoltar();

    include_once 'includes/rodape.php';
?>
