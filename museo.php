<?php

$conexion = new mysqli("localhost", "root", "", "test_db");

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$email = $_POST['email'];

$sql = "INSERT INTO usuarios (nombre, apellido, email)
        VALUES ('$nombre', '$apellido', '$email')";

if ($conexion->query($sql) === TRUE) {
    echo " Usuario guardado correctamente";
} else {
    echo " Error: No se pudo guardar";
}
?>
