<?php
require '../models/models_admin.php';

$mensaje = "";
$tipo = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = $_POST['token'] ?? '';
    $correo = $_POST['correo'] ?? '';
    $nueva_contra = $_POST['contrasena'] ?? '';

    if (empty($token) || empty($correo) || empty($nueva_contra)) {
        $mensaje = "Datos incompletos. Intenta nuevamente.";
        $tipo = "danger";
    } else {
        // Verificar token válido
        $stmt = $conn->prepare("SELECT id FROM password_resets WHERE token = ? AND correo = ? AND expiracion > NOW()");
        $stmt->bind_param("ss", $token, $correo);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows == 1) {
            $stmt->close();

            // Encriptar contraseña
            $hashed_pass = password_hash($nueva_contra, PASSWORD_BCRYPT);

            // Actualizar contraseña en clientes
            $upd = $conn->prepare("UPDATE clientes SET contrasena = ? WHERE correo = ?");
            $upd->bind_param("ss", $hashed_pass, $correo);

            if ($upd->execute()) {
                $upd->close();

                // Eliminar token usado
                $del = $conn->prepare("DELETE FROM password_resets WHERE correo = ?");
                $del->bind_param("s", $correo);
                $del->execute();
                $del->close();

                $mensaje = "✅ Tu contraseña ha sido restablecida correctamente.";
                $tipo = "success";
            } else {
                $mensaje = "❌ Error al actualizar la contraseña. Intenta de nuevo.";
                $tipo = "danger";
            }
        } else {
            $mensaje = "⚠️ El enlace es inválido o ha expirado.";
            $tipo = "warning";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Restablecer contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg border-0" style="max-width: 450px; width: 100%;">
        <div class="card-header bg-primary text-white text-center">
            <h4>🔐 Restablecer Contraseña</h4>
        </div>
        <div class="card-body text-center">
            <?php if (!empty($mensaje)): ?>
                <div class="alert alert-<?= $tipo ?>"><?= $mensaje ?></div>
                <?php if ($tipo === "success"): ?>
                    <a href="login.php" class="btn btn-success w-100">Iniciar Sesión</a>
                <?php else: ?>
                    <a href="recuperar_contrasena.php" class="btn btn-primary w-100">Volver a intentar</a>
                <?php endif; ?>
            <?php else: ?>
                <div class="alert alert-info">Procesando solicitud...</div>
            <?php endif; ?>
        </div>
        <div class="card-footer text-center text-muted small">
            © <?= date("Y") ?> Sistema de Recuperación
        </div>
    </div>

</body>
</html>