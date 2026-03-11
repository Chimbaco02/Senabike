<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metodo_pago'])) {
    $metodo_pago = $_POST['metodo_pago'];
    $bicicleta_id = $_POST['bicicleta_id'];
    $usuario_id = $_POST['usuario_id'];

    $sql = "UPDATE alquileres SET metodo_pago = ? 
            WHERE bicicleta_id = ? AND usuario_id = ? 
            AND estado = 'Finalizado' 
            AND fecha_devolucion = (
                SELECT MAX(fecha_devolucion) 
                FROM alquileres 
                WHERE bicicleta_id = ? AND usuario_id = ?
            )";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siiii", $metodo_pago, $bicicleta_id, $usuario_id, $bicicleta_id, $usuario_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}
?>