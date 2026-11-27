<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Alteração de Perfumes</h4>
<?php
    include 'includes/lerFormularioPerfume.php';
    $perfume["perCodigo"] = (int) ($_POST["perCodigo"] ?? 0);

    // Comando SQL que altera os dados do perfume na tabela Perfume
    $sql = $conexao->prepare("UPDATE Perfume SET perNome = ?, perMarca = ?, perFragrancia = ?, perVolume = ?, perPreco = ?, perDataFabricacao = ? WHERE perCodigo = ?");
    $sql->bind_param("sssidsi", $perfume["perNome"], $perfume["perMarca"], $perfume["perFragrancia"],
        $perfume["perVolume"], $perfume["perPreco"], $perfume["perDataFabricacao"], $perfume["perCodigo"]);
    $sql->execute() or die("Erro no comando SQL!!!<br/><a href='formAlterarPerfume.php'>Voltar Para a Alteração de Perfumes</a><br/>" . $conexao->error);

    echo "<div class='card-panel deep-orange lighten-5'>Os dados do Perfume <b>" . h($perfume["perNome"]) . "</b> foram alterados com sucesso!!! Veja abaixo os dados atualizados.</div>";
    exibirTabelaPerfumes(array($perfume));
    exibirLinksVoltar();

    include_once 'includes/rodape.php';
?>
