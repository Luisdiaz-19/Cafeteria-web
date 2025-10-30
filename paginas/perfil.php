<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "../models/models_admin.php";

// 🔒 Verificar sesión válida
if (!isset($_SESSION['clientes']) || !is_array($_SESSION['clientes'])) {
    header("Location: login_prueba.php");
    exit;
}

// ✅ Asegurar que los datos sean un arreglo
$usuario = $_SESSION['clientes'];

// 🧠 Evitar errores si alguna clave no existe o la sesión se daña
$nombre    = htmlspecialchars($usuario['nombre'] ?? 'Usuario');
$apellidos = htmlspecialchars($usuario['apellidos'] ?? '');
$correo    = htmlspecialchars($usuario['correo'] ?? 'Sin correo');
$telefono  = htmlspecialchars($usuario['telefono'] ?? 'No registrado');
$rol       = htmlspecialchars(ucfirst($usuario['rol'] ?? 'Cliente'));
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi Perfil | Cafetería Unicaribe</title>

    <!-- Estilos de Bootstrap y Mazer -->
    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="../dist/assets/css/app.css">
    <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../styles/perfil.css">
</head>
<body>
    <div id="app" class="layout-wrapper">
        <?php include "includes/lateralside.php"; ?>

        <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
            <?php include "includes/header.php"; ?>

            <div class="container mt-4">
                <div class="page-heading mb-4">
                    <h2><i class="bi bi-person-circle me-2 text-primary"></i>Mi Perfil</h2>
                </div>

                <div class="card shadow border-0">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <!-- Imagen de perfil -->
                            <div class="col-md-4 text-center">
                                <img src="../dist/assets/images/faces/1.jpg" 
                                     alt="Foto de perfil" 
                                     class="img-fluid rounded-circle shadow-sm mb-3"
                                     width="160" height="160">
                                <h4 class="text-dark"><?= $nombre . ' ' . $apellidos ?></h4>
                                <p class="text-muted mb-0"><?= $rol ?></p>
                            </div>

                            <!-- Información del cliente -->
                            <div class="col-md-8">
                                <div class="mb-3">
                                    <h6 class="fw-bold text-secondary mb-1">Correo electrónico</h6>
                                    <p class="text-dark"><?= $correo ?></p>
                                </div>
                                <div class="mb-3">
                                    <h6 class="fw-bold text-secondary mb-1">Teléfono</h6>
                                    <p class="text-dark"><?= $telefono ?></p>
                                </div>
                                <div class="mt-4">
                                    <a href="configuracion.php" class="btn btn-primary px-4">
                                        <i class="bi bi-gear me-2"></i>Editar Perfil
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <?php include "includes/footer.php"; ?>
        </div>
    </div>

    <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/assets/js/main.js"></script>
</body>
</html>
