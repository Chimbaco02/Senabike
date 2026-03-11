<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $nombre_evento = $_POST['nombre_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha_evento = $_POST['fecha_evento'];
    $hora_evento = $_POST['hora_evento']; // Se recibe la hora del evento
    $ruta = $_POST['ruta'];
    $foto_evento = $_FILES['foto_evento']['name'];

    if ($foto_evento) {
        $target_dir = "../uploads/";
        $target_file = $target_dir . basename($foto_evento);
        move_uploaded_file($_FILES['foto_evento']['tmp_name'], $target_file);
    } else {
        $target_file = null;
    }

    // Actualizar la consulta SQL para incluir la hora
    $query = "UPDATE Eventos_Ciclopaseo SET nombre_evento = '$nombre_evento', descripcion = '$descripcion', fecha_evento = '$fecha_evento', hora_evento = '$hora_evento', ruta = '$ruta'";
    if ($target_file) {
        $query .= ", foto_evento = '$target_file'";
    }
    $query .= " WHERE id = '$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Evento actualizado correctamente'); location.href = '../Vistas/eventos.php';</script>";
    } else {
        echo "<script>alert('Error al actualizar el evento'); location.href = '../Vistas/eventos.php';</script>";
    }
}
?>