<?php
// ================================================
// ARCHIVO: registrar.php
// Realiza el registro de reservas
// ================================================

// 1. Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "0814", "restaurante");

// Verifica si hay errores
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// 2. Recibir los datos del formulario
$nombre    = $_POST['nombre'];
$email     = $_POST['email'];
$telefono  = $_POST['telefono'];
$fecha     = $_POST['fecha'];
$hora      = $_POST['hora'];
$personas  = $_POST['personas'];
$mensaje   = $_POST['mensaje'];

// 3. Insertar en la base de datos
$sql = "INSERT INTO reservaciones (nombre, email, telefono, fecha, hora, personas, mensaje) 
        VALUES ('$nombre', '$email', '$telefono', '$fecha', '$hora', '$personas', '$mensaje')";

if ($conexion->query($sql) === TRUE) {
    echo "<h2>✔ Reserva registrada con éxito</h2>";
    echo "<a href='../index.html'>Volver</a>";
} else {
    echo "Error: " . $conexion->error;
}

// 4. Cerrar conexión
$conexion->close();
?>
