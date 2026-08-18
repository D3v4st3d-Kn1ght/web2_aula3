<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="exercicio2.html">
        <?php
        $email = trim($_GET['email']);
        $senha = trim($_GET['senha']);

        if($email == "fulano@email.com" && $senha == "1234Thanos")
            echo "Você acertou!";
        else
            echo "Você errou!";
        ?>
        <br>
        <br>
        <input type="submit" value="Reset">
    </form>
</body>
</html>