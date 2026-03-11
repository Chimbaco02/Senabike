<?php
session_start();
include('../../Conexion/dblogin.php');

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
    <link rel="stylesheet" href="../../css/admi.css">
    <link rel="stylesheet" href="../../css/alquiler.css">
    <link rel="icon" type="image/png" href="../../img/Logo.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.32/dist/sweetalert2.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #28a745;
            --secondary-color: #6c757d;
            --accent-color: #ffc107;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar {
            box-shadow: 0 2px 4px rgba(0,0,0,.1);
            background-color: white !important;
        }

        .navbar-brand img {
            height: 40px;
            transition: transform 0.3s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .nav-link {
            color: var(--secondary-color) !important;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: var(--primary-color) !important;
        }

        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 4px 6px rgba(0,0,0,.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 6px 12px rgba(0,0,0,.15);
        }

        .card-img-top {
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 1.5rem;
        }

        .card-title {
            color: var(--primary-color);
            font-weight: 600;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        .modal-content {
            border-radius: 15px;
            border: none;
        }

        .modal-header {
            background-color: var(--primary-color);
            color: white;
            border-radius: 15px 15px 0 0;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid #dee2e6;
            padding: 0.75rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .price-badge {
            position: absolute;
            top: 10px;
            right: 10px;
            background-color: var(--accent-color);
            color: #000;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
        }

        .availability-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: bold;
            color: white;
        }

        .available {
            background-color: var(--primary-color);
        }

        .unavailable {
            background-color: var(--secondary-color);
        }

        .bike-specs {
            margin: 1rem 0;
            padding: 0.5rem;
            background-color: #f8f9fa;
            border-radius: 10px;
        }

        .bike-spec-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .bike-spec-icon {
            margin-right: 0.5rem;
            color: var(--primary-color);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
            <a class="navbar-brand" href="../funcionario.php">
                <img src="../../img/0.png" alt="Logo Sena Bike">
            </a>    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="alquiler_bicicletas.php">Alquilar Bicicletas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="mis_bicicletas.php">Ver Bicicletas Aquiladas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="../participar_eventos1.php">Ver Ciclopaseos</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
      <a href="../../logout.php" class="logout-button btn btn-danger mt-3">Cerrar sesión</a>
      </form>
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
                        <img src="../../img/<?php echo $bicicleta['foto_bicicleta']; ?>" class="card-img-top" alt="<?php echo $bicicleta['marca']; ?>">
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
                <form action="../../Controladores/realizar_alquiler1.php" method="POST">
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
</script>

</body>
</html>