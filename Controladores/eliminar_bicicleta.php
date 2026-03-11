<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id  = $_POST['id'];

    $query = "DELETE FROM Bicicletas WHERE id='$id'";
    
    if (mysqli_query($conn, $query)) {
        header("Location: ../Vistas/bicicletas.php");
    } else {
        echo "Error: " . $query . "<br>" . mysqli_error($conn);
    }
}
?>
