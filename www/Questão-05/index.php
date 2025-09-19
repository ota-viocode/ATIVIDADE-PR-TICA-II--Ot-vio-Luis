<?php
function celsiusParaFahrenheit($c) {
    return ($c * 9/5) + 32;
}

function fahrenheitParaCelsius($f) {
    return ($f - 32) * 5/9;
}

$temperatura = (float)readline("Digite a temperatura: ");
$escala = strtoupper(readline("Digite a escala de conversão (C ou F): "));

if ($escala == "F") {
    echo "$temperatura °C = " . celsiusParaFahrenheit($temperatura) . " °F\n";
} elseif ($escala == "C") {
    echo "$temperatura °F = " . fahrenheitParaCelsius($temperatura) . " °C\n";
} else {
    echo "Escala inválida!\n";
}
?>