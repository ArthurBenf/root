<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    //var_dump($_POST);
    $nome = $_GET["txtnome"];
    $email = $_GET["txtemail"];

    echo "<br> GET - Seu nome é $nome e seu email é $email. <br>";
    ?>
</body>
</html>