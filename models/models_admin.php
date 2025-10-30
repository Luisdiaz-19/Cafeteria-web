<?php
// =============================
// Archivo: models_admin.php
// Función: Establecer la conexión con la base de datos
// =============================

// Datos de conexión al servidor MySQL
$host = "localhost";         // Dirección del servidor (localhost = misma máquina)
$user = "root";              // Usuario de la base de datos (en XAMPP/MAMP suele ser 'root')
$pass = "";         // Contraseña del usuario (en XAMPP normalmente es vacío "", aquí la pusiste como "123456789")
$db   = "cafeteria4";         // Nombre de la base de datos (debe existir en MySQL)

// Crear la conexión con MySQL usando la clase mysqli
$conn = new mysqli($host, $user, $pass, $db);

// Verificar si ocurrió algún error al conectar
if ($conn->connect_error) {
    // Si falla, se detiene el script y se muestra el error
    die("❌ Error de conexión: " . $conn->connect_error);
}

// Si llegamos aquí, significa que la conexión fue exitosa
// ✅ Ya puedes usar $conn en otros archivos para hacer consultas SQL
?>
