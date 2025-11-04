<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>$_POST</title>
</head>
<body>
    <form action="<?php echo $_SERVER["PHP_SELF"]?>" method="post">
        Nome: <input type="text" name="txtnome"> <br>
        Email: <input type="text" name="txtemail"> <br>
        Idade: <input type="text" name="txtidade"> <br>
        <button type="submit" name= "enviar-formulario"> Enviar </button>
    </form>

    <?php
        if(isset($_POST["enviar-formulario"])):
            $idade = $_POST["txtidade"];
            echo "Idade = ". $_POST["txtidade"];
        endif;
    ?>
</body>
</html>