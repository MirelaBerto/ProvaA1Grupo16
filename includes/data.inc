<strong>
<?php
    date_default_timezone_set("America/Sao_Paulo");
    $data = date("d/m/Y", time());
    $hora = date("H:i", time());
    echo $data . " às " . $hora;
?>
</strong>
