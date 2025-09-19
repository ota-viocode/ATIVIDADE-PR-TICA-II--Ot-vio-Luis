<?php
$produtos = [];

for ($i = 1; $i <= 4; $i++) {
    $nome = readline("Nome do produto $i: ");
    $quantidade = (int)readline("Quantidade do produto $i: ");
    $preco = (float)readline("Preço unitário do produto $i: ");
    $produtos[] = [
        'nome' => $nome,
        'quantidade' => $quantidade,
        'preco' => $preco,
        'total' => $quantidade * $preco
    ];
}

echo "\n| Produto | Quantidade | Preço Unitário | Total |\n";
echo str_repeat("-", 45) . "\n";

foreach ($produtos as $p) {
    printf("| %-7s | %-10d | R$ %-12.2f | R$ %-7.2f |\n",
        $p['nome'], $p['quantidade'], $p['preco'], $p['total']);
}
?>
