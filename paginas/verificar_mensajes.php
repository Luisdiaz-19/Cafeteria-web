<?php
require_once("../models/models_admin.php");
session_start();

header('Content-Type: application/json');

// Si no hay sesión iniciada, no se muestran mensajes
if (!isset($_SESSION['clientes'])) {
    echo json_encode(['nuevos' => 0]);
    exit;
}

$id_usuario = $_SESSION['clientes']['id'];

// Contar mensajes no leídos
$sql = "SELECT COUNT(*) AS nuevos 
        FROM mensajes 
        WHERE receptor_id = ? AND leido = 0";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id_usuario);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

echo json_encode(['nuevos' => $data['nuevos'] ?? 0]);
?>
