<?php
session_start();
require_once("../models/models_admin.php");

// =========================
// Validar sesión del admin
// =========================
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    die("❌ Acceso no autorizado.");
}

// =========================
// Validar datos del POST
// =========================
if (!isset($_POST['id_venta'], $_POST['estado'])) {
    die("⚠️ Datos incompletos.");
}

$id_venta = intval($_POST['id_venta']);
$estado = trim($_POST['estado']);

// Validar estado permitido
$estados_permitidos = ['pendiente', 'pagada', 'cancelada'];
if (!in_array($estado, $estados_permitidos)) {
    die("⚠️ Estado no válido.");
}

// =========================
// Actualizar el estado
// =========================
$sql = "UPDATE ventas 
        SET estado = ?, fecha_edicion = NOW() 
        WHERE id_ventas = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("❌ Error al preparar la consulta: " . $conn->error);
}

$stmt->bind_param("si", $estado, $id_venta);

if ($stmt->execute()) {
    echo "✅ Estado actualizado correctamente.";
} else {
    echo "❌ Error al actualizar el estado: " . $stmt->error;
}

$stmt->close();
$conn->close();