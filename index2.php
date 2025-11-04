<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "Variavel Superglobal Server <br>";

        //Informações deo servidor e do ambiente de execução
        //var_dump($_SERVER);
        echo "<br> <br>";
        // nomr fo arquivo script que esta executando
        echo "Nome do Arquivo: ". $_SERVER["PHP_SELF"]. "<br>";
        //o nome do host do servidor em que o script atual e executado
        echo "Nome dp Host: ". $_SERVER["SERVER_NAME"]. "<br>";
        //Porta da maquina servidora
        echo "Porta da máquina servidora". $_SERVER["SERVER_PORT"]. "<br>";
        // O diretorio raiz onde está o script stual
        echo "Diretório". $_SERVER["DOCUMENT_ROOT"]. "<br>";
        ?>
</body>
</html>
