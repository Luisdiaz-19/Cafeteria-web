<?php
require_once("../models/models_admin.php");
session_start();

if (!isset($_SESSION['clientes'])) {
    echo json_encode(['success' => false]);
    exit;
}

$id_usuario = $_SESSION['clientes']['id'];

// Marcar los mensajes recibidos como leídos
$sql = "UPDATE mensajes SET leido = 1 WHERE receptor_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();

echo json_encode(['success' => true]);
?>
