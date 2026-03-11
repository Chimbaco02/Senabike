<?php
session_start();
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['id'])) {
        $id = $_POST['id'];

        // Eliminar el usuario de la base de datos
        $sql = "DELETE FROM usuarios WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if ($stmt->execute()) {
            $_SESSION['mensaje'] = "El usuario ha sido eliminado correctamente.";
            $_SESSION['tipo_mensaje'] = "success";
        } else {
            $_SESSION['mensaje'] = "Error al eliminar el usuario.";
            $_SESSION['tipo_mensaje'] = "error";
        }

        $stmt->close();
        header("Location: ../Vistas/usuarios.php"); // Redirecciona a la página de usuarios
        exit();
    }
} else {
    header("Location: ../Vistas/usuarios.php");
    exit();
}
?>
