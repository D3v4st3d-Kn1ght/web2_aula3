<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $email = $_GET['e-mail'];

        if($email == "")
        {
            echo "Por favor preencher o campo de e-mail!";
        }
        else
        {
            if(isset($_GET['noticias']) && isset($_GET['promocoes']))
                echo "O Cliente deseja receber Notícias e Promocões!";
            else if(isset($_GET['noticias']))
                echo "O Cliente deseja receber apenas Notícias!";
            else if(isset($_GET['promocoes']))
                echo "O Cliente deseja receber apenas Promocões!";
            
            else echo "Assinatura Recusada!";
        }
    ?>
</body>
</html>