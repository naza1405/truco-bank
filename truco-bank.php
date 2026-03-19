<?php
$conexion = new mysqli("localhost", "root", "", "truco-bank");

$nombre = $_POST['nombre'];
$edad = $_POST['edad'];
$saldo = $_POST['saldo'];

$sql = "INSERT INTO usuarios (nombre, edad, saldo) 
        VALUES ('$nombre', '$edad', '$saldo')";

if ($connection->query($sql) === TRUE) {
    echo "Usuario registrado exitosamente";
} else {
    echo "Error: "
}
$conexion->close();
?>