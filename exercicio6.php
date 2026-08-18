<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="exe6.php">
        <label for="">Sexo:</label>
        <br>
        <input type="radio" name="sexo" value="Feminino">
        <label for="">Feminino</label>
        <input type="radio" name="sexo" value="Masculino">
        <label for="">Masculino</label>

        <br><br>
        <label for="">Tamanho:</label>
        <br>
        <input type="radio" name="tamanho" value="P">
        <label for="">Pequeno</label>
        <input type="radio" name="tamanho" value="M">
        <label for="">Médio</label>
        <input type="radio" name="tamanho" value="G">
        <label for="">Grande</label>

        <br><br>
        <label for="">Quantidade:</label>
        <br>
        <input type="number" name="qnt" min="1" max="9">

        <br><br>
        <input type="submit" value="Enviar" id="botao">
    </form>
</body>
</html>