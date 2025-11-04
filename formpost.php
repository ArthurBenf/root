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
        Altura: <input type="text" name="txtaltura"> <br>
        <button type="submit" name= "enviar-formulario"> Enviar </button>
    </form>

    <?php
        if(isset($_POST["enviar-formulario"])):

            $erros = array(); //mensagem de erros
            $idade = $_POST["txtidade"];
            $nome = $_POST["txtnome"];
            $email = $_POST["txtemail"];

            // O SINAL ^ SIGNIFICA QUE A CORRESPONDENCIA DEVE COMEÇAR LOGO NO PRIMEIRO CARACTERE DO TEXTO
            $res = array("options" => array("regexp" => "/^[a-zA-Z]/"));
            if(! filter_var($nome,FILTER_VALIDATE_REGEXP, $res)){
                $erros[] = "Nome deve possuir somente letras de [a-z / A-Z]";
            }
               //filter_var($idade,FILTER_VALIDADE_INT);
            if(filter_input(INPUT_POST, "txtidade", FILTER_VALIDATE_INT) === false){
                $erros[] = "Idade precisa ser um inteiro";
            }

            if(filter_input(INPUT_POST, "txtemail",FILTER_VALIDATE_EMAIL) === false){
                $erros[] = "E-mail Invalido";
            }

            if(filter_input(INPUT_POST,"txtaltura", FILTER_VALIDATE_FLOAT) === false){
                $erros[] = "Altura Invalido";
            }

            if(! empty($erros)):
                foreach($erros as $erro):
                    echo "<li>$erro</li>";
                endforeach;
            else:
                echo "Parabéns, seus dados estão corretos";
            endif;    
        endif;
    ?>
</body>
</html>