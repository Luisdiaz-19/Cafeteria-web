<?php
require_once("../models/models_admin.php");
session_start();

if (!isset($_SESSION['clientes'])) exit("No autorizado");

$id_usuario = $_SESSION['clientes']['id'];
$id_receptor = (int)$_GET['receptor'];

$sql = "SELECT m.id, m.mensaje, m.emisor_id AS emisor, c.nombre
        FROM mensajes m
        JOIN clientes c ON c.id_cliente = m.emisor_id
        WHERE (m.emisor_id = $id_usuario AND m.receptor_id = $id_receptor)
           OR (m.emisor_id = $id_receptor AND m.receptor_id = $id_usuario)
        ORDER BY m.fecha_envio ASC";

$res = $conn->query($sql);
$mensajes = [];
while ($row = $res->fetch_assoc()) $mensajes[] = $row;
echo json_encode($mensajes);

$conn->query("UPDATE mensajes SET leido = 1 WHERE id_receptor = $id_usuario AND id_emisor = $id_receptor");

?>
