<?php

function pedirTexto($mensagem)
{
    echo $mensagem;
    $entrada = fopen('php://stdin', 'r');
    $texto = fgets($entrada);
    return trim($texto);
}

$listaDeFrutas = [];

for ($contador = 1; $contador <= 5; $contador++) {
    $fruta = pedirTexto("Por favor, digite a fruta número $contador: ");
    $listaDeFrutas[] = $fruta;
}

sort($listaDeFrutas, SORT_STRING);

echo "As frutas em ordem alfabética são:\n";

foreach ($listaDeFrutas as $frutaOrdenada) {
    echo $frutaOrdenada . "\n";
}

?>
