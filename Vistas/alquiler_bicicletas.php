<?php
session_start();
include('../Conexion/dblogin.php');

$usuario_id = isset($_SESSION['id']) ? $_SESSION['id'] : null;
$estrato = isset($_SESSION['estrato']) ? $_SESSION['estrato'] : 3;

$sql = "SELECT * FROM bicicletas";
$result = $conn->query($sql);

$mensaje = '';
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alquilar Bicicleta | SENA Bike</title>
    <link rel="stylesheet" href="../css/admi.css">
    <link rel="stylesheet" href="../css/alquiler.css">
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="../css/admi.css">
    <link rel="stylesheet" href="../css/alquiler-bicicleta.css">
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

<div class="container mt-5">
    <h2 class="text-center mb-4 animate__animated animate__fadeInDown">Bicicletas Disponibles</h2>

    <?php if ($mensaje): ?>
        <div class="alert alert-info text-center animate__animated animate__fadeIn"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <div class="row">
        <?php while ($bicicleta = $result->fetch_assoc()): ?>
            <div class="col-md-4 mb-4 animate__animated animate__fadeInUp">
                <div class="card">
                    <div class="position-relative">
                        <img src="../img/<?php echo $bicicleta['foto_bicicleta']; ?>" class="card-img-top" alt="<?php echo $bicicleta['marca']; ?>">
                        <span class="price-badge">
                            $<?php echo number_format($bicicleta['precio_alquiler'], 0, ',', '.'); ?>/hora
                        </span>
                        <span class="availability-badge <?php echo $bicicleta['estado'] == 'Disponible' ? 'available' : 'unavailable'; ?>">
                            <?php echo $bicicleta['estado']; ?>
                        </span>
                    </div>
                    <div class="card-body">
                        <h5 class="card-title"><?php echo $bicicleta['marca']; ?></h5>
                        <div class="bike-specs">
                            <div class="bike-spec-item">
                                <i class="bi bi-palette bike-spec-icon"></i>
                                <span>Color: <?php echo $bicicleta['color']; ?></span>
                            </div>
                        </div>
                        <?php if ($bicicleta['estado'] == 'Disponible'): ?>
                            <button class="btn btn-primary w-100" 
                                onclick="abrirModalAlquiler(<?php echo $bicicleta['id']; ?>, <?php echo $bicicleta['precio_alquiler']; ?>, <?php echo $estrato; ?>)">
                                Alquilar ahora
                            </button>
                        <?php else: ?>
                            <button class="btn btn-secondary w-100" disabled>
                                No disponible
                            </button>
                        <?php endif; ?>
                    </div>          
                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- Modal de Alquiler -->
<div class="modal fade" id="modalAlquiler" tabindex="-1" aria-labelledby="modalAlquilerLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalAlquilerLabel">Realizar Alquiler</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="../Controladores/realizar_alquiler.php" method="POST">
                    <input type="hidden" name="bicicleta_id" id="bicicleta_id">
                    <input type="hidden" name="usuario_id" value="<?php echo $usuario_id; ?>">
                    <input type="hidden" name="estrato" id="estrato_input">

                    <div class="mb-3">
                        <label for="origen_id" class="form-label">Punto de Origen</label>
                        <select class="form-select" id="origen_id" name="origen_id" required>
                            <option value="">Seleccione el punto de origen</option>
                            <?php
                            $query_ubicaciones = "SELECT * FROM ubicaciones_sena ORDER BY nombre";
                            $result_ubicaciones = mysqli_query($conn, $query_ubicaciones);
                            while ($ubicacion = mysqli_fetch_assoc($result_ubicaciones)) {
                                echo "<option value='" . $ubicacion['id'] . "'>" . $ubicacion['nombre'] . "</option>";
                            }
                            ?>
                        </select> 
                    </div>

                    <div class="mb-3">
                        <label for="destino_id" class="form-label">Punto de Destino</label>
                        <select class="form-select" id="destino_id" name="destino_id" required>
                            <option value="">Seleccione el punto de destino</option>
                            <?php
                            mysqli_data_seek($result_ubicaciones, 0);
                            while ($ubicacion = mysqli_fetch_assoc($result_ubicaciones)) {
                                echo "<option value='" . $ubicacion['id'] . "'>" . $ubicacion['nombre'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>

                    <div class="mb-3 p-3 bg-light rounded">
                        <h6 class="mb-2">Resumen del Alquiler</h6>
                        <p class="mb-1">Tarifa base por minuto: $50 COP</p>
                        <?php 
                        $descuento = ($estrato < 3) ? 10 : (($estrato <= 4) ? 5 : 0); 
                        ?>
                        <p class="mb-1">Descuento: <span class="fw-bold text-primary"><?php echo $descuento; ?>%</span></p>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Confirmar Alquiler</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
function abrirModalAlquiler(bicicletaId, estrato) {
    document.getElementById('bicicleta_id').value = bicicletaId;
    document.getElementById('estrato_input').value = estrato;

    const modal = new bootstrap.Modal(document.getElementById('modalAlquiler'));
    modal.show();
}

// Validar que el punto de origen y destino no sean iguales
document.addEventListener('DOMContentLoaded', function () {
    const origenSelect = document.getElementById('origen_id');
    const destinoSelect = document.getElementById('destino_id');
    const confirmButton = document.querySelector('button[type="submit"]');

    function validarPuntos() {
        if (origenSelect.value && destinoSelect.value && origenSelect.value === destinoSelect.value) {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'El punto de origen y el punto de destino no pueden ser el mismo.'
            });
            confirmButton.disabled = true;
        } else {
            confirmButton.disabled = false;
        }
    }

    origenSelect.addEventListener('change', validarPuntos);
    destinoSelect.addEventListener('change', validarPuntos);
});
</script>

<script>
function abrirModalAlquiler(bicicletaId, estrato) {
    document.getElementById('bicicleta_id').value = bicicletaId;
    document.getElementById('estrato_input').value = estrato;

    const modal = new bootstrap.Modal(document.getElementById('modalAlquiler'));
    modal.show();
}
</script>

</body>
</html>