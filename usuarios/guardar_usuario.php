<?php

include("../conexion.php");

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$contraseña = $_POST['contraseña'];

$sql = "INSERT INTO Usuario(nombre, correo, contraseña)

VALUES ('$nombre', '$correo', '$contraseña')";

mysqli_query($conn, $sql);

echo "Usuario guardado";

?>

