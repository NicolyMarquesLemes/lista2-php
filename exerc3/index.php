<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 3</title>
</head>
<body>
    <h1>Exercício 3</h1>
    
    <?php
    $a = 45;
    $b = 45;

    if($a < $b){
        echo "O número " . $a . " é menor que o número " . $b;
    }elseif ($a > $b){
        echo "O número " . $a . " é maior que o número" . $b;
    }else{
        echo "Os números são iguais";
    }
        
    ?>
</body>
</html>