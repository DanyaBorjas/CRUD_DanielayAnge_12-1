<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = intval($_POST['id']); // Convertimos a entero por seguridad

    if ($id > 0) {
        $sql = "DELETE FROM usuarios2 WHERE id = $id";

        if ($conn->query($sql) === TRUE) {
            echo "Usuario eliminado correctamente.";
        } else {
            echo "Error al eliminar usuario: " . $conn->error;
        }
    } else {
        echo "ID inválido.";
    }

    $conn->close();
}
?>
