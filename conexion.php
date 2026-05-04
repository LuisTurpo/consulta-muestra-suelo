<?php
$conexion = mysqli_connect("localhost", "root", "", "laboratorio");

if (!$conexion) {
    die("Error de conexión: " . mysqli_connect_error());
}
?>