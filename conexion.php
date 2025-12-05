<?php
$servidor = "localhost";
$usuario = "root";
$clave = "0814";
$basedatos = "restaurante";

$conn = new mysqli($servidor, $usuario, $clave, $basedatos);

if ($conn->connect_error) {
    die("Error de conexión: " . $conn->connect_error);
}
?>
