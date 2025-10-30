<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

include "../models/models_admin.php";

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../includes/PHPMailer/src/PHPMailer.php';
require '../includes/PHPMailer/src/SMTP.php';
require '../includes/PHPMailer/src/Exception.php';

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: olvidaste_contraseña.php");
    exit;
}

$correo = filter_var(trim($_POST['correo']), FILTER_SANITIZE_EMAIL);

// ✅ Verificar si existe el correo
$stmt = $conn->prepare("SELECT id_cliente FROM clientes WHERE correo = ?");
$stmt->bind_param("s", $correo);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    header("Location: olvidaste_contraseña.php?msg=" . urlencode("❌ No existe una cuenta con ese correo."));
    exit;
}
$stmt->close();

// ✅ Crear token y guardar
$token = bin2hex(random_bytes(16));
$expira = date("Y-m-d H:i:s", strtotime("+1 hour"));

// ✅ Guardar en la tabla correcta
$conn->query("DELETE FROM password_resets WHERE correo = '$correo'");
$stmt = $conn->prepare("INSERT INTO password_resets (correo, token, expiracion) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $correo, $token, $expira);
$stmt->execute();
$stmt->close();

// ✅ Crear enlace de recuperación
$reset_link = "https://fa5c9ab90d2d.ngrok-free.app/Cafeteria_1_2_3_4/paginas/restablecer_contrasena.php?token=" . urlencode($token) . "&correo=" . urlencode($correo);

// ✅ Enviar correo con PHPMailer
$mail = new PHPMailer(true);
try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'cafeteriaunicaribe@gmail.com';
    $mail->Password = 'tyhv wqok rkxj thce'; // contraseña de aplicación
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;

    $mail->setFrom($mail->Username, 'Cafetería Unicaribe');
    $mail->addAddress($correo);
    $mail->isHTML(true);
$mail->addEmbeddedImage('../dist/assets/images/logo/unicaribe.png', 'logo_unicaribe');
$mail->Subject = "Recuperacion de contrasena - Cafeteria Unicaribe";
$mail->Body = '
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Recuperar contraseña</title>
<style>
    body {
        background-color: #f5f7fa;
        font-family: "Segoe UI", sans-serif;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 600px;
        background: #ffffff;
        margin: 40px auto;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        text-align: center;
    }
    h2 { color: #333; }
    p { color: #555; font-size: 15px; line-height: 1.6; }
    .button {
        display: inline-block;
        margin-top: 20px;
        background-color: #007bff;
        color: white;
        text-decoration: none;
        padding: 14px 25px;
        border-radius: 8px;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .button:hover { background-color: #0056b3; }
    .footer {
        margin-top: 30px;
        font-size: 12px;
        color: #888;
    }
</style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="https://www.unicaribe.edu.co/" target="_blank">
                <img src="cid:logo_unicaribe" alt="Logo Unicaribe" style="max-width:230px;height:auto;">
            </a>
        </div>
        <h2>¿Olvidaste tu contraseña?</h2>
        <p>Hola 👋, hemos recibido una solicitud para restablecer tu contraseña en <strong>Cafetería Unicaribe</strong>.</p>
        <p>Haz clic en el botón de abajo para crear una nueva contraseña. El enlace será válido por <strong>1 hora</strong>.</p>
        
        <a href="' . $reset_link . '" class="button">Restablecer contraseña</a>

        <p>Si no realizaste esta solicitud, puedes ignorar este mensaje.</p>

        <div class="footer">
            © ' . date("Y") . ' Cafetería Unicaribe. Todos los derechos reservados.<br>
            Este correo se generó automáticamente, por favor no respondas.
        </div>
    </div>
</body>
</html>';



    $mail->send();
    header("Location: olvidaste_contraseña.php?msg=" . urlencode("✅ Se ha enviado un enlace de recuperación a tu correo."));
    exit;

} catch (Exception $e) {
    header("Location: olvidaste_contraseña.php?msg=" . urlencode("⚠️ No se pudo enviar el correo. Error: " . $mail->ErrorInfo));
    exit;
}
?>
