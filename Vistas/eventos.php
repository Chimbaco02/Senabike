<?php
include('../Conexion/dblogin.php');


$query = "SELECT e.id, e.nombre_evento, e.descripcion, e.fecha_evento, e.hora_evento, e.ruta, e.foto_evento, u.nombre AS organizador_nombre
          FROM eventos_ciclopaseo e
          LEFT JOIN usuarios u ON e.organizador_id = u.id";
$result = mysqli_query($conn, $query);


$queryEventos = "SELECT e.id, e.nombre_evento, e.fecha_evento 
                 FROM Eventos_Ciclopaseo e 
                 ORDER BY e.fecha_evento DESC";
$resultEventos = mysqli_query($conn, $queryEventos);


$queryParticipacion = "SELECT p.evento_id, u.nombre, u.apellido, p.fecha_inscripcion 
                       FROM Participacion_Eventos p
                       INNER JOIN Usuarios u ON p.usuario_id = u.id
                       ORDER BY p.evento_id, p.fecha_inscripcion";
$resultParticipacion = mysqli_query($conn, $queryParticipacion);


$participacionPorEvento = [];
while ($row = mysqli_fetch_assoc($resultParticipacion)) {
    $participacionPorEvento[$row['evento_id']][] = $row;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eventos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="../css/usuario.css">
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
          <a class="nav-link" href="usuarios.php">Administrar Usuarios</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="bicicletas.php">Gestionar Bicicletas</a>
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

<div class="container mt-5">
        <h1 class="text-center">Participacion Eventos</h1>
        
        
        <div class="accordion" id="eventosAccordion">
            <?php while ($evento = mysqli_fetch_assoc($resultEventos)): ?>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="heading-<?php echo $evento['id']; ?>">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse-<?php echo $evento['id']; ?>" aria-expanded="false" aria-controls="collapse-<?php echo $evento['id']; ?>">
                            <?php echo htmlspecialchars($evento['nombre_evento']) . ' - ' . date("d/m/Y", strtotime($evento['fecha_evento'])); ?>
                        </button>
                    </h2>
                    <div id="collapse-<?php echo $evento['id']; ?>" class="accordion-collapse collapse" aria-labelledby="heading-<?php echo $evento['id']; ?>" data-bs-parent="#eventosAccordion">
                        <div class="accordion-body">
                            <?php if (isset($participacionPorEvento[$evento['id']])): ?>
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th>Nombre del Usuario</th>
                                            <th>Apellido del Usuario</th>
                                            <th>Fecha de Inscripción</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($participacionPorEvento[$evento['id']] as $participante): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($participante['nombre']); ?></td>
                                                <td><?php echo htmlspecialchars($participante['apellido']); ?></td>
                                                <td><?php echo date("d/m/Y", strtotime($participante['fecha_inscripcion'])); ?></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p>No hay participantes inscritos en este evento.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        </div>
    </div>


<div class="container mt-5 text-center">
    <h2>Eventos Ciclopaseo</h2><br>

    <!-- Tabla de eventos -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre del Evento</th>
                <th>Descripción</th>
                <th>Fecha del Evento</th>
                <th>Hora del Evento</th>
                <th>Ruta</th>
                <th>Organizador</th>
                <th>Foto del Evento</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <center>

<button type="button" class="btn btn-success mb-3 text-center" data-bs-toggle="modal" data-bs-target="#addEventModal">
        Agregar Evento
    </button>
</center>

        <tbody>
    <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo $row['nombre_evento']; ?></td>
            <td><?php echo $row['descripcion']; ?></td>
            <td><?php echo $row['fecha_evento']; ?></td>
            <td><?php echo $row['hora_evento']; ?></td>
            <td><?php echo $row['ruta']; ?></td>
            <td><?php echo $row['organizador_nombre']; ?></td>
            <td>
                <?php if ($row['foto_evento']): ?>
                    <img src="<?php echo $row['foto_evento']; ?>" alt="Foto del evento" width="100">
                <?php else: ?>
                    No disponible
                <?php endif; ?>
            </td>
            <td>
                
                <button type="button" class="btn btn-success mr-2" data-bs-toggle="modal" data-bs-target="#editEventModal<?php echo $row['id']; ?>">
                    Editar
                </button>

                
                <button type="button" class="btn btn-danger mt-2" data-bs-toggle="modal" data-bs-target="#deleteEventModal<?php echo $row['id']; ?>">
                    Eliminar
                </button>
            </td>
        </tr>

        <!-- Modal para editar evento -->
        <div class="modal fade" id="editEventModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="editEventModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="editEventModalLabel<?php echo $row['id']; ?>">Editar Evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="../Controladores/editar_evento.php" method="POST" enctype="multipart/form-data">
                        <div class="modal-body">
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                            <div class="mb-3">
                                <label for="nombre_evento" class="form-label">Nombre del Evento</label>
                                <input type="text" class="form-control" name="nombre_evento" value="<?php echo $row['nombre_evento']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="descripcion" class="form-label">Descripción</label>
                                <textarea class="form-control" name="descripcion" required><?php echo $row['descripcion']; ?></textarea>
                            </div>
                            <div class="mb-3">
                                <label for="fecha_evento" class="form-label">Fecha del Evento</label>
                                <input type="date" class="form-control" id="edit_fecha_evento" name="fecha_evento" value="<?php echo date('Y-m-d', strtotime($row['fecha_evento'])); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="hora_evento" class="form-label">Hora del Evento</label>
                                <input type="time" class="form-control" name="hora_evento" value="<?php echo date('H:i', strtotime($row['hora_evento'])); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="ruta" class="form-label">Ruta</label>
                                <input type="text" class="form-control" name="ruta" value="<?php echo $row['ruta']; ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="foto_evento" class="form-label">Foto del Evento</label>
                                <input type="file" class="form-control" name="foto_evento" accept="image/*">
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

        <!-- Modal para eliminar evento -->
        <div class="modal fade" id="deleteEventModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteEventModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="deleteEventModalLabel<?php echo $row['id']; ?>">Eliminar Evento</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <form action="../Controladores/eliminar_evento.php" method="POST">
                        <div class="modal-body">
                            <p>¿Está seguro de que desea eliminar el evento <strong><?php echo $row['nombre_evento']; ?></strong>?</p>
                            <input type="hidden" name="id" value="<?php echo $row['id']; ?>"> 
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endwhile; ?>
</tbody>
</div><br>

<!-- Modal para agregar evento -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">Agregar Evento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="../Controladores/agregar_evento.php" method="POST" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre_evento" class="form-label">Nombre del Evento</label>
                        <input type="text" class="form-control" id="nombre_evento" name="nombre_evento" required>
                    </div>
                    <div class="mb-3">
                        <label for="descripcion" class="form-label">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="fecha_evento" class="form-label">Fecha del Evento</label>
                        <input type="date" class="form-control" id="fecha_evento" name="fecha_evento" required>
                    </div>
                    <div class="mb-3">
                        <label for="hora_evento" class="form-label">Hora del Evento</label>
                        <input type="time" class="form-control" id="hora_evento" name="hora_evento" required>
                    </div>
                    <div class="mb-3">
                        <label for="ruta" class="form-label">Ruta</label>
                        <input type="text" class="form-control" id="ruta" name="ruta" required>
                    </div>
                    <div class="mb-3">
                        <label for="organizador_id" class="form-label">Organizador</label>
                        <select class="form-select" id="organizador_id" name="organizador_id" required>
                            <option value="" disabled selected>Seleccione un organizador</option>
                            <?php
                            include '../conexion.php';
                            $query = "SELECT id, CONCAT(nombre, ' ', apellido) AS nombre_completo FROM Usuarios";
                            $result = mysqli_query($conn, $query);
                            while ($row = mysqli_fetch_assoc($result)) {
                                echo "<option value='" . $row['id'] . "'>" . $row['nombre_completo'] . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="foto_evento" class="form-label">Foto del Evento</label>
                        <input type="file" class="form-control" id="foto_evento" name="foto_evento" accept="image/*">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                    <button type="submit" class="btn btn-success">Guardar Evento</button>
                </div>
            </form>
        </div>
    </div>
</div>


</body>
</html>
