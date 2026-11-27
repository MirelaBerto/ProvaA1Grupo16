<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Cadastro de Perfumes</h4>
<?php
    include 'includes/lerFormularioPerfume.php';

    // Comando SQL que grava os dados na tabela Perfume (com prepared statement)
    $sql = $conexao->prepare("INSERT INTO Perfume (perNome, perMarca, perFragrancia, perVolume, perPreco, perDataFabricacao) VALUES (?, ?, ?, ?, ?, ?)");
    $sql->bind_param("sssids", $perfume["perNome"], $perfume["perMarca"], $perfume["perFragrancia"],
        $perfume["perVolume"], $perfume["perPreco"], $perfume["perDataFabricacao"]);
    $sql->execute() or die("Erro no comando SQL!!!<br/><a href='formIncluirPerfume.php'>Voltar Para a Inclusão de Perfumes</a><br/>" . $conexao->error);

    $perfume["perCodigo"] = $conexao->insert_id;

    echo "<div class='card-panel deep-orange lighten-5'>Os dados do Perfume <b>" . h($perfume["perNome"]) . "</b> foram cadastrados com sucesso!!! Veja abaixo os dados cadastrados.</div>";
    exibirTabelaPerfumes(array($perfume));
    exibirLinksVoltar();

    include_once 'includes/rodape.php';
?>
