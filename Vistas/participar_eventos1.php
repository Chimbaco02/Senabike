<?php
session_start();
include('../Conexion/dblogin.php');

if (isset($_SESSION['id'])) {
    $usuario_id = $_SESSION['id'];
} else {
    die("Error: Debes iniciar sesión para participar en un evento.");
}

$sql = "SELECT eventos_ciclopaseo.id, eventos_ciclopaseo.nombre_evento, eventos_ciclopaseo.descripcion, 
               eventos_ciclopaseo.fecha_evento, eventos_ciclopaseo.hora_evento, eventos_ciclopaseo.foto_evento, 
               usuarios.nombre AS nombre_organizador, eventos_ciclopaseo.ruta
        FROM eventos_ciclopaseo
        LEFT JOIN usuarios ON eventos_ciclopaseo.organizador_id = usuarios.id
        WHERE fecha_evento >= NOW()"; 
$stmt = $conn->prepare($sql);
$stmt->execute();
$result = $stmt->get_result();


if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['evento_id'])) {
    $evento_id = $_POST['evento_id'];

    // Verifica si el usuario ya está inscrito en el evento
    $sql_check = "SELECT * FROM participacion_eventos WHERE usuario_id = ? AND evento_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $usuario_id, $evento_id);
    $stmt_check->execute();
    $check_result = $stmt_check->get_result();

    if ($check_result->num_rows == 0) {
        // Inserta la participación en el evento
        $sql_insert = "INSERT INTO participacion_eventos (usuario_id, evento_id) VALUES (?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("ii", $usuario_id, $evento_id);

        if ($stmt_insert->execute()) {
            $_SESSION['mensaje'] = "Te has inscrito exitosamente en el evento.";
        } else {
            $_SESSION['mensaje'] = "Error al inscribirse en el evento.";
        }

        $stmt_insert->close();
    } else {
        $_SESSION['mensaje'] = "Ya estás inscrito en este evento.";
    }

    $stmt_check->close();
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos Ciclopaseo | SENA Bike</title>
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/admi.css">
    
    <style>
        :root {
            --primary-color: #2ecc71;
            --secondary-color: #34495e;
            --accent-color: #3498db;
            --background-color: #f9fafb;
            --text-color: #2c3e50;
        }

        body {
            background-color: var(--background-color);
            color: var(--text-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            background-color: white !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand img {
            height: 45px;
            transition: transform 0.3s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .nav-link {
            font-weight: 500;
            color: var(--secondary-color) !important;
            transition: all 0.3s ease;
            padding: 0.5rem 1rem;
            border-radius: 5px;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
            background-color: rgba(46, 204, 113, 0.1);
        }

        .container {
            padding: 2rem 1rem;
        }

        .page-title {
            color: var(--secondary-color);
            font-weight: 600;
            margin-bottom: 2rem;
            text-align: center;
            position: relative;
        }

        .page-title:after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background: var(--primary-color);
            margin: 10px auto;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            margin-bottom: 2rem;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            color: var(--secondary-color);
            font-weight: 600;
            font-size: 1.25rem;
            margin-bottom: 1rem;
        }

        .event-info {
            margin: 1rem 0;
            padding: 0.5rem;
            background-color: rgba(52, 152, 219, 0.1);
            border-radius: 10px;
        }

        .event-detail {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            color: var(--secondary-color);
        }

        .event-icon {
            margin-right: 0.5rem;
            color: var(--accent-color);
            width: 20px;
            text-align: center;
        }

        .btn-participate {
            background-color: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }

        .btn-participate:hover {
            background-color: #27ae60;
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(46, 204, 113, 0.3);
        }

        .alert {
            border-radius: 10px;
            border: none;
            padding: 1rem;
            margin-bottom: 2rem;
            animation: fadeIn 0.5s ease;
        }

        .alert-info {
            background-color: rgba(52, 152, 219, 0.2);
            color: #2980b9;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .empty-state {
            text-align: center;
            padding: 3rem;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg animate__animated animate__fadeIn">
    <div class="container-fluid">
        <a class="navbar-brand" href="funcionario.php">
            <img src="../img/0.png" alt="Logo Sena Bike" class="animate__animated animate__fadeIn">
        </a>    
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link" href="funcionario/alquiler_bicicletas.php">
                        <i class="fas fa-bicycle me-2"></i>Alquilar Bicicletas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="funcionario/mis_bicicletas.php">
                        <i class="fas fa-list me-2"></i>Mis Bicicletas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" href="participar_eventos1.php">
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

<div class="container">
    <h2 class="page-title animate__animated animate__fadeInDown">Próximos Eventos de Ciclopaseo</h2>

    <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-info text-center animate__animated animate__fadeIn">
            <i class="fas fa-info-circle me-2"></i>
            <?php echo $_SESSION['mensaje']; unset($_SESSION['mensaje']); ?>
        </div>
    <?php endif; ?>

    <div class="row">
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <div class="col-md-4 animate__animated animate__fadeInUp">
                    <div class="card">
                        <?php if (!empty($row['foto_evento'])): ?>
                            <img src="<?php echo $row['foto_evento']; ?>" class="card-img-top" alt="<?php echo htmlspecialchars($row['nombre_evento']); ?>">
                        <?php else: ?>
                            <img src="../img/default-event.jpg" class="card-img-top" alt="Imagen por defecto">
                        <?php endif; ?>
                        <div class="card-body">
                            <h5 class="card-title"><?php echo htmlspecialchars($row['nombre_evento']); ?></h5>
                            <p class="card-text"><?php echo htmlspecialchars($row['descripcion']); ?></p>
                            
                            <div class="event-info">
                                <div class="event-detail">
                                    <i class="fas fa-calendar event-icon"></i>
                                    <span><?php echo date('d/m/Y', strtotime($row['fecha_evento'])); ?></span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-clock event-icon"></i>
                                    <span><?php echo date('H:i', strtotime($row['hora_evento'])); ?> hrs</span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-user event-icon"></i>
                                    <span>Organizador: <?php echo htmlspecialchars($row['nombre_organizador']); ?></span>
                                </div>
                                <div class="event-detail">
                                    <i class="fas fa-route event-icon"></i>
                                    <span>Ruta: <?php echo htmlspecialchars($row['ruta']); ?></span>
                                </div>
                            </div>
                            
                            <button class="btn btn-participate" onclick="confirmarInscripcion(<?php echo $row['id']; ?>)">
                                <i class="fas fa-check-circle me-2"></i>Participar
                            </button>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state animate__animated animate__fadeIn">
                    <i class="fas fa-calendar-times mb-3"></i>
                    <h4>No hay eventos programados</h4>
                    <p class="text-muted">No hay eventos de ciclopaseo registrados en este momento.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
function confirmarInscripcion(eventoId) {
    Swal.fire({
        title: '¿Deseas participar en este evento?',
        text: 'Una vez inscrito, podras participar en nuestro evento.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: '<i class="fas fa-check"></i> Sí, participar',
        cancelButtonText: '<i class="fas fa-times"></i> No, cancelar',
        confirmButtonColor: '#2ecc71',
        cancelButtonColor: '#e74c3c',
        customClass: {
            popup: 'animated bounceIn'
        }
    }).then((result) => {
        if (result.isConfirmed) {
            $.post("", { evento_id: eventoId }, function(response) {
                Swal.fire({
                    title: '¡Inscripción Exitosa!',
                    text: 'Te has inscrito al evento correctamente.',
                    icon: 'success',
                    confirmButtonColor: '#2ecc71',
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    location.reload();
                });
            }).fail(function() {
                Swal.fire({
                    title: 'Error',
                    text: 'No se pudo completar la inscripción. Por favor, intenta nuevamente.',
                    icon: 'error',
                    confirmButtonColor: '#e74c3c'
                });
            });
        }
    });
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>
