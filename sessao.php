<?php
//usar sempre para manipular sessão
session_start();

$_SESSION["id"]="123456";
$_SESSION["usuario"]="arthur";

echo "id:". $_SESSION["id"]. "<br> login:". $_SESSION["usuario"]. "<br> ". session_id();
?>