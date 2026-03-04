<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 10</title>
</head>
<body>
    <h1>Exercício 10</h1>

    <?php
$notas = [7, 8, 6];
function calcularMedia($notas) {
    $soma = 0;

    foreach ($notas as $nota) {
        $soma += $nota;
    }

    return $soma / count($notas);
}

$media = calcularMedia($notas);

echo "Notas: " . implode(", ", $notas) . "<br>" . "\n";
echo "Média: " . $media . "<br>" . "\n";

if ($media >= 7) {
    echo "Resultado: Aprovado";
} else {
    echo "Resultado: Reprovado";
}
    ?>
</body>
</html>