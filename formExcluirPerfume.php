<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Exclusão de Perfumes</h4>
<?php
    $codigo = isset($_GET["perCodigo"]) ? (int) $_GET["perCodigo"] : 0;
    $perfume = null;

    if ($codigo > 0) {
        $sql = $conexao->prepare("SELECT * FROM Perfume WHERE perCodigo = ?");
        $sql->bind_param("i", $codigo);
        $sql->execute();
        $perfume = $sql->get_result()->fetch_assoc();
        if (!$perfume) {
            echo "<div class='card-panel red lighten-4'>Nenhum perfume encontrado com o código $codigo.</div>";
        }
    }

    if (!$perfume) {
        // Passo 1: escolher o perfume que será excluído
        $lista = $conexao->query("SELECT perCodigo, perNome, perMarca FROM Perfume ORDER BY perNome");
?>
        <form method="GET" action="formExcluirPerfume.php">
            <div class="input-field">
                <select name="perCodigo" required>
                    <option value="" disabled selected>Escolha um perfume</option>
                    <?php while ($linha = $lista->fetch_assoc()) { ?>
                        <option value="<?php echo $linha["perCodigo"]; ?>"><?php echo $linha["perCodigo"] . " - " . h($linha["perNome"]) . " (" . h($linha["perMarca"]) . ")"; ?></option>
                    <?php } ?>
                </select>
                <label>Perfume a ser excluído</label>
            </div>
            <button type="submit" class="btn deep-orange waves-effect waves-light">Ver dados</button>
        </form>
<?php
    } else {
        // Passo 2: confirmar a exclusão
        exibirTabelaPerfumes(array($perfume));
?>
        <form method="POST" action="excluirPerfume.php" onsubmit="return confirm('Deseja realmente excluir este perfume?');">
            <input type="hidden" name="perCodigo" value="<?php echo $perfume["perCodigo"]; ?>">
            <br/>
            <button type="submit" name="excPerfume" class="btn deep-orange waves-effect waves-light">Confirmar Exclusão</button>
        </form>
<?php
    }
?>
        <div class="section">
            <a class="deep-orange-text" href="index.php">Voltar para o menu de Opções Gerenciamento de Perfumes</a>
        </div>
<?php
    include_once 'includes/rodape.php';
?>
