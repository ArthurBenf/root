<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comandp de condição e repetição</title>
</head>
<body>
    <?php
        //Comando de condição IF
        $numero=10;
        if($numero == 10):
            echo "É igual a 10";
        endif;
        echo "</br>";
        //Comando de condição - segunda forma
        if($numero == 10){
            echo "É igual a 10 - outra forma";
        }
        echo "</br>";
        echo "</br>";
        $numero=15;
        if($numero == 10):
            echo "É igual a 10";
        else:
            echo "É diferente de 10";
        endif;
        echo "</br>";
        if($numero == 10){
            echo "É igual a 10 - outra condição";
        }else{
            echo "É diferente de 10";
        }
        echo "</br>";
        echo "</br>";
        $numero = 50;
        if ($numero == 10):
            echo "É igual a 10";
        elseif($numero <= 9):
            echo "É menor ou igual a 9";
        else:
            echo "É maio que 10";
        endif;
        echo "</br>";
        if ($numero == 10){
            echo "É igual a 10";
        }elseif ($numero <=9){
            echo "É menor igual a 9";
        }else{
            echo "É diferente de 10";
        }
    ?>  
</body>
</html>