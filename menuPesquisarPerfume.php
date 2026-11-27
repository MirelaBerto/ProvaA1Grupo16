<?php
    include_once 'includes/cabecalho.php';
?>
        <h4 class="deep-orange-text center-align">Pesquisa de Perfumes</h4>

        <form method="GET" action="pesquisarPerfume.php">
            <div class="row">
                <div class="input-field col s12 m4">
                    <select name="tipo">
                        <option value="nome" selected>Nome</option>
                        <option value="marca">Marca</option>
                        <option value="fragrancia">Fragrância</option>
                    </select>
                    <label>Pesquisar por</label>
                </div>
                <div class="input-field col s12 m8">
                    <input type="text" id="termo" name="termo">
                    <label for="termo">Digite o texto (deixe em branco para listar todos)</label>
                </div>
            </div>
            <button type="submit" class="btn deep-orange waves-effect waves-light">Pesquisar</button>
            <a href="pesquisarPerfume.php" class="btn-flat deep-orange-text">Listar todos</a>
            <a href="relatorioPerfume.php" target="_blank" class="btn-flat deep-orange-text">Gerar relatório em PDF</a>
        </form>

        <div class="section">
            <a class="deep-orange-text" href="index.php">Voltar para o menu de Opções Gerenciamento de Perfumes</a>
        </div>
<?php
    include_once 'includes/rodape.php';
?>
