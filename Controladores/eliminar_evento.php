<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];

    $query = "DELETE FROM Eventos_Ciclopaseo WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        header("Location: ../Vistas/eventos.php?success=Evento eliminado");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
