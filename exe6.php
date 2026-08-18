<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

        $qnt = $_GET['qnt'];
        $total_fem = 25;
        $total_masc = 30;

        if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'P')
        {
            echo "Preco: R$" . ((($total_fem * $qnt) - (5 * $qnt)) - ($total_fem * 0.03 * $qnt));
        }
        else if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'M')
        {
            echo "Preco: R$" . ((($total_fem * $qnt) + (1 * $qnt)) - ($total_fem * 0.03 * $qnt));
        }
        else if($_GET['sexo'] == "Feminino" && $_GET['tamanho'] == 'G')
        {
            echo "Preco: R$" . ((($total_fem * $qnt) + (10 * $qnt)) - ($total_fem * 0.03 * $qnt));
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'P')
        {
            echo "Preco: R$" . ((($total_masc * $qnt) - (5 * $qnt)) - ($total_masc * 0.03 * $qnt));
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'M')
        {
            echo "Preco: R$" . ((($total_masc * $qnt) + (1 * $qnt)) - ($total_masc * 0.03 * $qnt));
        }
        else if($_GET['sexo'] == "Masculino" && $_GET['tamanho'] == 'G')
        {
            echo "Preco: R$" . ((($total_masc * $qnt) + (10 * $qnt)) - ($total_masc * 0.03 * $qnt));
        }
    ?>
</body>
</html>