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
    $nombre_usuario = $usuario['nombre'] . " " . $usuario['apellido'];
} else {
    $nombre_usuario = "Usuario";
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aprendiz Dashboard - SENA Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #6c757d;
            --accent-color: #007bff;
            --background-color: #f8f9fa;
        }

        body {
            background-color: var(--background-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem;
        }

        .navbar-brand img {
            height: 45px;
            width: auto;
            transition: transform 0.3s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .welcome-section {
            background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
            color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .card {
            border: none;
            border-radius: 15px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 2rem;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 15px rgba(0,0,0,0.1);
        }

        .card-header {
            background: var(--primary-color);
            color: white;
            border-bottom: none;
            padding: 1.5rem;
            position: relative;
        }

        .card-header h5 {
            margin: 0;
            font-size: 1.25rem;
            font-weight: 600;
        }

        .card-body {
            padding: 2rem;
            background: white;
        }

        .card-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: var(--primary-color);
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 10px;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-success {
            background-color: var(--primary-color);
            border: none;
        }

        .btn-success:hover {
            background-color: #218838;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .btn-danger {
            padding: 0.5rem 1.5rem;
        }

        .logout-button {
            border-radius: 20px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .container {
                padding: 1rem;
            }
            
            .welcome-section {
                margin: 1rem;
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="funcionario.php">
            <img src="../img/0.png" alt="Logo Sena Bike">
        </a>    
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            </ul>
            <a href="../logout.php" class="logout-button btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container py-4">
    <div class="welcome-section text-center">
        <h2 class="mb-3">¡Bienvenido Funcionario!</h2>
        <p class="lead mb-0">
            <?php echo htmlspecialchars($nombre_usuario); ?>
        </p>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-bicycle me-2"></i>Alquiler de Bicicletas</h5>
                </div>
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-bicycle"></i>
                    </div>
                    <p class="mb-4">Consulta la disponibilidad de bicicletas y realiza tu alquiler de forma rápida y sencilla.</p>
                    <a class="btn btn-white text-warning-emphasis w-75" href="funcionario/alquiler_bicicletas.php">
                        <i class="fas fa-plus-circle me-2"></i>Alquilar Bicicletas
                    </a>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-calendar-alt me-2"></i>Eventos Ciclopaseo</h5>
                </div>
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-calendar-alt"></i>
                    </div>
                    <p class="mb-4">Descubre y participa en emocionantes eventos de ciclopaseo organizados por el SENA.</p>
                    <a class="btn btn-white text-warning-emphasis w-75" href="participar_eventos1.php">
                        <i class="fas fa-calendar-plus me-2"></i>Ver Próximos Eventos
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-list-alt me-2"></i>Mis Bicicletas Alquiladas</h5>
                </div>
                <div class="card-body text-center">
                    <div class="card-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <p class="mb-4">Gestiona tus alquileres actuales y realiza devoluciones de forma sencilla.</p>
                    <a class="btn btn-white text-warning-emphasis w-75" href="funcionario/mis_bicicletas.php">
                        <i class="fas fa-clipboard-list me-2"></i>Ver Mis Alquileres
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>