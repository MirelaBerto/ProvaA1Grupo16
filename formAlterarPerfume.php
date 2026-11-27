<?php
    require_once("includes/conectarBD.php");
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Alteração de Perfumes</h4>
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
        // Passo 1: escolher o perfume que será alterado
        $lista = $conexao->query("SELECT perCodigo, perNome, perMarca FROM Perfume ORDER BY perNome");
?>
        <form method="GET" action="formAlterarPerfume.php">
            <div class="input-field">
                <select name="perCodigo" required>
                    <option value="" disabled selected>Escolha um perfume</option>
                    <?php while ($linha = $lista->fetch_assoc()) { ?>
                        <option value="<?php echo $linha["perCodigo"]; ?>"><?php echo $linha["perCodigo"] . " - " . h($linha["perNome"]) . " (" . h($linha["perMarca"]) . ")"; ?></option>
                    <?php } ?>
                </select>
                <label>Perfume a ser alterado</label>
            </div>
            <button type="submit" class="btn deep-orange waves-effect waves-light">Carregar dados</button>
        </form>
<?php
    } else {
        // Passo 2: formulário já preenchido com os dados atuais
?>
        <form name="formPerfume" id="formPerfume" method="POST" action="alterarPerfume.php">
            <input type="hidden" name="perCodigo" value="<?php echo $perfume["perCodigo"]; ?>">
            <p>Código do perfume: <b><?php echo $perfume["perCodigo"]; ?></b></p>
<?php
        include 'includes/camposPerfume.php';
?>
            <button type="submit" name="altPerfume" class="btn deep-orange waves-effect waves-light">Alterar Perfume</button>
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
