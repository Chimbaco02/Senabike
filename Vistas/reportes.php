<?php
include('../Conexion/dblogin.php');

$mesActual = date('n'); 
$anioActual = date('Y'); 

$queryMensuales = "
    SELECT 
        TIMESTAMPDIFF(MINUTE, A.fecha_alquiler, A.fecha_devolucion) AS minutos_alquiler,
        A.total,
        U.estrato_socioeconomico,
        MONTH(A.fecha_alquiler) AS mes, 
        YEAR(A.fecha_alquiler) AS anio
    FROM alquileres AS A
    JOIN usuarios AS U ON A.usuario_id = U.id
    WHERE A.estado = 'Finalizado' AND 
          ((MONTH(A.fecha_alquiler) >= $mesActual AND YEAR(A.fecha_alquiler) = $anioActual) 
          OR (YEAR(A.fecha_alquiler) > $anioActual))
";
$resultMensuales = mysqli_query($conn, $queryMensuales);

$gananciasMensuales = [];

while ($row = mysqli_fetch_assoc($resultMensuales)) {
    $mes = $row['mes'];
    $anio = $row['anio'];
    $total = $row['total'];
    $estrato = $row['estrato_socioeconomico'];

    $descuento = ($estrato <= 2) ? 0.10 : (($estrato <= 4) ? 0.05 : 0);
    $ganancia = $total * (1 - $descuento);

    if (!isset($gananciasMensuales["$anio-$mes"])) {
        $gananciasMensuales["$anio-$mes"] = 0;
    }
    $gananciasMensuales["$anio-$mes"] += $ganancia;
}

foreach ($gananciasMensuales as $key => $ganancia) {
    $gananciasMensuales[$key] = number_format($ganancia, 2, ',', '.');
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="../img/Logo.png">
    <link rel="stylesheet" href="../css/admi.css">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="admi.php">
        <img src="../img/0.png" alt="Logo Sena Bike">
    </a>    
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="eventos.php">Administrar Eventos</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="bicicletas.php">Gestionar Bicicletas</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="usuarios.php">Administrar Usuario</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
      <a href="../logout.php" class="logout-button btn btn-danger mt-3">Cerrar sesión</a>
      </form>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <h1 class="text-center mb-4 text-success">Reporte de Ganancias</h1>

    <div class="row justify-content-center">
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Ganancias Actuales</h4>
                </div>
                <div class="card-body text-center">
                    <p class="display-6"><strong><?php echo $gananciasMensuales["$anioActual-$mesActual"] ?? '0'; ?> COP</strong></p>
                </div>
            </div>
        </div>
    </div>

    <div class="table-responsive mt-5">
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Mes</th>
                    <th>Ganancia (COP)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gananciasMensuales as $mesAnio => $ganancia): ?>
                    <?php
                        list($anio, $mes) = explode('-', $mesAnio);
                        $nombreMes = DateTime::createFromFormat('!m', $mes)->format('F'); 
                    ?>
                    <tr>
                        <td><?php echo "$nombreMes $anio"; ?></td>
                        <td><?php echo $ganancia; ?> COP</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
