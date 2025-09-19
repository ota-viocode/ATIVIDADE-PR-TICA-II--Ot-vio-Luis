{
    echo $mensagem;
    $entrada = fopen('php://stdin', 'r');
    $texto = fgets($entrada);
    return (int) trim($texto);
}

$listaNumeros = [];
$pares = [];
$impares = [];

for ($i = 1; $i <= 10; $i++) {
    $numero = pedirNumero("Digite o número número $i: ");
    $listaNumeros[] = $numero;
}

foreach ($listaNumeros as $num) {
    if ($num % 2 === 0) {
        $pares[] = $num;
    } else {
        $impares[] = $num;
    }
}

echo "Números pares:\n";
foreach ($pares as $p) {
    echo $p . "\n";
}

echo "Números ímpares:\n";
foreach ($impares as $im) {
    echo $im . "\n";
}

?>
