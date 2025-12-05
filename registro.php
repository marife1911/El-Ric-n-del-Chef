<?php
include "conexion.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $nombre   = $_POST['nombre'];
    $email    = $_POST['email'];
    $telefono = $_POST['telefono'];
    $fecha    = $_POST['fecha'];
    $hora     = $_POST['hora'];
    $personas = $_POST['personas'];
    $mensaje  = $_POST['mensaje'];

    $sql = "INSERT INTO reservaciones 
            (nombre, email, telefono, fecha, hora, personas, mensaje)
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssssis", 
        $nombre, 
        $email, 
        $telefono, 
        $fecha, 
        $hora, 
        $personas, 
        $mensaje
    );

    if ($stmt->execute()) {
        echo "<h2>Reservación registrada correctamente</h2>";
        echo "<a href='../index.html'>Volver al menú</a>";
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
    $conn->close();
}
?>

