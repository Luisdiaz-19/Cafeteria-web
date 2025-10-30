<?php
require_once("../models/models_admin.php");
session_start();

if (!isset($_SESSION['clientes'])) exit("No autorizado");

$id_emisor = $_SESSION['clientes']['id'];
$mensaje = trim($_POST['mensaje']);
$id_receptor = (int)$_POST['receptor'];

if ($mensaje !== '' && $id_receptor > 0) {
    $stmt = $conn->prepare("INSERT INTO mensajes (emisor_id, receptor_id, mensaje) VALUES (?, ?, ?)");
    $stmt->bind_param("iis", $id_emisor, $id_receptor, $mensaje);
    $stmt->execute();
}
?>
