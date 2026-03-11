<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $marca = $_POST['marca'];
    $color = $_POST['color'];
    $estado = $_POST['estado'];
    $precio_alquiler = $_POST['precio_alquiler'];
    $foto_bicicleta = '';

    
    if (isset($_FILES['foto_bicicleta']) && $_FILES['foto_bicicleta']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "../uploads/"; 
        $target_file = $target_dir . basename($_FILES["foto_bicicleta"]["name"]);
        move_uploaded_file($_FILES["foto_bicicleta"]["tmp_name"], $target_file);
        $foto_bicicleta = $target_file;
    }

    $query = "INSERT INTO Bicicletas (marca, color, estado, precio_alquiler, foto_bicicleta) VALUES ('$marca', '$color', '$estado', '$precio_alquiler', '$foto_bicicleta')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../Vistas/bicicletas.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
