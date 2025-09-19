<?php
$matriz1 = [];
$matriz2 = [];
$matrizSoma = [];

echo "Digite os elementos da primeira matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz1[$i][$j] = (int)readline("Elemento [$i][$j]: ");
    }
}

echo "Digite os elementos da segunda matriz 3x3:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matriz2[$i][$j] = (int)readline("Elemento [$i][$j]: ");
    }
}

for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        $matrizSoma[$i][$j] = $matriz1[$i][$j] + $matriz2[$i][$j];
    }
}

echo "\nMatriz resultante da soma:\n";
for ($i = 0; $i < 3; $i++) {
    for ($j = 0; $j < 3; $j++) {
        echo $matrizSoma[$i][$j] . " ";
    }
    echo "\n";
}
?>