<?php
// =====================
// Archivo: register_admin.php
// =====================
session_start();
include "../models/models_admin.php"; // conexión a la BD

// Mostrar errores SOLO en desarrollo
error_reporting(E_ALL);
ini_set('display_errors', 1);

$mensaje = "";

// Procesar formulario
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nombre     = trim($_POST['nombre'] ?? '');
    $apellidos  = trim($_POST['apellidos'] ?? '');
    $telefono   = trim($_POST['telefono'] ?? '');
    $correo     = trim($_POST['correo'] ?? '');
    $pwd_raw    = $_POST['contrasena'] ?? '';

    // Validaciones
    if ($nombre === '' || $apellidos === '' || $correo === '' || $pwd_raw === '') {
        $mensaje = "❌ Completa todos los campos obligatorios.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $mensaje = "❌ Correo inválido.";
    } elseif (strlen($pwd_raw) < 6) {
        $mensaje = "❌ La contraseña debe tener al menos 6 caracteres.";
    } else {
        // Verificar si ya existe el correo
        $sql_check = "SELECT id_cliente FROM clientes WHERE correo = ?";
        $stmt_check = $conn->prepare($sql_check);
        if ($stmt_check === false) {
            die("❌ Error en prepare (check): " . $conn->error);
        }
        $stmt_check->bind_param("s", $correo);
        $stmt_check->execute();
        $res_check = $stmt_check->get_result();

        if ($res_check && $res_check->num_rows > 0) {
            $mensaje = "⚠️ Ese correo ya está registrado.";
        } else {
            // Hashear contraseña
            $contrasena = password_hash($pwd_raw, PASSWORD_BCRYPT);

            // Insertar como ADMIN fijo
            $rol = "admin";
            $sql = "INSERT INTO clientes (nombre, apellidos, telefono, correo, contrasena, rol)
                    VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            if ($stmt === false) {
                die("❌ Error en prepare (insert): " . $conn->error);
            }

            $stmt->bind_param("ssssss", $nombre, $apellidos, $telefono, $correo, $contrasena, $rol);

            if ($stmt->execute()) {
                $mensaje = "✅ Administrador creado con éxito. <a href='login.php'>Inicia sesión</a>";
                $nombre = $apellidos = $telefono = $correo = '';
            } else {
                $mensaje = "❌ Error al ejecutar: " . $stmt->error;
            }
            $stmt->close();
        }
        $stmt_check->close();
    }
}
?>


<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Crear Administrador</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="../styles/register_admin.css">
</head>
<body>
<div class="card">
    <h2>Registrar Administrador</h2>
    <p>Crea la cuenta principal de administración</p>

    <?php if ($mensaje): ?>
        <div class="mensaje"><?php echo $mensaje; ?></div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" value="<?php echo htmlspecialchars($nombre ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="apellidos">Apellidos *</label>
            <input type="text" id="apellidos" name="apellidos" value="<?php echo htmlspecialchars($apellidos ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="telefono">Teléfono</label>
            <input type="text" id="telefono" name="telefono" value="<?php echo htmlspecialchars($telefono ?? ''); ?>">
        </div>
        <div class="form-group">
            <label for="correo">Correo electrónico *</label>
            <input type="email" id="correo" name="correo" value="<?php echo htmlspecialchars($correo ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label for="contrasena">Contraseña *</label>
            <input type="password" id="contrasena" name="contrasena" required>
        </div>
        <button type="submit">Crear Administrador</button>
    </form>
</div>
</body>
</html>

