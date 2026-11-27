<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Exclusão de Perfumes</h4>
<?php
    $codigo = (int) ($_POST["perCodigo"] ?? 0);

    // Comando SQL que exclui o perfume da tabela Perfume
    $sql = $conexao->prepare("DELETE FROM Perfume WHERE perCodigo = ?");
    $sql->bind_param("i", $codigo);
    $sql->execute() or die("Erro no comando SQL!!!<br/><a href='formExcluirPerfume.php'>Voltar Para a Exclusão de Perfumes</a><br/>" . $conexao->error);

    if ($sql->affected_rows > 0) {
        echo "<div class='card-panel deep-orange lighten-5'>O perfume de código <b>$codigo</b> foi excluído com sucesso!!!</div>";
    } else {
        echo "<div class='card-panel red lighten-4'>Nenhum perfume encontrado com o código $codigo.</div>";
    }
    exibirLinksVoltar();

    include_once 'includes/rodape.php';
?>
