<?php
session_start();
include('../Conexion/dblogin.php'); 


if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit;
}

$usuario_id = $_SESSION['id'];

$query = "SELECT nombre, apellido FROM usuarios WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $usuario_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $usuario = $result->fetch_assoc();
    $nombre = $usuario['nombre'] . ' ' . $usuario['apellido'];
} else {
    $nombre = "Usuario";
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administrador Dashboard - SENA Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <style>
        .navbar-brand img {
            height: 40px;
            width: auto;
            margin-right: 10px;
        }
        body {
            background-color: #f8f9fa;
        }
        .navbar {
            margin-bottom: 30px;
        }
        .container {
            margin-top: 30px;
        }
        .card {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff;
            color: white;
        }
        .card-body {
            background-color: #fff;
            padding: 20px;
        }
        .card-footer {
            background-color: #f8f9fa;
        }
        .btn {
            width: 100%;
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admi.php">
        <img src="../img/0.png" alt="Logo Sena Bike" width="100">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
      </ul>
      <form class="d-flex" role="search">
        <a href="../logout.php" class="btn btn-danger mt-3">Cerrar sesión</a>
      </form>
    </div>
  </div>
</nav>

<div class="container">
    <h2 class="text-center mb-4">¡Bienvenido Administrador!</h2>
    <p class="text-center mb-4">
      <?php echo htmlspecialchars($nombre); ?> <!-- Muestra el nombre del usuario -->
    </p>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success">
                    <h5>Gestión de Usuarios</h5>
                </div>
                <div class="card-body">
                    <p>Crea, actualiza o elimina usuarios del sistema.</p>
                    <center>
                    <a class="text-center btn btn-infobtn btn-white text-warning-emphasis w-75" href="usuarios.php">
                    <i class="fa-duotone fa-solid fa-person me-2"></i>Administrar Usuario
                    </a>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success">
                    <h5>Gestión de Eventos</h5>
                </div>
                <div class="card-body">
                    <p>Organiza eventos ciclopaseo y consulta la participación.</p>
                    <center>
                    <a class="text-center btn btn-infobtn btn-white text-warning-emphasis w-75" href="eventos.php">
                    <i class="fa-solid fa-calendar-week me-2"></i>Administrar Eventos
                    </a>
                    </center>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success">
                    <h5>Gestión de Bicicletas</h5>
                </div>
                <div class="card-body">
                    <p>Registra nuevas bicicletas, actualiza su estado o retíralas.</p>
                    <center>
                    <a class="text-center btn btn-infobtn btn-white text-warning-emphasis w-75" href="bicicletas.php">
                        <i class="fa-duotone fa-solid fa-bicycle me-2"></i>Gestionar Bicicletas
                    </a>
                    </center>
                </div>
            </div>
        </div>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header bg-success">
                    <h5>Reporte de Alquileres</h5>
                </div>
                <div class="card-body">
                    <p>Consulta reportes de alquileres y estadísticas.</p>
                    <center>
                    <a class="text-center btn btn-infobtn btn-white text-warning-emphasis w-75" href="reportes.php">
                        <i class="fa-duotone fa-solid fa-newspaper me-2"></i>Ver reportes
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>
