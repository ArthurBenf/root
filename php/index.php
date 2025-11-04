<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        //ARRAY INDEXADOS - indice é atribuido automaticamente
        $lista = array("Arthur",10,10.5);
        var_dump($lista);
        echo "</br> </br>" . $lista[0];

        //ARRAY INDEXADO MANUALMENTE
        $carros = array(4=> "BWM", 2=> "Veloster", 3=> "Hilux");
        echo "</br>";
        var_dump($carros);

        //Operação adicionar um item no array - adicionado ao final do array
        $carros[] = "Amarok";
        echo "</br>";
        var_dump($carros);

        //Adicionar no inicio
        array_unshift($carros, "Celta");
        echo "</br>";
        var_dump($carros);

        //Remoção de item do Array
        unset($carros[2]);
        echo "</br>";
        var_dump($carros);

        $clientes=["João","Maria", "Pedro","Ana"];
        echo "</br>";
        echo "Quantidade:". count($clientes);
        sort($clientes);
        echo "</br>";
        var_dump($clientes);

        //Percorrerr um Array
        echo "</br>";
        foreach($clientes as $indice => $valor){
            echo $indice. "-". $valor. "</br>";
        }
    ?>  
</body>
</html>