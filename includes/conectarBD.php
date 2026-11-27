<?php
    define("HOST", "localhost");
    define("USUARIO", "root");
    define("SENHA", "");
    define("NOMEBD", "provaA1");

    $conexao = new mysqli(HOST, USUARIO, SENHA, NOMEBD);

    if ($conexao->connect_error) {
        // A função die encerra o processo caso não consiga conectar
        die("<pre>" . "Não foi possível conectar-se ao MySQL. Favor contactar o Administrador !!!! " . $conexao->connect_error);
    }

    $conexao->set_charset("utf8mb4");
?>
