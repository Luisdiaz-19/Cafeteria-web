<?php
session_start();
require_once("../models/models_admin.php");

// Verificar si la respuesta viene desde ePayco
if (!isset($_REQUEST['x_ref_payco'])) {
    die("⚠️ Acceso no autorizado.");
}

$ref_payco      = $_REQUEST['x_ref_payco'];
$id_invoice     = $_REQUEST['x_id_invoice'];
$id_cliente     = $_SESSION["clientes"]["id"] ?? null;
$fecha          = date("Y-m-d H:i:s");
$descripcion    = $_REQUEST['x_description'];
$moneda         = $_REQUEST['x_currency_code'];
$total          = floatval($_REQUEST['x_amount']);
$respuesta      = $_REQUEST['x_response'];
$estado_pol     = intval($_REQUEST['x_cod_response']); // 1=Aprobada, 2=Rechazada, 3=Pendiente

// Determinar el estado del pago según el código recibido
switch ($estado_pol) {
    case 1:
        $estado = "completado";
        break;
    case 2:
        $estado = "rechazado";
        break;
    case 3:
        $estado = "pendiente";
        break;
    default:
        $estado = "desconocido";
}

// Si no hay cliente logueado (por seguridad), no continuar
if (!$id_cliente) {
    die("⚠️ Sesión expirada. No se pudo validar el cliente.");
}

// Iniciar transacción para guardar la venta
$conn->begin_transaction();
try {
    // Crear registro en tabla ventas
    $stmtVenta = $conn->prepare("INSERT INTO ventas (fecha, estado, total, id_cliente, metodo_pago) VALUES (?, ?, ?, ?, ?)");
    $metodo_pago = "epayco";
    $stmtVenta->bind_param("ssdss", $fecha, $estado, $total, $id_cliente, $metodo_pago);

    if (!$stmtVenta->execute()) {
        throw new Exception("Error al crear venta: " . $stmtVenta->error);
    }
    $id_venta = $conn->insert_id;
    $stmtVenta->close();

    // Insertar los productos del carrito en los detalles
    if (isset($_SESSION['carrito']) && !empty($_SESSION['carrito'])) {
        $stmtDetalle = $conn->prepare("INSERT INTO detalles_venta (id_producto, id_ventas, cantidad, precio_unitario, sub_total) VALUES (?, ?, ?, ?, ?)");
        $stmtUpdateStock = $conn->prepare("UPDATE producto SET stock = stock - ? WHERE id_producto = ? AND stock >= ?");

        foreach ($_SESSION['carrito'] as $item) {
            $pid = intval($item['id']);
            $cantidad = intval($item['cantidad']);
            $precio = floatval($item['precio']);
            $sub_total = $cantidad * $precio;

            $stmtDetalle->bind_param("iiidd", $pid, $id_venta, $cantidad, $precio, $sub_total);
            if (!$stmtDetalle->execute()) {
                throw new Exception("Error al insertar detalle: " . $stmtDetalle->error);
            }

            // Actualizar el stock
            $stmtUpdateStock->bind_param("iii", $cantidad, $pid, $cantidad);
            $stmtUpdateStock->execute();
        }

        $stmtDetalle->close();
        $stmtUpdateStock->close();
    }

    $conn->commit();

    // Vaciar el carrito después de una compra exitosa
    $_SESSION['carrito'] = [];

    $mensaje = "✅ Pago con ePayco procesado correctamente. Estado: $estado. Referencia: $ref_payco.";

} catch (Exception $e) {
    $conn->rollback();
    $mensaje = "❌ Error procesando el pago ePayco: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Respuesta de Pago ePayco</title>
<link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
  background-color: #f5f5f5;
  font-family: 'Poppins', sans-serif;
  text-align: center;
  padding: 40px;
}
.card {
  background: #fff;
  padding: 30px;
  border-radius: 15px;
  max-width: 600px;
  margin: auto;
  box-shadow: 0 0 15px rgba(0,0,0,0.1);
}
.success { color: #28a745; }
.error { color: #dc3545; }
.pending { color: #ffc107; }
.btn-coffee {
  background-color: #6f4e37;
  color: #fff;
  border-radius: 8px;
  padding: 10px 20px;
  text-decoration: none;
}
.btn-coffee:hover { background-color: #5c3f2c; color: #fff; }
</style>
</head>
<body>
  <div class="card">
    <?php if ($estado === "completado"): ?>
        <i class="fas fa-check-circle fa-4x success"></i>
        <h3>¡Pago Exitoso!</h3>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php elseif ($estado === "pendiente"): ?>
        <i class="fas fa-clock fa-4x pending"></i>
        <h3>Pago Pendiente</h3>
        <p>Tu transacción está siendo procesada. Te notificaremos cuando se confirme.</p>
    <?php else: ?>
        <i class="fas fa-times-circle fa-4x error"></i>
        <h3>Pago Rechazado</h3>
        <p><?= htmlspecialchars($mensaje) ?></p>
    <?php endif; ?>

    <a href="dashboard_cliente.php" class="btn-coffee mt-3"><i class="fas fa-home"></i> Volver al menú</a>
  </div>
</body>
</html>
