<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exercício 5</title>
</head>
<body>
    <h1>Exercício 5</h1>

    <?php
    $nota = 5;
    if($nota >= 7){
        echo "Nota: " . $nota ."<br>" . "Resultado: " . "Aprovado";
    }elseif ($nota >= 5 && $nota < 7){
        echo "Nota: " . $nota ."<br>" . "Resultado: " . "Recuperação";
    }else{
         echo "Nota: " . $nota ."<br>" . "Resultado: " . "Reprovado";
    }
    ?>
</body>
</html>