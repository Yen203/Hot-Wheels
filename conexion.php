<?php

$host = "localhost";
$usuario = "wheelsuser";
$password = "1234";
$bd = "wheels";

$conn = mysqli_connect($host, $usuario, $password, $bd);

if (!$conn) {

    die("Error de conexión: " . mysqli_connect_error());

}

?>
