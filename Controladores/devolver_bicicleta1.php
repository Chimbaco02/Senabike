<?php
session_start();
include('../Conexion/dblogin.php');

if (isset($_POST['bicicleta_id']) && isset($_SESSION['id'])) {
    $bicicleta_id = $_POST['bicicleta_id'];
    $usuario_id = $_SESSION['id'];
    
    // Obtener la fecha de alquiler y estrato del usuario
    $sql_alquiler_info = "SELECT fecha_alquiler, estrato_socioeconomico FROM alquileres 
                          JOIN usuarios ON alquileres.usuario_id = usuarios.id 
                          WHERE bicicleta_id = ? AND usuario_id = ? AND estado = 'Activo'";
    $stmt_alquiler_info = $conn->prepare($sql_alquiler_info);
    $stmt_alquiler_info->bind_param("ii", $bicicleta_id, $usuario_id);
    $stmt_alquiler_info->execute();
    $result = $stmt_alquiler_info->get_result();

    if ($result->num_rows > 0) {
        $alquiler_info = $result->fetch_assoc();

        $fecha_alquiler = strtotime($alquiler_info['fecha_alquiler']);
        $fecha_devolucion = strtotime(date('Y-m-d H:i:s'));
        $estrato_socioeconomico = $alquiler_info['estrato_socioeconomico'];
        
        // Calcular la diferencia en minutos
        $minutos_transcurridos = ceil(($fecha_devolucion - $fecha_alquiler) / 60);

        // Calcular el total a pagar sin descuento (50 pesos por minuto)
        $tarifa_por_minuto = 50;
        $total_bruto = $minutos_transcurridos * $tarifa_por_minuto;

        // Aplicar descuento según el estrato
        $descuento = 0;
        if ($estrato_socioeconomico >= 1 && $estrato_socioeconomico <= 2) {
            $descuento = 0.10; 
        } elseif ($estrato_socioeconomico >= 3 && $estrato_socioeconomico <= 4) {
            $descuento = 0.05; 
        }
        
        $total_final = round($total_bruto * (1 - $descuento));

        // Actualizar el estado del alquiler
        $sql_update_alquiler = "UPDATE alquileres SET 
                               estado = 'Finalizado', 
                               fecha_devolucion = NOW(), 
                               total = ?,
                               metodo_pago = ? 
                               WHERE bicicleta_id = ? AND usuario_id = ? AND estado = 'Activo'";
        $stmt_update_alquiler = $conn->prepare($sql_update_alquiler);
        $stmt_update_alquiler->bind_param("dsii", $total_final, $metodo_pago, $bicicleta_id, $usuario_id);

        if ($stmt_update_alquiler->execute()) {
            // Actualizar el estado de la bicicleta
            $sql_update_bicicleta = "UPDATE bicicletas SET estado = 'Disponible' WHERE id = ?";
            $stmt_update_bicicleta = $conn->prepare($sql_update_bicicleta);
            $stmt_update_bicicleta->bind_param("i", $bicicleta_id);

            if ($stmt_update_bicicleta->execute()) {
                echo "<script>
                        let metodo_pago = prompt('Seleccione el método de pago (Nequi, Bancolombia, Tarjeta):');
                        if(metodo_pago) {
                            let formData = new FormData();
                            formData.append('bicicleta_id', '$bicicleta_id');
                            formData.append('usuario_id', '$usuario_id');
                            formData.append('metodo_pago', metodo_pago);

                            fetch('actualizar_metodo_pago.php', {
                                method: 'POST',
                                body: formData
                            });

                            alert('Bicicleta devuelta con éxito.\\n" .
                                  "Tiempo transcurrido: " . $minutos_transcurridos . " minutos\\n" .
                                  "Total sin descuento: $" . number_format($total_bruto, 0, ',', '.') . " COP\\n" .
                                  "Descuento aplicado: " . ($descuento * 100) . "%\\n" .
                                  "Total a pagar: $" . number_format($total_final, 0, ',', '.') . " COP\\n" .
                                  "Método de pago: ' + metodo_pago);
                            window.location.href='../vistas/funcionario/mis_bicicletas.php';
                        } else {
                            alert('Debe seleccionar un método de pago.');
                            window.location.href='../vistas/funcionario/mis_bicicletas.php';
                        }
                      </script>";
            } else {
                echo "<script>alert('Error al actualizar el estado de la bicicleta.'); window.location.href='../vistas/funcionario/mis_bicicletas.php';</script>";
            }

            $stmt_update_bicicleta->close();
        } else {
            echo "<script>alert('Error al finalizar el alquiler.'); window.location.href='../vistas/funcionario/mis_bicicletas.php';</script>";
        }

        $stmt_update_alquiler->close();
    } else {
        echo "<script>alert('No se pudo obtener la información de alquiler.'); window.location.href='../vistas/funcionario/mis_bicicletas.php';</script>";
    }

    $stmt_alquiler_info->close();
    $conn->close();
} else {
    echo "<script>alert('Datos incompletos para devolver la bicicleta.'); window.location.href='../vistas/funcionario/mis_bicicletas.php';</script>";
    exit;
}
?>