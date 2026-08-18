<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'P')
        {
            echo "Preco: R$" . (25 - 5);
        }
        else if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'M')
        {
            echo "Preco: R$" . (25 + 1);
        }
        else if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'G')
        {
            echo "Preco: R$" . (25 + 10);
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'P')
        {
            echo "Preco: R$" . (30 - 5);
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'M')
        {
            echo "Preco: R$" . (30 + 1);
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'G')
        {
            echo "Preco: R$" . (30 + 10);
        }
    ?>
</body>
</html>