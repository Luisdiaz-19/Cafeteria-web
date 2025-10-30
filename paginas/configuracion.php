<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include "../models/models_admin.php";

//  Verificar sesión activa
if (!isset($_SESSION['clientes']) || !is_array($_SESSION['clientes'])) {
    header("Location: login_prueba.php");
    exit;
}

$usuario = $_SESSION['clientes'];

//  Obtener datos del usuario correctamente
$id_cliente = $usuario['id_cliente'] ?? ($usuario['id'] ?? null);
if (!$id_cliente) {
    die("Error: No se encontró el ID del cliente en la sesión.");
}

$nombre = htmlspecialchars($usuario['nombre'] ?? '');
$apellidos = htmlspecialchars($usuario['apellidos'] ?? '');
$correo = htmlspecialchars($usuario['correo'] ?? '');
$telefono = htmlspecialchars($usuario['telefono'] ?? '');
$rol = htmlspecialchars($usuario['rol'] ?? 'cliente');

//  Procesar formulario AJAX
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    $nuevo_nombre = trim($_POST['nombre']);
    $nuevo_apellidos = trim($_POST['apellidos']);
    $nuevo_correo = trim($_POST['correo']);
    $nuevo_telefono = trim($_POST['telefono']);
    $nueva_contrasena = trim($_POST['contrasena']);
    $confirmar_contrasena = trim($_POST['confirmar_contrasena']);

    //  Validaciones básicas
    if (!filter_var($nuevo_correo, FILTER_VALIDATE_EMAIL)) {
        echo "correo_invalido";
        exit;
    } elseif (!empty($nueva_contrasena) && $nueva_contrasena !== $confirmar_contrasena) {
        echo "no_coinciden";
        exit;
    } else {
        //  Armar SQL según si cambia la contraseña
        if (!empty($nueva_contrasena)) {
            $sql = "UPDATE clientes 
                    SET nombre=?, apellidos=?, correo=?, telefono=?, contrasena=? 
                    WHERE id_cliente=?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $hash = password_hash($nueva_contrasena, PASSWORD_DEFAULT);
                $stmt->bind_param("sssssi", $nuevo_nombre, $nuevo_apellidos, $nuevo_correo, $nuevo_telefono, $hash, $id_cliente);
            }
        } else {
            $sql = "UPDATE clientes 
                    SET nombre=?, apellidos=?, correo=?, telefono=? 
                    WHERE id_cliente=?";
            $stmt = $conn->prepare($sql);
            if ($stmt) {
                $stmt->bind_param("ssssi", $nuevo_nombre, $nuevo_apellidos, $nuevo_correo, $nuevo_telefono, $id_cliente);
            }
        }

        if (!$stmt) {
            echo "error_preparacion";
            exit;
        } elseif ($stmt->execute()) {
            // ✅ Actualizar datos en sesión
            $_SESSION['clientes']['nombre'] = $nuevo_nombre;
            $_SESSION['clientes']['apellidos'] = $nuevo_apellidos;
            $_SESSION['clientes']['correo'] = $nuevo_correo;
            $_SESSION['clientes']['telefono'] = $nuevo_telefono;
            echo "ok";
            exit;
        } else {
            echo "error_ejecucion";
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Perfil | Cafetería Unicaribe</title>

    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../dist/assets/css/app.css">
    <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">

    <style>
        .swal2-container {
            z-index: 20000 !important; /*  sobre sidebar */
        }
        .swal2-popup {
            font-size: 1rem !important;
        }
    </style>
</head>
<body>
<div id="app" class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
        <?php include "includes/header.php"; ?>

        <div class="container mt-4">
            <div class="page-heading mb-4">
                <h2><i class="bi bi-gear me-2 text-primary"></i>Configuración de Perfil</h2>
            </div>

            <div class="card shadow border-0">
                <div class="card-body p-4">
                    <form id="formEditar" class="needs-validation" novalidate>
                        <input type="hidden" name="ajax" value="1">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" class="form-control" value="<?= $nombre ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Apellidos</label>
                                <input type="text" name="apellidos" class="form-control" value="<?= $apellidos ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Correo electrónico</label>
                                <input type="email" name="correo" class="form-control" value="<?= $correo ?>" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Teléfono</label>
                                <input type="text" name="telefono" class="form-control" value="<?= $telefono ?>">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nueva contraseña (opcional)</label>
                                <input type="password" name="contrasena" id="contrasena" class="form-control" placeholder="Ingrese la nueva contraseña">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Confirmar nueva contraseña</label>
                                <input type="password" name="confirmar_contrasena" id="confirmar_contrasena" class="form-control" placeholder="Vuelve a escribir la contraseña">
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <a href="perfil.php" class="btn btn-secondary">
                                <i class="bi bi-arrow-left me-2"></i>Volver
                            </a>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="bi bi-save me-2"></i>Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <?php include "includes/footer.php"; ?>
    </div>
</div>

<!--  Scripts -->
<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../dist/assets/js/main.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.getElementById("formEditar").addEventListener("submit", async function(e) {
    e.preventDefault();
    const form = e.target;
    const pass = document.getElementById("contrasena").value.trim();
    const confirm = document.getElementById("confirmar_contrasena").value.trim();

    if (pass !== confirm) {
        Swal.fire({
            position: "top",
            icon: "warning",
            title: " Las contraseñas no coinciden",
            showConfirmButton: false,
            timer: 2000
        });
        return;
    }

    if (!form.checkValidity()) {
        e.stopPropagation();
        form.classList.add("was-validated");
        return;
    }

    const datos = new FormData(form);
    //  Enviar al mismo archivo pero con URL completa
    const response = await fetch(window.location.href, { method: "POST", body: datos });
    const result = await response.text();

    switch(result) {
        case "ok":
            Swal.fire({
                position: "top",
                icon: "success",
                title: " Perfil actualizado correctamente",
                showConfirmButton: false,
                timer: 2000
            });
            break;
        case "correo_invalido":
            Swal.fire({ position: "top", icon: "warning", title: " Correo no válido", timer: 2000, showConfirmButton: false });
            break;
        case "no_coinciden":
            Swal.fire({ position: "top", icon: "warning", title: " Las contraseñas no coinciden", timer: 2000, showConfirmButton: false });
            break;
        case "error_preparacion":
        case "error_ejecucion":
            Swal.fire({ position: "top", icon: "error", title: " Error al actualizar", timer: 2000, showConfirmButton: false });
            break;
        default:
            Swal.fire({ position: "top", icon: "error", title: " Error desconocido", text: result, showConfirmButton: true });
    }
});
</script>


</body>
</html>
