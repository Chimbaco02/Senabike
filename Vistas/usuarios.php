<?php
include('../Conexion/dblogin.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Agregar Usuario
    if (isset($_POST['agregar_usuario'])) {
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $estrato_socioeconomico = $_POST['estrato_socioeconomico'];
        $telefono = $_POST['telefono'];
        $cargo = $_POST['cargo'];
        $rol_id = 1;    

        $foto = $_FILES['foto_verificacion'];
        $foto_path = '../uploads/' . basename($foto['name']);
        if (move_uploaded_file($foto['tmp_name'], $foto_path)) {
            $sql = "INSERT INTO Usuarios (nombre, apellido, email, password, telefono, cargo, rol_id, estrato_socioeconomico, foto_verificacion) 
                    VALUES ('$nombre', '$apellido', '$email', '$password', '$telefono', '$cargo', '$rol_id', '$estrato_socioeconomico', '$foto_path')";
            $resultado = mysqli_query($conn, $sql);

            if ($resultado) {
                echo "<script>alert('Funcionario agregado correctamente'); location.href = 'usuarios.php';</script>";
            } else {
                echo "<script>alert('Error al agregar funcionario'); location.href = 'usuarios.php';</script>";
            }
        } else {
            echo "<script>alert('Error al subir la foto de verificación'); location.href = 'usuarios.php';</script>";
        }
    }

    // Editar Usuario
    if (isset($_POST['editar_usuario'])) {
        $id = $_POST['id'];
        $nombre = $_POST['nombre'];
        $apellido = $_POST['apellido'];
        $email = $_POST['email'];
        $telefono = $_POST['telefono'];
        $estrato_socioeconomico = $_POST['estrato_socioeconomico'];
        $rol_id = $_POST['rol_id'];
    
      
        if (!empty($_FILES['foto_verificacion']['name'])) {
            $foto = $_FILES['foto_verificacion'];
            $foto_path = '../uploads/' . basename($foto['name']);
            
            // Mover la nueva foto al directorio y actualizar la base de datos
            if (move_uploaded_file($foto['tmp_name'], $foto_path)) {
                $sql = "UPDATE usuarios SET 
                        nombre='$nombre', apellido='$apellido', email='$email', telefono='$telefono', 
                        rol_id='$rol_id', estrato_socioeconomico='$estrato_socioeconomico', 
                        foto_verificacion='$foto_path' 
                        WHERE id='$id'";
            } else {
                echo "<script>alert('Error al subir la nueva foto'); location.href = 'usuarios.php';</script>";
                exit();
            }
        } else {
    
            $sql = "UPDATE usuarios SET 
                    nombre='$nombre', apellido='$apellido', email='$email', telefono='$telefono', 
                    rol_id='$rol_id', estrato_socioeconomico='$estrato_socioeconomico' 
                    WHERE id='$id'";
        }
    
        $resultado = mysqli_query($conn, $sql);
    
        if ($resultado) {
            echo "<script>alert('Usuario actualizado correctamente'); location.href = 'usuarios.php';</script>";
        } else {
            echo "<script>alert('Error al actualizar usuario'); location.href = 'usuarios.php';</script>";
        }
    }

    // Eliminar Usuario
    if (isset($_POST['eliminar_usuario'])) {
        $id = $_POST['id'];

        $sql_select = "SELECT foto_verificacion FROM Usuarios WHERE id='$id'";
        $result_select = mysqli_query($conn, $sql_select);
        $row = mysqli_fetch_assoc($result_select);
        $foto_path = $row['foto_verificacion'];

    
        if (file_exists($foto_path)) {
            unlink($foto_path);  
        }

        // Eliminar el usuario de la base de datos
        $sql_delete = "DELETE FROM Usuarios WHERE id='$id'";
        $resultado_delete = mysqli_query($conn, $sql_delete);

        if ($resultado_delete) {
            echo "<script>alert('Usuario eliminado correctamente'); location.href = 'usuarios.php';</script>";
        } else {
            echo "<script>alert('Error al eliminar usuario'); location.href = 'usuarios.php';</script>";
        }
    }
}

// Consulta para obtener solo aprendices
$sql_aprendices = "SELECT u.*, r.nombre as rol_nombre FROM Usuarios u 
                   JOIN Roles r ON u.rol_id = r.id 
                   WHERE r.nombre = 'Aprendiz'";
$result_aprendices = mysqli_query($conn, $sql_aprendices);

// Consulta para obtener solo funcionarios
$sql_funcionarios = "SELECT u.*, r.nombre as rol_nombre FROM Usuarios u 
                     JOIN Roles r ON u.rol_id = r.id 
                     WHERE r.nombre = 'Funcionario'";
$result_funcionarios = mysqli_query($conn, $sql_funcionarios);

$roles = mysqli_query($conn, "SELECT * FROM Roles WHERE nombre IN ('Aprendiz', 'Funcionario')");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="../css/admi.css">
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
<h3 class="mt-5 text-center">Lista de Aprendices</h3>
<table class="table table-bordered mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Apellido</th>
            <th>Email</th>
            <th>Teléfono</th>
            <th>Estrato Socioeconómico</th>
            <th>Foto de Verificación</th>
            <th>Ficha</th>
            <th>Programa</th>
            <th>Rol</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = mysqli_fetch_assoc($result_aprendices)): ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['nombre'] ?></td>
                <td><?= $row['apellido'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['telefono'] ?></td>
                <td><?= $row['estrato_socioeconomico'] ?></td>
                <td><img src="<?= $row['foto_verificacion'] ?>" alt="Foto de Verificación" width="100"></td>
                <td><?= $row['ficha'] ?></td>
                <td><?= $row['programa'] ?></td>
                <td><?= $row['rol_nombre'] ?></td>
                <td>
                    <!-- Botón para abrir el modal -->
                    <button class="btn btn-success btn-sm mr-2" data-bs-toggle="modal" data-bs-target="#editarModal<?= $row['id'] ?>">Editar</button>

                    <!-- Modal para editar aprendiz -->
                    <div class="modal fade" id="editarModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editarModalLabel<?= $row['id'] ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="editarModalLabel<?= $row['id'] ?>">Editar Usuario</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <form method="POST" enctype="multipart/form-data">
                                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                        <div class="mb-3">
                                            <label for="nombre" class="form-label">Nombre</label>
                                            <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $row['nombre'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="apellido" class="form-label">Apellido</label>
                                            <input type="text" class="form-control" id="apellido" name="apellido" value="<?= $row['apellido'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="email" class="form-control" id="email" name="email" value="<?= $row['email'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="telefono" class="form-label">Teléfono</label>
                                            <input type="text" class="form-control" id="telefono" name="telefono" value="<?= $row['telefono'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="estrato_socioeconomico" class="form-label">Estrato Socioeconómico</label>
                                            <input type="number" class="form-control" id="estrato_socioeconomico" name="estrato_socioeconomico" value="<?= $row['estrato_socioeconomico'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="ficha" class="form-label">Ficha</label>
                                            <input type="text" class="form-control" id="ficha" name="ficha" value="<?= $row['ficha'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="programa" class="form-label">Programa</label>
                                            <input type="text" class="form-control" id="programa" name="programa" value="<?= $row['programa'] ?>" required>
                                        </div>
                                        <div class="mb-3">
                                            <label for="rol_id" class="form-label">Rol</label>
                                            <select class="form-control" id="rol_id" name="rol_id" required>
                                                <option value="1" <?= $row['rol_id'] == 1 ? 'selected' : '' ?>>Funcionario</option>
                                                <option value="2" <?= $row['rol_id'] == 2 ? 'selected' : '' ?>>Aprendiz</option>
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="foto_verificacion" class="form-label">Foto de Verificación</label>
                                            <input type="file" class="form-control" id="foto_verificacion" name="foto_verificacion">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                            <button type="submit" name="editar_usuario" class="btn btn-success">Guardar cambios</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Modal para eliminar aprendiz -->
                    <div class="modal fade" id="deleteEventModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteEventModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteEventModalLabel<?php echo $row['id']; ?>">Eliminar Evento</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="../Controladores/eliminar_usuario.php" method="POST">
                                    <div class="modal-body">
                                        <p>¿Está seguro de que desea eliminar el usuario <strong><?php echo $row['nombre']; ?></strong>?</p>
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

                    <!-- Botón para activar el modal -->
                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="button" class="btn btn-danger btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#deleteEventModal<?php echo $row['id']; ?>">Eliminar</button>
                    </form>

                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>


    <h3 class="mt-5 text-center">Lista de Funcionarios</h3>
    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Email</th>
                <th>Teléfono</th>
                <th>Estrato Socioeconómico</th>
                <th>Foto de Verificación</th>
                <th>Cargo</th>
                <th>Rol</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while($row = mysqli_fetch_assoc($result_funcionarios)): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= $row['nombre'] ?></td>
                    <td><?= $row['apellido'] ?></td>
                    <td><?= $row['email'] ?></td>
                    <td><?= $row['telefono'] ?></td>
                    <td><?= $row['estrato_socioeconomico'] ?></td>
                    <td><img src="<?= $row['foto_verificacion'] ?>" alt="Foto de Verificación" width="100"></td>
                    <td><?= $row['cargo'] ?></td>
                    <td><?= $row['rol_nombre'] ?></td>
                    <td>
                        <!-- Botón para abrir el modal funcionario -->
                        <button class="btn btn-success btn-sm mr-2" data-bs-toggle="modal" data-bs-target="#editarModal<?= $row['id'] ?>">Editar</button>

                        <!-- Modal para editar funcionario -->
                        <div class="modal fade" id="editarModal<?= $row['id'] ?>" tabindex="-1" aria-labelledby="editarModalLabel<?= $row['id'] ?>" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="editarModalLabel<?= $row['id'] ?>">Editar Usuario</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body">
                                        <form method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?= $row['id'] ?>">
                                            <div class="mb-3">
                                                <label for="nombre" class="form-label">Nombre</label>
                                                <input type="text" class="form-control" id="nombre" name="nombre" value="<?= $row['nombre'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="apellido" class="form-label">Apellido</label>
                                                <input type="text" class="form-control" id="apellido" name="apellido" value="<?= $row['apellido'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="email" class="form-label">Email</label>
                                                <input type="email" class="form-control" id="email" name="email" value="<?= $row['email'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="telefono" class="form-label">Teléfono</label>
                                                <input type="text" class="form-control" id="telefono" name="telefono" value="<?= $row['telefono'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="estrato_socioeconomico" class="form-label">Estrato Socioeconómico</label>
                                                <input type="number" class="form-control" id="estrato_socioeconomico" name="estrato_socioeconomico" value="<?= $row['estrato_socioeconomico'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="cargo" class="form-label">Cargo</label>
                                                <input type="text" class="form-control" id="cargo" name="cargo" value="<?= $row['cargo'] ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label for="rol_id" class="form-label">Rol</label>
                                                <select class="form-control" id="rol_id" name="rol_id" required>
                                                    <option value="1" <?= $row['rol_id'] == 1 ? 'selected' : '' ?>>Funcionario</option>
                                                    <option value="2" <?= $row['rol_id'] == 2 ? 'selected' : '' ?>>Aprendiz</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label for="foto_verificacion" class="form-label">Foto de Verificación</label>
                                                <input type="file" class="form-control" id="foto_verificacion" name="foto_verificacion">
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                                <button type="submit" name="editar_usuario" class="btn btn-success">Guardar cambios</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Modal para eliminar funcinario -->
                    <div class="modal fade" id="deleteEventModal<?php echo $row['id']; ?>" tabindex="-1" aria-labelledby="deleteEventModalLabel<?php echo $row['id']; ?>" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="deleteEventModalLabel<?php echo $row['id']; ?>">Eliminar Evento</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <form action="../Controladores/eliminar_funcionario.php" method="POST">
                                    <div class="modal-body">
                                        <p>¿Está seguro de que desea eliminar el usuario <strong><?php echo $row['nombre']; ?></strong>?</p>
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

                    <!-- Botón para activar el modal -->
                    <form method="POST" style="display:inline-block;">
                        <input type="hidden" name="id" value="<?= $row['id'] ?>">
                        <button type="button" class="btn btn-danger btn-sm mt-2" data-bs-toggle="modal" data-bs-target="#deleteEventModal<?php echo $row['id']; ?>">Eliminar</button>
                    </form>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>
</div>
    <center>
        <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#agregarModal">Agregar Funcionario</button>
        </center>
    </div>
<div class="modal fade" id="agregarModal" tabindex="-1" aria-labelledby="agregarModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title" id="agregarModalLabel">Agregar Funcionario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" name="nombre" required>
                    </div>
                    <div class="mb-3">
                        <label for="apellido" class="form-label">Apellido</label>
                        <input type="text" class="form-control" name="apellido" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" class="form-control" name="telefono" require>
                    </div>
                    <div>
                        <label for="cargo" class="form-label">Cargo</label>
                        <input type="text" class="form-control" name="cargo" required><br>
                    </div>
                    <div class="mb-3">
                        <label for="estrato_socioeconomico" class="form-label">Estrato Socioeconómico</label>
                        <select class="form-select with-icon" id="estrato_socioeconomico" name="estrato_socioeconomico" required>
                                        <option value="" disabled selected>Selecciona tu estrato socioeconómico</option>
                                        <option value="1">Estrato 1</option>
                                        <option value="2">Estrato 2</option>
                                        <option value="3">Estrato 3</option>
                                        <option value="4">Estrato 4</option>
                                        <option value="5">Estrato 5</option>
                                        <option value="6">Estrato 6</option>
                                    </select>
                    </div>
                    <div class="mb-3">
                        <label for="foto_verificacion" class="form-label">Foto de Verificación</label>
                        <input type="file" class="form-control" name="foto_verificacion" accept="image/*" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" name="agregar_usuario" class="btn btn-success">Agregar Funcionario</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
