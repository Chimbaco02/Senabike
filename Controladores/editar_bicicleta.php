<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $marca = $_POST['marca'];
    $color = $_POST['color'];
    $estado = $_POST['estado'];
    $precio_alquiler = $_POST['precio_alquiler'];
    $foto_bicicleta = '';

   
    if (isset($_FILES['foto_bicicleta']) && $_FILES['foto_bicicleta']['error'] == UPLOAD_ERR_OK) {
        $target_dir = "../uploads/"; 
        $target_file = $target_dir . basename($_FILES["foto_bicicleta"]["name"]);
        move_uploaded_file($_FILES["foto_bicicleta"]["tmp_name"], $target_file);
        $foto_bicicleta = ", foto_bicicleta='$target_file'";
    }

    $query = "UPDATE Bicicletas SET marca='$marca', color='$color', estado='$estado', precio_alquiler='$precio_alquiler' $foto_bicicleta WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../Vistas/bicicletas.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
