<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Perfumes</title>
    <link rel="stylesheet" href="css/materialize.min.css">
    <style>
        body { display: flex; min-height: 100vh; flex-direction: column; }
        main { flex: 1 0 auto; padding-top: 20px; }
        /* Troca o verde-azulado padrão do Materialize pelo deep-orange */
        .dropdown-content li > span { color: #ff5722; }
        input:not([type]):focus:not([readonly]),
        input[type=text]:not(.browser-default):focus:not([readonly]),
        input[type=number]:not(.browser-default):focus:not([readonly]),
        input[type=date]:not(.browser-default):focus:not([readonly]) {
            border-bottom: 1px solid #ff5722;
            box-shadow: 0 1px 0 0 #ff5722;
        }
        .input-field input:focus + label { color: #ff5722 !important; }
    </style>
</head>
<body>
    <nav class="deep-orange">
        <div class="nav-wrapper container">
            <a href="index.php" class="brand-logo">Perfumaria</a>
            <ul class="right hide-on-med-and-down">
                <li><a href="formIncluirPerfume.php">Incluir</a></li>
                <li><a href="formAlterarPerfume.php">Alterar</a></li>
                <li><a href="formExcluirPerfume.php">Excluir</a></li>
                <li><a href="menuPesquisarPerfume.php">Pesquisar</a></li>
                <li><a href="relatorioPerfume.php" target="_blank">Relatório PDF</a></li>
            </ul>
        </div>
    </nav>
    <main class="container">
        <p class="deep-orange-text">Data/Hora Atual: <?php include 'includes/data.inc'; ?></p>
