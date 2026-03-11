<?php
include('../Conexion/dblogin.php');

if (isset($_GET['id'])) {
    $bicicleta_id = $_GET['id'];
    
    // Obtener información del alquiler con ubicaciones
    $query = "
        SELECT 
            b.id AS bicicleta_id, 
            b.marca,
            u.nombre AS usuario_nombre,
            u.apellido AS usuario_apellido,
            a.fecha_alquiler,
            a.ruta_actual,
            orig.latitud AS origen_lat,
            orig.longitud AS origen_lng,
            orig.nombre AS origen_nombre,
            dest.latitud AS destino_lat,
            dest.longitud AS destino_lng,
            dest.nombre AS destino_nombre
        FROM bicicletas b
        JOIN alquileres a ON b.id = a.bicicleta_id
        JOIN usuarios u ON a.usuario_id = u.id
        JOIN ubicaciones_sena orig ON a.origen_id = orig.id
        JOIN ubicaciones_sena dest ON a.destino_id = dest.id
        WHERE b.id = ? AND a.fecha_devolucion IS NULL
    ";
    
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, "i", $bicicleta_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $alquiler = mysqli_fetch_assoc($result);
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguimiento de Bicicleta | SENA Bike</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="../css/admi.css">
    <link rel="icon" type="image/png" href="../img/Logo.png">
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
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            background-color: white !important;
        }

        .navbar-brand img {
            transition: transform 0.3s ease;
        }

        .navbar-brand img:hover {
            transform: scale(1.05);
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .btn-danger:hover {
            background-color: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        #map {
            height: 600px;
            width: 100%;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            margin-bottom: 2rem;
            border: 2px solid #fff;
        }

        .tracking-info {
            background-color: white;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        }

        .tracking-info h2 {
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            font-weight: 600;
            position: relative;
            padding-bottom: 10px;
        }

        .tracking-info h2::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 50px;
            height: 3px;
            background-color: var(--accent-color);
        }

        .tracking-info h4 {
            color: var(--secondary-color);
            font-size: 1.2rem;
            margin-bottom: 1rem;
            font-weight: 600;
        }

        .info-card {
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1rem;
            transition: transform 0.3s ease;
        }

        .info-card:hover {
            transform: translateY(-5px);
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 0.8rem;
        }

        .info-item i {
            margin-right: 10px;
            color: var(--primary-color);
            width: 20px;
        }

        .info-label {
            font-weight: 600;
            color: var(--secondary-color);
            margin-right: 8px;
        }

        .info-value {
            color: #333;
        }

        @media (max-width: 768px) {
            .tracking-info {
                padding: 1rem;
            }
            
            #map {
                height: 400px;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-body-tertiary">
        <div class="container-fluid">
            <a class="navbar-brand" href="admi.php">
                <img src="../img/0.png" alt="Logo Sena Bike" width="100">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0"></ul>
                <form class="d-flex" role="search">
                    <a href="bicicletas.php" class="btn btn-danger">
                        <i class="fas fa-times-circle me-2"></i>Cerrar
                    </a>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="tracking-info">
            <h2><i class="fas fa-bicycle me-2"></i>Seguimiento de Bicicleta</h2>
            <?php if (isset($alquiler)): ?>
                <div class="row">
                    <div class="col-md-6">
                        <div class="info-card">
                            <h4><i class="fas fa-info-circle me-2"></i>Información del Alquiler</h4>
                            <div class="info-item">
                                <i class="fas fa-bicycle"></i>
                                <span class="info-label">Bicicleta:</span>
                                <span class="info-value"><?php echo $alquiler['marca']; ?> (ID: <?php echo $alquiler['bicicleta_id']; ?>)</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-user"></i>
                                <span class="info-label">Usuario:</span>
                                <span class="info-value"><?php echo $alquiler['usuario_nombre'] . ' ' . $alquiler['usuario_apellido']; ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar-alt"></i>
                                <span class="info-label">Fecha:</span>
                                <span class="info-value"><?php echo date("d/m/Y H:i", strtotime($alquiler['fecha_alquiler'])); ?></span>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-card">
                            <h4><i class="fas fa-route me-2"></i>Información de Ruta</h4>
                            <div class="info-item">
                                <i class="fas fa-map-marker-alt"></i>
                                <span class="info-label">Origen:</span>
                                <span class="info-value"><?php echo $alquiler['origen_nombre']; ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-flag-checkered"></i>
                                <span class="info-label">Destino:</span>
                                <span class="info-value"><?php echo $alquiler['destino_nombre']; ?></span>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div id="map"></div>
    </div>

    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>
    <script>
        <?php if (isset($alquiler)): ?>
        
        const origen = [<?php echo $alquiler['origen_lat']; ?>, <?php echo $alquiler['origen_lng']; ?>];
        const destino = [<?php echo $alquiler['destino_lat']; ?>, <?php echo $alquiler['destino_lng']; ?>];

        const map = L.map('map').setView(origen, 15);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors'
        }).addTo(map);

        const bikeIcon = L.icon({
            iconUrl: '../img/bike.png',
            iconSize: [32, 32],
            iconAnchor: [16, 32]
        });

        const originMarker = L.marker(origen, { icon: bikeIcon })
            .addTo(map)
            .bindPopup('Origen: <?php echo $alquiler['origen_nombre']; ?>');

        const destMarker = L.marker(destino)
            .addTo(map)
            .bindPopup('Destino: <?php echo $alquiler['destino_nombre']; ?>');

        const routeControl = L.Routing.control({
            waypoints: [
                L.latLng(origen),
                L.latLng(destino)
            ],
            routeWhileDragging: false,
            show: false
        }).addTo(map);

        routeControl.on('routesfound', function(e) {
            const route = e.routes[0].coordinates;
            let currentIndex = 0;

            function simulateRoute() {
                originMarker.setLatLng(route[currentIndex]);
                currentIndex++;
                if (currentIndex < route.length) {
                    // incrementa cada dos segundos 
                    setTimeout(simulateRoute, 2000);
                }
            }

            // Iniciar la simulación del recorrido
            simulateRoute();

            //setInterval(simulateRoute, 10000);

        });
        <?php endif; ?>
    </script>

</body>
</html>