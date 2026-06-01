<?php

include("../conexion.php");

$sql = "SELECT * FROM Usuario";

$resultado = mysqli_query($conn, $sql);

while($fila = mysqli_fetch_assoc($resultado)) {

    echo $fila['nombre'];

    echo "<br>";

}

?>

