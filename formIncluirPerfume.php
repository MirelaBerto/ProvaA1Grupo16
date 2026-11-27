<?php
    include_once 'includes/cabecalho.php';
    include_once 'includes/funcoes.php';
?>
        <h4 class="deep-orange-text center-align">Cadastro de Perfumes</h4>

        <form name="formPerfume" id="formPerfume" method="POST" action="incluirPerfume.php">
<?php
    include 'includes/camposPerfume.php';
?>
            <button type="submit" name="cadPerfume" class="btn deep-orange waves-effect waves-light">Cadastrar Perfume</button>
        </form>

        <div class="section">
            <a class="deep-orange-text" href="index.php">Voltar para o menu de Opções Gerenciamento de Perfumes</a>
        </div>
<?php
    include_once 'includes/rodape.php';
?>
