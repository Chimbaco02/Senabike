<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre_evento = $_POST['nombre_evento'];
    $descripcion = $_POST['descripcion'];
    $fecha_evento = $_POST['fecha_evento'];
    $hora_evento = $_POST['hora_evento'];  // Capturar la hora del evento
    $ruta = $_POST['ruta'];
    $organizador_id = $_POST['organizador_id'];

    $foto_evento = null;
    if (isset($_FILES['foto_evento']) && $_FILES['foto_evento']['error'] === 0) {
        $foto_nombre = $_FILES['foto_evento']['name'];
        $foto_tmp = $_FILES['foto_evento']['tmp_name'];
        $foto_destino = "../uploads/" . $foto_nombre;
        
        if (move_uploaded_file($foto_tmp, $foto_destino)) {
            $foto_evento = $foto_destino;
        }
    }

    // Ahora incluimos la hora_evento en la consulta
    $query = "INSERT INTO Eventos_Ciclopaseo (nombre_evento, descripcion, fecha_evento, hora_evento, ruta, organizador_id, foto_evento)
              VALUES ('$nombre_evento', '$descripcion', '$fecha_evento', '$hora_evento', '$ruta', '$organizador_id', '$foto_evento')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../Vistas/eventos.php?success=true");
    } else {
        header("Location: ../Vistas/eventos.php?error=true");
    }
}
?>
