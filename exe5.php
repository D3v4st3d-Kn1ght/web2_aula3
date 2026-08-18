<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $texto = $_GET['texto'];
        $backcol = $_GET['background_col'];
        $forecol = $_GET['foreground_col']; 
        ?>
            <div style="background-color:<?php echo $backcol?>"><span style="color:<?php echo $forecol?>"><?php echo $texto?></span></div>
        <?php
        ?>
</body>
</html>