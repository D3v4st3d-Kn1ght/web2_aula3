<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=s, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $enviado = strtolower($_GET["transporte"]);
    if(trim($enviado) == ("trem"))
    {
        ?>
        <img width="200px" src="https://saopauloparacriancas.com.br/wp-content/uploads/2020/09/Imagem-Adonai-Arruda-Filho-3-2--scaled.jpg">
        <?php
    }
    else if(trim($enviado) == ("carro"))
    {
        ?>
        <img width="200px" src="https://jkcarros.com.br/wp-content/uploads/2025/05/A-historia-do-carro-Volkswagen-Brasilia-1978-com-interior-marrom-3.webp">        
        <?php
    }
    else if(trim($enviado) == ("aviao"))
    {
        ?>
        <img width="200px" src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQ8FocaKmt0Wz-lKOenySuQLw4vFGsRfS4bTn5lny9DA-6u9B18FDsj0_qD&s=10">
        <?php
    }
    else echo "Veículo não encontrado!";
?>
</body>
</html>