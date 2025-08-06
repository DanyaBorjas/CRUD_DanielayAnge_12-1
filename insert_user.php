<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $correo = $conn->real_escape_string($_POST['correo']);

    $sql = "INSERT INTO usuarios2 (nombre, telefono, correo) VALUES ('$nombre', '$telefono', '$correo')";

    if ($conn->query($sql) === TRUE) {
        echo "Usuario agregado correctamente.";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }

    $conn->close();
}
?>

