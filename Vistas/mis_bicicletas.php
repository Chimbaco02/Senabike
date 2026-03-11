<?php
session_start();
include('../Conexion/dblogin.php');

$sql = "SELECT bicicletas.id, bicicletas.marca, bicicletas.color, alquileres.fecha_alquiler, 
               origen.nombre AS origen_nombre, destino.nombre AS destino_nombre
        FROM alquileres
        INNER JOIN bicicletas ON alquileres.bicicleta_id = bicicletas.id
        INNER JOIN ubicaciones_sena AS origen ON alquileres.origen_id = origen.id
        INNER JOIN ubicaciones_sena AS destino ON alquileres.destino_id = destino.id
        WHERE alquileres.usuario_id = ? AND alquileres.estado = 'Activo'";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['id']);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bicicletas Alquiladas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admi.css">
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../css/mis_bicicletas.css"
  </head>
<body>

<nav class="navbar navbar-expand-lg animate__animated animate__fadeIn">
    <div class="container-fluid">
        <a class="navbar-brand" href="aprendiz.php">
            <img src="../img/0.png" alt="Logo Sena Bike" class="animate__animated animate__fadeIn">
        </a>    
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="alquiler_bicicletas.php">
                        <i class="fas fa-bicycle me-2"></i>Alquilar Bicicletas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="mis_bicicletas.php">
                        <i class="fas fa-list me-2"></i>Mis Bicicletas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="participar_eventos.php">
                        <i class="fas fa-calendar-alt me-2"></i>Ciclopaseos
                    </a>
                </li>
            </ul>
            <a href="../logout.php" class="btn btn-danger">
                <i class="fas fa-sign-out-alt me-2"></i>Cerrar sesión
            </a>
        </div>
    </div>
</nav>

<div class="container animate__animated animate__fadeIn">
        <div class="page-title">
            <i class="fas fa-bicycle"></i>
            <h2>Mis Bicicletas Alquiladas</h2>
        </div>
        
        <?php if ($result->num_rows > 0): ?>
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Marca</th>
                            <th>Color</th>
                            <th>Fecha</th>
                            <th>Origen</th>
                            <th>Destino</th>
                            <th>Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td><strong>#<?php echo $row['id']; ?></strong></td>
                                <td><?php echo $row['marca']; ?></td>
                                <td>
                                    <span class="badge bg-success"><?php echo $row['color']; ?></span>
                                </td>
                                <td><?php echo date('d/m/Y H:i', strtotime($row['fecha_alquiler'])); ?></td>
                                <td><?php echo $row['origen_nombre']; ?></td>
                                <td><?php echo $row['destino_nombre']; ?></td>
                                <td>
                                    <form action="../Controladores/devolver_bicicleta.php" method="POST">
                                        <input type="hidden" name="bicicleta_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-return">
                                            <i class="fas fa-undo-alt me-1"></i> Devolver
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                No tienes bicicletas alquiladas en este momento.
            </div>
        <?php endif; ?>
    </div>
</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
