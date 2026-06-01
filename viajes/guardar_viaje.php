<?php

include("../conexion.php");

$fecha = $_POST['fecha'];
$hora = $_POST['hora_salida'];
$cupos = $_POST['cupos_disponibles'];

$sql = "INSERT INTO Viaje(fecha, hora_salida, cupos_disponibles)

VALUES ('$fecha', '$hora', '$cupos')";

mysqli_query($conn, $sql);

echo "Viaje guardado";

?>
