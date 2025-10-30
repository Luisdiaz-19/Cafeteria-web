<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

include "../models/models_admin.php";

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['ajax'])) {
    header('Content-Type: application/json; charset=utf-8');

    $nombre     = trim($_POST['nombre'] ?? '');
    $apellidos  = trim($_POST['apellidos'] ?? '');
    $telefono   = trim($_POST['telefono'] ?? '');
    $correo     = trim($_POST['correo'] ?? '');
    $pwd_raw    = $_POST['contrasena'] ?? '';

    // 🔹 Validaciones
    if ($nombre === '' || $apellidos === '' || $correo === '' || $pwd_raw === '') {
        echo json_encode(['status' => 'error', 'mensaje' => '❌ Por favor completa todos los campos obligatorios.']);
        exit;
    }

    if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['status' => 'error', 'mensaje' => '❌ El correo no tiene un formato válido.']);
        exit;
    }

    if (strlen($pwd_raw) < 6) {
        echo json_encode(['status' => 'error', 'mensaje' => '❌ La contraseña debe tener al menos 6 caracteres.']);
        exit;
    }

    // 🔍 Verificar si el correo ya existe
    $sql_check = "SELECT id_cliente FROM clientes WHERE correo = ?";
    $stmt_check = $conn->prepare($sql_check);
    if (!$stmt_check) {
        echo json_encode(['status' => 'error', 'mensaje' => 'Error interno en la validación.']);
        exit;
    }
    $stmt_check->bind_param("s", $correo);
    $stmt_check->execute();
    $res_check = $stmt_check->get_result();

    if ($res_check->num_rows > 0) {
        echo json_encode(['status' => 'error', 'mensaje' => '⚠️ Este correo ya está registrado.']);
        exit;
    }

    // 🔐 Registrar
    $contrasena_hashed = password_hash($pwd_raw, PASSWORD_BCRYPT);
    $rol = 'cliente';

    $sql = "INSERT INTO clientes (nombre, apellidos, telefono, correo, contrasena, rol)
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        echo json_encode(['status' => 'error', 'mensaje' => 'Error interno al preparar el registro.']);
        exit;
    }

    $stmt->bind_param("ssssss", $nombre, $apellidos, $telefono, $correo, $contrasena_hashed, $rol);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'ok', 'mensaje' => '✅ Registro exitoso. ¡Bienvenido a Cafetería Unicaribe!']);
    } else {
        echo json_encode(['status' => 'error', 'mensaje' => '❌ Error al registrar: ' . $stmt->error]);
    }
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro | Cafetería Unicaribe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap + Iconos -->
    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../styles/register.css">
   
    
</head>
<body>
    <div class="row h-100 m-0">
        <!-- IZQUIERDA -->
        <div class="col-lg-5 col-12" id="auth-left">
            <div class="auth-logo text-center mb-4">
                <img src="../dist/assets/images/logo/unicaribe.png" alt="Logo Cafetería Unicaribe" class="logo">
            </div>
            <h1 class="auth-title">Crear Cuenta</h1>
            <p class="auth-subtitle mb-4">Únete a <strong>Cafetería Unicaribe</strong> y disfruta nuestros servicios.</p>

            <div id="alerta-mensaje"></div>

            <form id="form-registro" method="POST">
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="text" name="nombre" class="form-control form-control-xl" placeholder="Nombre *">
                    <div class="form-control-icon"><i class="bi bi-person"></i></div>
                </div>

                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="text" name="apellidos" class="form-control form-control-xl" placeholder="Apellidos *">
                    <div class="form-control-icon"><i class="bi bi-people"></i></div>
                </div>

                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="text" name="telefono" class="form-control form-control-xl" placeholder="Teléfono">
                    <div class="form-control-icon"><i class="bi bi-telephone"></i></div>
                </div>

                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" name="correo" class="form-control form-control-xl" placeholder="Correo electrónico *">
                    <div class="form-control-icon"><i class="bi bi-envelope"></i></div>
                </div>

                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" name="contrasena" class="form-control form-control-xl" placeholder="Contraseña *">
                    <div class="form-control-icon"><i class="bi bi-shield-lock"></i></div>
                </div>

                <button type="submit" class="btn btn-login btn-block btn-lg shadow-lg mt-3">Registrarse</button>
            </form>

            <div class="text-center mt-4 text-gray-600">
                <p>¿Ya tienes cuenta? <a href="login_prueba.php" class="font-bold text-warning">Inicia sesión</a>.</p>
            </div>
        </div>

        <!-- DERECHA -->
        <div class="col-lg-7 d-none d-lg-block" id="auth-right"></div>
    </div>

    <script src="../dist/assets/js/register.js"></script>
</body>
</html>
