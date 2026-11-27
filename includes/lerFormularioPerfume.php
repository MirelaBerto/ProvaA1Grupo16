<?php
    // Recebe os dados digitados no formulário via método POST
    $perfume = array(
        "perNome"           => trim($_POST["perNome"] ?? ""),
        "perMarca"          => trim($_POST["perMarca"] ?? ""),
        "perFragrancia"     => trim($_POST["perFragrancia"] ?? ""),
        "perVolume"         => (int) ($_POST["perVolume"] ?? 0),
        "perPreco"          => (float) ($_POST["perPreco"] ?? 0),
        "perDataFabricacao" => $_POST["perDataFabricacao"] ?? ""
    );

    $dataValida = DateTime::createFromFormat("Y-m-d", $perfume["perDataFabricacao"]);
    if ($perfume["perNome"] == "" || $perfume["perMarca"] == "" || $perfume["perFragrancia"] == ""
        || $perfume["perVolume"] <= 0 || $perfume["perPreco"] < 0 || !$dataValida) {
        echo "<div class='card-panel red lighten-4'>Dados inválidos. Preencha todos os campos corretamente.</div>";
        exibirLinksVoltar();
        include_once 'includes/rodape.php';
        exit;
    }
?>
