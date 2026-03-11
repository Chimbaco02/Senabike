<?php
include 'Conexion/dblogin.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nombre = $_POST['nombre'];
    $apellido = $_POST['apellido'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT); 
    $telefono = $_POST['telefono'];
    $rol_id = 2; 
    $estrato = $_POST['estrato'];
    $ficha = $_POST['ficha'];
    $programa = $_POST['programa'];
    $foto = $_FILES['foto_verificacion'];

    $checkEmailQuery = "SELECT email FROM Usuarios WHERE email = ?";
    $stmt = $conn->prepare($checkEmailQuery);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('El correo electrónico ya está registrado. Por favor, utiliza otro.');</script>";
    } else {
        $foto = $_FILES['foto_verificacion'];
        $foto_path = 'uploads/' . basename($foto['name']);
        if (move_uploaded_file($foto['tmp_name'], $foto_path)) {
            $foto_path = "../".$foto_path;
            $sql = "INSERT INTO Usuarios (nombre, apellido, email, password, telefono, rol_id, estrato_socioeconomico, ficha, programa, foto_verificacion) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssiisss", $nombre, $apellido, $email, $password, $telefono, $rol_id, $estrato, $ficha, $programa, $foto_path);

            if ($stmt->execute()) {
                echo "<script>alert('Registro exitoso.'); window.location.href='index.php';</script>";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }
            $stmt->close();
        } else {
            echo "<script>alert('Error al subir la foto de verificación.');</script>";
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro - SENA BIKE</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" href="img/Logo.png">
    <style>
        :root {
            --primary-color: #28a745;
            --hover-color: #218838;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }

        .card {
            border-radius: 15px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .card-title {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 30px;
            position: relative;
            padding-bottom: 15px;
        }

        .card-title::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 50px;
            height: 3px;
            background-color: var(--primary-color);
            border-radius: 2px;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 12px;
            border: 1px solid #ced4da;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.2);
            border-color: var(--primary-color);
        }

        .btn-success {
            background-color: var(--primary-color);
            border: none;
            padding: 12px;
            font-weight: 500;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-success:hover {
            background-color: var(--hover-color);
            transform: translateY(-2px);
        }

        .form-floating {
            margin-bottom: 1rem;
        }

        .back-link {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .back-link:hover {
            color: var(--hover-color);
        }

        .input-group-text {
            background-color: transparent;
            border-right: none;
        }

        .form-control.with-icon {
            border-left: none;
        }

        .file-upload {
            position: relative;
            overflow: hidden;
        }

        .file-upload input[type=file] {
            font-size: 100px;
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
        }

        .file-upload-container {
            background: #f8f9fa;
            border: 2px dashed #28a745;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            margin-bottom: 20px;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .file-upload-container:hover {
            background: #e9ecef;
            border-color: #218838;
        }

        .file-upload-container.dragover {
            background: #e8f5e9;
            border-color: #1b7e1b;
        }

        .file-upload-icon {
            font-size: 48px;
            color: #28a745;
            margin-bottom: 10px;
        }

        .file-upload-text {
            color: #6c757d;
            margin-bottom: 10px;
        }

        .file-upload-input {
            display: none;
        }

        .file-preview {
            display: none;
            margin-top: 15px;
        }

        .file-preview img {
            max-width: 200px;
            max-height: 200px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .file-name {
            margin-top: 10px;
            font-size: 0.9em;
            color: #495057;
        }

        .file-actions {
            margin-top: 10px;
        }

        .btn-remove-file {
            color: #dc3545;
            background: none;
            border: none;
            padding: 5px 10px;
            cursor: pointer;
            font-size: 0.9em;
            transition: color 0.3s ease;
        }

        .btn-remove-file:hover {
            color: #c82333;
        }

        .upload-requirements {
            font-size: 0.8em;
            color: #6c757d;
            margin-top: 10px;
            padding: 10px;
            background: #f8f9fa;
            border-radius: 5px;
        }

        .upload-requirements ul {
            margin: 0;
            padding-left: 20px;
        }

        .file-upload-progress {
            display: none;
            margin-top: 10px;
        }

        .progress {
            height: 5px;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <h3 class="card-title text-center">Crea Tu Cuenta</h3>
                        <form action="registro.php" method="POST" enctype="multipart/form-data">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control with-icon" id="nombre" name="nombre" placeholder="Nombre" required>
                                    </div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <div class="input-group">
                                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        <input type="text" class="form-control with-icon" id="apellido" name="apellido" placeholder="Apellido" required>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control with-icon" id="email" name="email" placeholder="Correo Electrónico" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control with-icon" id="password" name="password" placeholder="Contraseña" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                    <input type="tel" class="form-control with-icon" id="telefono" name="telefono" placeholder="Teléfono">
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                    <input type="text" class="form-control with-icon" id="ficha" name="ficha" placeholder="Ficha" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-book"></i></span>
                                    <input type="text" class="form-control with-icon" id="programa" name="programa" placeholder="Programa" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                                    <select class="form-select with-icon" id="estrato" name="estrato" required>
                                        <option value="" disabled selected>Selecciona tu estrato socioeconómico</option>
                                        <option value="1">Estrato 1</option>
                                        <option value="2">Estrato 2</option>
                                        <option value="3">Estrato 3</option>
                                        <option value="4">Estrato 4</option>
                                        <option value="5">Estrato 5</option>
                                        <option value="6">Estrato 6</option>
                                    </select>
                                </div> 
                            </div>

                            <div class="mb-4">
                                <label class="form-label">Foto de Verificación del Estrato</label>
                                <div class="file-upload-container" id="dropZone">
                                    <input type="file" class="file-upload-input" id="foto_verificacion" name="foto_verificacion" accept="image/*" required>
                                    <div class="upload-default-state">
                                        <i class="fas fa-cloud-upload-alt file-upload-icon"></i>
                                        <p class="file-upload-text">Arrastra y suelta tu imagen aquí<br>o haz clic para seleccionar</p>
                                        <p class="file-upload-text small">Formatos aceptados: JPG, PNG, GIF</p>
                                    </div>
                                    <div class="file-preview">
                                        <img id="imagePreview" src="#" alt="Vista previa">
                                        <div class="file-name" id="fileName"></div>
                                        <div class="file-actions">
                                            <button type="button" class="btn-remove-file" id="removeFile">
                                                <i class="fas fa-trash-alt"></i> Eliminar
                                            </button>
                                        </div>
                                    </div>
                                    <div class="file-upload-progress">
                                        <div class="progress">
                                            <div class="progress-bar bg-success" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        <small class="text-muted">Subiendo imagen...</small>
                                    </div>
                                </div>
                                <div class="upload-requirements">
                                    <p class="mb-1"><strong>Requisitos de la imagen:</strong></p>
                                    <ul>
                                        <li>Tamaño máximo: 5MB</li>
                                        <li>Formato: JPG, PNG o GIF</li>
                                        <li>La imagen debe ser clara y legible</li>
                                        <li>Debe mostrar claramente tu estrato socioeconómico</li>
                                    </ul>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-success w-100 mb-3">
                                <i class="fas fa-user-plus me-2"></i>Crear Cuenta
                            </button>

                            <div class="text-center">
                                <a href="index.php" class="back-link">
                                    <i class="fas fa-arrow-left me-2"></i>Volver al Inicio
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const dropZone = document.getElementById('dropZone');
            const fileInput = document.getElementById('foto_verificacion');
            const imagePreview = document.getElementById('imagePreview');
            const fileName = document.getElementById('fileName');
            const removeFileBtn = document.getElementById('removeFile');
            const defaultState = document.querySelector('.upload-default-state');
            const previewState = document.querySelector('.file-preview');

            // Hacer clic en el área para seleccionar archivo
            dropZone.addEventListener('click', function(e) {
                if (e.target !== removeFileBtn && e.target !== removeFileBtn.querySelector('i')) {
                    fileInput.click();
                }
            });

            // Prevenir comportamiento por defecto del drag & drop
            ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, preventDefaults, false);
                document.body.addEventListener(eventName, preventDefaults, false);
            });

            // Efectos visuales durante el drag & drop
            ['dragenter', 'dragover'].forEach(eventName => {
                dropZone.addEventListener(eventName, highlight, false);
            });

            ['dragleave', 'drop'].forEach(eventName => {
                dropZone.addEventListener(eventName, unhighlight, false);
            });

            // Manejar archivo soltado
            dropZone.addEventListener('drop', handleDrop, false);

            // Manejar archivo seleccionado
            fileInput.addEventListener('change', handleFiles);

            // Remover archivo
            removeFileBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                clearFileInput();
            });

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            function highlight(e) {
                dropZone.classList.add('dragover');
            }

            function unhighlight(e) {
                dropZone.classList.remove('dragover');
            }

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;
                handleFiles({target: {files: files}});
            }

            function handleFiles(e) {
                const file = e.target.files[0];
                if (file) {
                    if (validateFile(file)) {
                        displayPreview(file);
                    } else {
                        clearFileInput();
                        alert('Por favor, selecciona una imagen válida (JPG, PNG o GIF) de menos de 5MB.');
                    }
                }
            }

            function validateFile(file) {
                const validTypes = ['image/jpeg', 'image/png', 'image/gif'];
                const maxSize = 5 * 1024 * 1024; // 5MB
                return validTypes.includes(file.type) && file.size <= maxSize;
            }

            function displayPreview(file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    fileName.textContent = file.name;
                    defaultState.style.display = 'none';
                    previewState.style.display = 'block';
                }
                reader.readAsDataURL(file);
            }

            function clearFileInput() {
                fileInput.value = '';
                defaultState.style.display = 'block';
                previewState.style.display = 'none';
                imagePreview.src = '#';
                fileName.textContent = '';
            }
        });
    </script>
</body>
</html>