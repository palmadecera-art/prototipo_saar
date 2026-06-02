<?php
$conexion = mysqli_connect("localhost", "root", "", "saar_db");
if (!$conexion) {
    die("Error conexión: " . mysqli_connect_error());
}
?>