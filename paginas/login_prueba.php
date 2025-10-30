<?php
session_start();
include "../models/models_admin.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $correo = trim($_POST['correo']);
    $contrasena = trim($_POST['contrasena']);

    $sql = "SELECT * FROM clientes WHERE correo = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) die("Error en la preparación: " . $conn->error);

    $stmt->bind_param("s", $correo);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows > 0) {
        $cliente = $resultado->fetch_assoc();

     if (password_verify($contrasena, $cliente['contrasena'])) {
    $_SESSION['clientes'] = [
        'id'        => $cliente['id_cliente'],
        'nombre'    => $cliente['nombre'],
        'apellidos' => $cliente['apellidos'],
        'correo'    => $cliente['correo'],
        'telefono'  => $cliente['telefono'],
        'rol'       => $cliente['rol']
    ];

    if ($cliente['rol'] == 'admin') {
        header("Location: dashboard_admin.php");
    } else {
        header("Location: dashboard_cliente.php");
    }
    exit;




        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "No existe una cuenta con este correo.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Login | Cafetería Unicaribe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap + Iconos -->
    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="../styles/login.css">
</head>
<body>
    <div class="row h-100 m-0">
        <!-- Lado Izquierdo -->
        <div class="col-lg-5 col-12" id="auth-left">
            <div class="auth-logo text-center mb-4">
                <img src="../dist/assets/images/logo/unicaribe.png" alt="Logo Cafetería Unicaribe" class="logo">
            </div>
            <h1 class="auth-title">Iniciar Sesión</h1>
            <p class="auth-subtitle mb-4">Bienvenido de nuevo a <strong>Cafetería Unicaribe</strong></p>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger py-2"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="email" name="correo" class="form-control form-control-xl" placeholder="Correo electrónico" required>
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>
                <div class="form-group position-relative has-icon-left mb-4">
                    <input type="password" name="contrasena" class="form-control form-control-xl" placeholder="Contraseña" required>
                    <div class="form-control-icon">
                        <i class="bi bi-shield-lock"></i>
                    </div>
                </div>
                <div class="form-check form-check-lg d-flex align-items-center mb-3">
                    <input class="form-check-input me-2" type="checkbox" id="keepLogged">
                    <label class="form-check-label text-gray-600" for="keepLogged">Recordarme</label>
                </div>

                <button type="submit" class="btn btn-login btn-block btn-lg shadow-lg mt-3">Entrar</button>
            </form>

            <div class="text-center mt-4 text-gray-600">
                <p>¿No tienes cuenta? <a href="register.php" class="font-bold text-warning">Regístrate</a>.</p>
                <p><a href="olvidaste_contraseña.php" class="font-bold text-warning">¿Olvidaste tu contraseña?</a></p>
            </div>
        </div>

        <!-- Lado Derecho -->
        <div class="col-lg-7 d-none d-lg-block" id="auth-right"></div>
    </div>

    <script src="../dist/assets/js/login-prueba.js"></script>
</body>
</html>