<?php
session_start();

include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $campos_requeridos = ['bicicleta_id', 'usuario_id', 'origen_id', 'destino_id'];
        foreach ($campos_requeridos as $campo) {
            if (empty($_POST[$campo])) {
                throw new Exception("El campo $campo es requerido.");
            }
        }

        $bicicleta_id = (int)$_POST['bicicleta_id'];
        $usuario_id = (int)$_POST['usuario_id'];
        $origen_id = (int)$_POST['origen_id'];
        $destino_id = (int)$_POST['destino_id'];

        $query_estado = "SELECT estado, precio_alquiler FROM bicicletas WHERE id = ? AND estado = 'Disponible'";
        $stmt_estado = mysqli_prepare($conn, $query_estado);
        if (!$stmt_estado) {
            throw new Exception("Error preparando la consulta: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt_estado, "i", $bicicleta_id);
        mysqli_stmt_execute($stmt_estado);
        $result_estado = mysqli_stmt_get_result($stmt_estado);
        
        if (!$bicicleta = mysqli_fetch_assoc($result_estado)) {
            throw new Exception("La bicicleta no está disponible para alquiler.");
        }

        $precio_por_minuto = 50;
        $total = $precio_por_minuto * 60;

        // Iniciar transacción
        mysqli_begin_transaction($conn);

        // Insertar el alquiler
        $query = "INSERT INTO alquileres (bicicleta_id, usuario_id, origen_id, destino_id, fecha_alquiler, total) 
                  VALUES (?, ?, ?, ?, NOW(), ?)";
        
        $stmt = mysqli_prepare($conn, $query);
        if (!$stmt) {
            throw new Exception("Error preparando la consulta de inserción: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt, "iiiid", $bicicleta_id, $usuario_id, $origen_id, $destino_id, $total);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception("Error al insertar el alquiler: " . mysqli_stmt_error($stmt));
        }

        // Actualizar el estado de la bicicleta
        $update_query = "UPDATE bicicletas SET estado = 'Alquilada' WHERE id = ?";
        $stmt_update = mysqli_prepare($conn, $update_query);
        if (!$stmt_update) {
            throw new Exception("Error preparando la actualización: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($stmt_update, "i", $bicicleta_id);
        if (!mysqli_stmt_execute($stmt_update)) {
            throw new Exception("Error al actualizar el estado: " . mysqli_stmt_error($stmt_update));
        }

        // Confirmar transacción
        mysqli_commit($conn);

        echo "<script>alert('Alquiler registrado exitosamente.'); window.location.href='../Vistas/alquiler_bicicletas.php';</script>";
        exit();

    } catch (Exception $e) {
        // Revertir cambios si hay error
        mysqli_rollback($conn);

        echo "<script>alert('Error: " . $e->getMessage() . "'); window.location.href='../Vistas/alquiler_bicicletas.php';</script>";
        exit();
    } finally {
        // Cerrar todas las declaraciones
        if (isset($stmt_estado)) mysqli_stmt_close($stmt_estado);
        if (isset($stmt)) mysqli_stmt_close($stmt);
        if (isset($stmt_update)) mysqli_stmt_close($stmt_update);
        mysqli_close($conn);
    }
} else {
    echo "<script>alert('Método de solicitud no válido.'); window.location.href='../Vistas/alquiler_bicicletas.php';</script>";
    exit();
}
?>
