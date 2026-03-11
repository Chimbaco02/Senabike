<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SENA Bike | Sistema de Gestión de Bicicletas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="img/Logo.png">
    <link rel="stylesheet" href="css/index-principal.css">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand" href="#">
                <img src="img/0.png" alt="Logo Sena Bike">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">
                            <i class="fas fa-user me-2"></i>Acceder
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Carousel -->
    <div id="mainCarousel" class="carousel slide" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#mainCarousel" data-bs-slide-to="2"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="img/portada.png" class="d-block w-100" alt="Bicicleta en alquiler">
                <div class="carousel-caption">
                    <h5>Alquila tu Bicicleta</h5>
                    <p>Disfruta de la mejor experiencia al aire libre con nuestra flota de bicicletas de alta calidad.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/98.jpg" class="d-block w-100" alt="Evento ciclopaseo">
                <div class="carousel-caption">
                    <h5>Eventos de Ciclopaseo</h5>
                    <p>Únete a nuestra comunidad y participa en emocionantes aventuras en dos ruedas.</p>
                </div>
            </div>
            <div class="carousel-item">
                <img src="img/91.jpg" class="d-block w-100" alt="Mantenimiento de bicicletas">
                <div class="carousel-caption">
                    <h5>Mantenimiento Profesional</h5>
                    <p>Nuestro equipo técnico garantiza el perfecto estado de todas nuestras bicicletas.</p>
                </div>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#mainCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#mainCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon"></span>
        </button>
    </div>

    <!-- Welcome Section -->
    <section class="feature-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <h2 class="section-title text-center">Bienvenido a SENA Bike</h2>
                    <p class="lead text-muted">
                        Descubre una nueva forma de moverte por la ciudad con nuestro sistema inteligente de gestión de bicicletas.
                    </p>
                    <ul class="feature-list">
                        <li><i class="fas fa-check-circle"></i> Registro rápido y seguro para toda la comunidad SENA</li>
                        <li><i class="fas fa-check-circle"></i> Sistema de alquiler flexible y conveniente</li>
                        <li><i class="fas fa-check-circle"></i> Eventos exclusivos de ciclopaseo</li>
                        <li><i class="fas fa-check-circle"></i> Mantenimiento preventivo regular</li>
                    </ul>
                    <div class="text-center">
                        <a href="registro.php" class="btn btn-success">
                            <i class="fas fa-user-plus me-2"></i>¡Únete Ahora!
                        </a>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="img/13.jpg" class="img-fluid feature-image" alt="Ciclismo SENA">
                </div>
            </div>
        </div>
    </section>

    <!-- Info Section -->
    <section class="info-section">
        <div class="container">
            <div class="row">
                <div class="col-md-6">
                    <div class="info-card">
                        <h4><i class="fas fa-user-check me-2"></i>¿Ya estás registrado?</h4>
                        <p>
                            Accede a tu cuenta desde el botón superior derecho según tu rol y disfruta de todos nuestros servicios.
                        </p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card">
                        <h4><i class="fa-duotone fa-solid fa-book me-2"></i>Estrato Socieconomico</h4>
                        <p>
                            Tenemos los mejores descuentos para cuidar tu bolsillo y puedas disfrutar de un excelente ciclopaseo o un transporte seguro en tu día a día.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
<footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p class="mb-0">© 2024 SENA Bike - Desarrollado por Andres Chimbaco.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/?locale=es_LA"><i class="fab fa-facebook"></i></a>
                    <a href="https://x.com/?lang=es"><i class="fab fa-twitter"></i></a>
                    <a href="https://www.instagram.com/"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>