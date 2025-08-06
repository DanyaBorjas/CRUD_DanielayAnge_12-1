<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $telefono = $conn->real_escape_string($_POST['telefono']);
    $correo = $conn->real_escape_string($_POST['correo']);

    if ($id > 0) {
        $sql = "UPDATE usuarios2 SET nombre='$nombre', telefono='$telefono', correo='$correo' WHERE id=$id";

        if ($conn->query($sql) === TRUE) {
            echo "Usuario actualizado correctamente.";
        } else {
            echo "Error al actualizar usuario: " . $conn->error;
        }
    } else {
        echo "ID inválido.";
    }

    $conn->close();
}
?>


