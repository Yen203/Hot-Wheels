<?php

include("../conexion.php");

$sql = "SELECT * FROM Viaje";

$resultado = mysqli_query($conn, $sql);

while($fila = mysqli_fetch_assoc($resultado)) {

    echo "Fecha: " . $fila['fecha'];

    echo "<br>";

    echo "Hora: " . $fila['hora_salida'];

    echo "<br>";

    echo "Cupos: " . $fila['cupos_disponibles'];

    echo "<hr>";

}

?>

