<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
include "../models/models_admin.php";

$token = $_GET['token'] ?? '';
$correo = $_GET['correo'] ?? '';

// Mensaje de error o éxito
$mensaje = "";
$tipo_mensaje = ""; // 'alert-info', 'alert-success', 'alert-danger'

if (!$token || !$correo) {
    $mensaje = "Enlace inválido.";
    $tipo_mensaje = "alert-danger";
}

if (empty($mensaje)) {
    // Verificar token
    $stmt = $conn->prepare("SELECT * FROM password_resets WHERE correo = ? AND token = ? AND expiracion > NOW()");
    $stmt->bind_param("ss", $correo, $token);
    $stmt->execute();
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 0) {
        $mensaje = "Enlace inválido o expirado.";
        $tipo_mensaje = "alert-danger";
    }
}

// Procesar nueva contraseña
if (empty($mensaje) && $_SERVER["REQUEST_METHOD"] == "POST") {
    $nueva = $_POST['nueva'] ?? '';
    $confirmar = $_POST['confirmar'] ?? '';

    if (empty($nueva) || empty($confirmar)) {
        $mensaje = "Ambos campos son obligatorios.";
        $tipo_mensaje = "alert-warning";
    } elseif ($nueva !== $confirmar) {
        $mensaje = "Las contraseñas no coinciden.";
        $tipo_mensaje = "alert-warning";
    } else {
        // Hash y actualización
        $hash = password_hash($nueva, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE clientes SET contrasena = ? WHERE correo = ?");
        $stmt->bind_param("ss", $hash, $correo);
        $stmt->execute();

        // Eliminar token
        $stmt_del = $conn->prepare("DELETE FROM password_resets WHERE correo = ?");
        $stmt_del->bind_param("s", $correo);
        $stmt_del->execute();

        $mensaje = "✅ Contraseña restablecida correctamente.";
        $tipo_mensaje = "alert-success";

        // Redirigir después de 3 segundos o mostrar enlace
        // Aquí optamos por mostrar el mensaje y enlace
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer Contraseña | Cafetería Unicaribe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap + Iconos -->
    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">

    <!-- Estilos personalizados -->
    <link rel="stylesheet" href="../styles/recuperar.css">
</head>
<body>
    <div class="row h-100 m-0">
        <!-- Lado Izquierdo -->
        <div class="col-lg-5 col-12" id="auth-left">
            <div class="auth-logo text-center mb-4">
                <img src="../dist/assets/images/logo/unicaribe.png" alt="Logo Cafetería Unicaribe" class="logo">
            </div>

            <h1 class="auth-title">Nueva Contraseña</h1>
            <p class="auth-subtitle mb-4">Ingresa tu nueva contraseña a continuación.</p>

            <?php if (!empty($mensaje)): ?>
                <div class="alert <?= $tipo_mensaje ?> py-2"><?= htmlspecialchars($mensaje) ?></div>
            <?php endif; ?>

            <?php if (empty($mensaje) || $tipo_mensaje !== 'alert-success'): ?>
                <form method="POST">
                    <div class="form-group position-relative has-icon-left mb-4">
                        <input 
                            type="password" 
                            name="nueva" 
                            class="form-control form-control-xl" 
                            placeholder="Nueva contraseña" 
                            required
                        >
                        <div class="form-control-icon">
                            <i class="bi bi-lock"></i>
                        </div>
                    </div>

                    <div class="form-group position-relative has-icon-left mb-4">
                        <input 
                            type="password" 
                            name="confirmar" 
                            class="form-control form-control-xl" 
                            placeholder="Confirmar contraseña" 
                            required
                        >
                        <div class="form-control-icon">
                            <i class="bi bi-check-circle"></i>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-login btn-block btn-lg shadow-lg mt-3">
                        Guardar Contraseña
                    </button>
                </form>
            <?php endif; ?>

            <?php if (!empty($mensaje) && $tipo_mensaje === 'alert-success'): ?>
                <div class="text-center mt-4">
                    <a href="login_prueba.php" class="btn btn-outline-warning btn-sm">
                        Ir a Iniciar Sesión
                    </a>
                </div>
            <?php endif; ?>

            <div class="text-center mt-4 text-gray-600">
                <p>¿Ya tienes cuenta? 
                    <a href="login_prueba.php" class="font-bold text-warning">Iniciar sesión</a>.
                </p>
            </div>
        </div>

        <!-- Lado Derecho -->
        <div class="col-lg-7 d-none d-lg-block" id="auth-right"></div>
    </div>

    <?php if (!empty($mensaje) && $tipo_mensaje === 'alert-success'): ?>
        <script>
            // Redirigir automáticamente después de 3 segundos
            setTimeout(() => {
                window.location.href = 'login_prueba.php';
            }, 3000);
        </script>
    <?php endif; ?>
</body>
</html>