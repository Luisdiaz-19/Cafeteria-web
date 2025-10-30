<?php
// Mostrar mensaje que viene desde procesar_recuperacion.php
$mensaje = "";
if (isset($_GET['msg'])) {
    $mensaje = "<div class='alert alert-info py-2'>" . htmlspecialchars($_GET['msg']) . "</div>";
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recuperar Contraseña | Cafetería Unicaribe</title>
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

            <h1 class="auth-title">Recuperar Contraseña</h1>
            <p class="auth-subtitle mb-4">Ingresa tu correo y te enviaremos un enlace para restablecerla.</p>

            <?= $mensaje ?>

            <!-- 👇 Cambiado: ahora envía a procesar_recuperacion.php -->
            <form method="POST" action="procesar_recuperacion.php">
                <div class="form-group position-relative has-icon-left mb-4">
                    <input 
                        type="email" 
                        name="correo" 
                        class="form-control form-control-xl" 
                        placeholder="Correo electrónico" 
                        required
                    >
                    <div class="form-control-icon">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <button type="submit" class="btn btn-login btn-block btn-lg shadow-lg mt-3">
                    Enviar enlace
                </button>
            </form>

            <div class="text-center mt-4 text-gray-600">
                <p>¿Recordaste tu contraseña? 
                    <a href="login_prueba.php" class="font-bold text-warning">Iniciar sesión</a>.
                </p>
            </div>
        </div>

        <!-- Lado Derecho -->
        <div class="col-lg-7 d-none d-lg-block" id="auth-right"></div>
    </div>

    <script src="../dist/assets/js/olvidaste-contra.js"></script>
</body>
</html>
