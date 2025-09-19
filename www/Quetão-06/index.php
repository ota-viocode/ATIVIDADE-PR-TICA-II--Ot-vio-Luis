<?php
function areaQuadrado($lado) {
    return $lado * $lado;
}

function areaRetangulo($base, $altura) {
    return $base * $altura;
}

function areaCirculo($raio) {
    return pi() * $raio * $raio;
}

$figura = strtolower(readline("Escolha a figura (quadrado, retangulo, circulo): "));

switch ($figura) {
    case "quadrado":
        $lado = (float)readline("Digite o lado do quadrado: ");
        echo "Área do quadrado: " . areaQuadrado($lado) . "\n";
        break;
    case "retangulo":
        $base = (float)readline("Digite a base do retângulo: ");
        $altura = (float)readline("Digite a altura do retângulo: ");
        echo "Área do retângulo: " . areaRetangulo($base, $altura) . "\n";
        break;
    case "circulo":
        $raio = (float)readline("Digite o raio do círculo: ");
        echo "Área do círculo: " . areaCirculo($raio) . "\n";
        break;
    default:
        echo "Figura inválida!\n";
}
?>
