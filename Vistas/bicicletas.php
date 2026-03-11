<?php

include('../Conexion/dblogin.php');

$query = "SELECT * FROM Bicicletas";
$result = mysqli_query($conn, $query);

$query_alquiladas = "
    SELECT b.id AS bicicleta_id, b.marca, b.color, u.nombre AS usuario_nombre, u.apellido AS usuario_apellido, u.email AS usuario_email,
           a.fecha_alquiler, a.fecha_devolucion
    FROM bicicletas b
    JOIN alquileres a ON b.id = a.bicicleta_id AND a.fecha_devolucion IS NULL
    JOIN usuarios u ON a.usuario_id = u.id
    WHERE b.estado = 'Alquilada'
    ORDER BY b.id";
$result_alquiladas = mysqli_query($conn, $query_alquiladas);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bicicletas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/index.css">
    <link rel="icon" type="image/png" href="../img/Logo.png">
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
            <a class="nav-link" href="usuarios.php">Administrar Usuario</a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="reportes.php">Ver Reportes</a>
        </li>
      </ul>
      <form class="d-flex" role="search">
      <a href="../logout.php" class="logout-button btn btn-danger mt-3">Cerrar sesión</a>
      </form>
    </div>
  </div>
</nav>

<div class="container mt-5 text-center">
    <h1>Gestión de Bicicletas</h1><br>

    <!-- Tabla de bicicletas -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Marca</th>
                <th>Color</th>
                <th>Estado</th>
                <th>Precio de Alquiler</th>
                <th>Foto de la Bicicleta</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = mysqli_fetch_assoc($result)): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo $row['marca']; ?></td>
                    <td><?php echo $row['color']; ?></td>
                    <td><?php echo $row['estado']; ?></td>
                    <td><?php echo "$" . number_format($row['precio_alquiler'], 0, ',', '.'); ?></td> <!-- Formato de pesos colombianos -->
                    <td>
                        <?php if ($row['foto_bicicleta']): ?>
                            <img src="<?php echo $row['foto_bicicleta']; ?>" alt="Foto de la bicicleta" width="100">
                        <?php else: ?>
                            No disponible
                        <?php endif; ?>
                    </td>
                    <td>
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#editBikeModal<?php echo $row['id']; ?>">Editar</button>
                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteBikeModal<?php echo $row['id']; ?>">Eliminar</button>
                    </td>
                </tr>

                <!-- Modal para editar bicicleta -->
                <div class="modal fade" id="editBikeModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editBikeModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Editar Bicicleta</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../Controladores/editar_bicicleta.php" method="POST" enctype="multipart/form-data">
                                <div class="modal-body">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <div class="mb-3">
                                        <label class="form-label">Marca</label>
                                        <input type="text" class="form-control" name="marca" value="<?php echo $row['marca']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Color</label>
                                        <input type="text" class="form-control" name="color" value="<?php echo $row['color']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Estado</label>
                                        <select class="form-select" name="estado" required>
                                            <option value="Disponible" <?php if ($row['estado'] == 'Disponible') echo 'selected'; ?>>Disponible</option>
                                            <option value="Alquilada" <?php if ($row['estado'] == 'Alquilada') echo 'selected'; ?>>Alquilada</option>
                                            <option value="Mantenimiento" <?php if ($row['estado'] == 'Mantenimiento') echo 'selected'; ?>>Mantenimiento</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Precio de Alquiler</label>
                                        <input type="number" class="form-control" name="precio_alquiler" step="0.01" value="<?php echo $row['precio_alquiler']; ?>" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Foto de la Bicicleta</label>
                                        <input type="file" class="form-control" name="foto_bicicleta" accept="image/*">
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="btn btn-success">Guardar Cambios</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Modal para eliminar bicicleta -->
                <div class="modal fade" id="deleteBikeModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteBikeModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">Eliminar Bicicleta</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <form action="../Controladores/eliminar_bicicleta.php" method="POST">
                                <div class="modal-body">
                                    ¿Estás seguro de que quieres eliminar esta bicicleta?
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                    <button type="submit" class="btn btn-danger">Eliminar</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
<center>
<!-- Botón para abrir el modal -->
<button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addBikeModal">
    Agregar Bicicleta
</button>
</center>
<!-- Modal de Agregar Bicicleta -->
<div class="modal fade" id="addBikeModal" tabindex="-1" aria-labelledby="addBikeModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="../Controladores/agregar_bicicleta.php" method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="addBikeModalLabel">Agregar Bicicleta</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="marca" class="form-label">Marca</label>
                        <input type="text" class="form-control" id="marca" name="marca" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="color" class="form-label">Color</label>
                        <input type="text" class="form-control" id="color" name="color" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado" required>
                            <option value="Disponible">Disponible</option>
                            <option value="Ocupada">Ocupada</option>
                            <option value="En mantenimiento">En mantenimiento</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="precio_alquiler" class="form-label">Precio de Alquiler (COP)</label>
                        <input type="number" class="form-control" id="precio_alquiler" name="precio_alquiler" required>
                    </div>

                    <div class="mb-3">
                        <label for="foto_bicicleta" class="form-label">Foto de la Bicicleta</label>
                        <input type="file" class="form-control" id="foto_bicicleta" name="foto_bicicleta" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Agregar Bicicleta</button>
                </div>
            </form>
        </div>
    </div>
</div>


<div class="container mt-5">
    <h2>Bicicletas Alquiladas</h2><br>

    
    <div class="accordion" id="bicicletasAccordion">
        <?php while ($row = mysqli_fetch_assoc($result_alquiladas)): ?>
            <div class="accordion-item">
                <h2 class="accordion-header" id="heading-<?php echo $row['bicicleta_id']; ?>">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $row['bicicleta_id']; ?>" aria-expanded="false" aria-controls="collapse-<?php echo $row['bicicleta_id']; ?>">
                        Bicicleta ID: <?php echo $row['bicicleta_id']; ?> - <?php echo $row['marca']; ?>, <?php echo $row['color']; ?>
                    </button>
                </h2>
                <div id="collapse-<?php echo $row['bicicleta_id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?php echo $row['bicicleta_id']; ?>" data-bs-parent="#bicicletasAccordion">
                <div class="accordion-body">
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre del Usuario</th>
                <th>Apellido del Usuario</th>
                <th>Email del Usuario</th>
                <th>Fecha de Alquiler</th>
                <th>Fecha de Devolución</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td><?php echo htmlspecialchars($row['usuario_nombre']); ?></td>
                <td><?php echo htmlspecialchars($row['usuario_apellido']); ?></td>
                <td><?php echo htmlspecialchars($row['usuario_email']); ?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($row['fecha_alquiler'])); ?></td>
                <td>
                    <?php 
                    if ($row['fecha_devolucion']) {
                        echo date("d/m/Y H:i", strtotime($row['fecha_devolucion']));
                    } else {
                        echo "No devuelta";
                    }
                    ?>
                </td>
                <td>
                    <a href="seguimiento.php?id=<?php echo $row['bicicleta_id']; ?>" class="btn btn-success">
                        <i class="fas fa-map-marker-alt"></i> Seguimiento
                    </a>
                </td>
            </tr>
        </tbody>
    </table>
</div>

                </div>
            </div>
        <?php endwhile; ?>
    </div>
</div>


</body>
</html>
