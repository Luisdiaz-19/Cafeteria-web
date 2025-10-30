<?php
session_start();
require_once("../models/models_admin.php");

// Validar sesión del admin
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: ../login_prueba.php");
    exit();
}

// Validar ID de venta
if (!isset($_GET["id_venta"]) || !is_numeric($_GET["id_venta"])) {
    die("❌ ID de venta no especificado o inválido.");
}

$id_venta = intval($_GET["id_venta"]);

// Consultar la venta
$sql = "SELECT v.id_ventas, v.fecha, v.estado, v.total, 
               c.nombre AS cliente_nombre, c.correo AS cliente_correo
        FROM ventas v
        INNER JOIN clientes c ON v.id_cliente = c.id_cliente
        WHERE v.id_ventas = ?";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die("❌ Error al preparar la consulta de venta: " . $conn->error);
}
$stmt->bind_param("i", $id_venta);
$stmt->execute();
$result = $stmt->get_result();
$venta = $result->fetch_assoc();
$stmt->close();

if (!$venta) {
    die("⚠️ No se encontró la venta especificada.");
}

// Consultar detalles del pedido
$sql_detalle = "SELECT 
                    d.id_detalles_ventas, 
                    p.nombre AS producto, 
                    d.cantidad, 
                    d.precio_unitario, 
                    d.sub_total
                FROM detalles_venta d
                INNER JOIN producto p ON d.id_producto = p.id_producto
                WHERE d.id_ventas = ?";

$stmt2 = $conn->prepare($sql_detalle);
if (!$stmt2) {
    die("❌ Error al preparar la consulta de detalles: " . $conn->error);
}
$stmt2->bind_param("i", $id_venta);
$stmt2->execute();
$result_detalle = $stmt2->get_result();
$detalles = $result_detalle->fetch_all(MYSQLI_ASSOC);
$stmt2->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Detalles del Pedido #<?= htmlspecialchars($venta['id_ventas']) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Recursos locales de Cafetería Unicaribe -->
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../styles/detalles.pedi.css">
</head>
<body>

  <div class="container">
    <h3 class="header-title mb-4">
      <i class="bi bi-receipt"></i> Detalles del Pedido #<?= htmlspecialchars($venta['id_ventas']) ?>
    </h3>

    <div class="card mb-4">
      <div class="card-body">
        <div class="row">
          <div class="col-md-6">
            <p><strong>Cliente:</strong> <?= htmlspecialchars($venta['cliente_nombre']) ?></p>
            <p><strong>Correo:</strong> <?= htmlspecialchars($venta['cliente_correo']) ?></p>
          </div>
          <div class="col-md-6">
            <p><strong>Fecha:</strong> <?= htmlspecialchars($venta['fecha']) ?></p>
            <p><strong>Total:</strong> $<?= number_format($venta['total'], 2) ?></p>
          </div>
        </div>
        <p><strong>Estado:</strong>
          <?php
          $estado = $venta['estado'];
          switch ($estado) {
              case 'pendiente':
                  echo "<span class='badge badge-pendiente'><i class='bi bi-clock'></i> Pendiente</span>";
                  break;
              case 'pagada':
                  echo "<span class='badge badge-pagada'><i class='bi bi-check-circle'></i> Pagada</span>";
                  break;
              case 'cancelada':
                  echo "<span class='badge badge-cancelada'><i class='bi bi-x-circle'></i> Cancelada</span>";
                  break;
              default:
                  echo "<span class='badge bg-secondary'>Desconocido</span>";
          }
          ?>
        </p>
      </div>
    </div>

    <h5 class="mb-3"><i class="bi bi-list"></i> Detalle de Productos</h5>

    <?php if (empty($detalles)): ?>
      <div class="alert alert-info d-flex align-items-center">
        <i class="bi bi-info-circle-fill me-2"></i>
        No hay productos asociados a este pedido.
      </div>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table table-striped table-bordered align-middle">
          <thead class="text-center">
            <tr>
              <th>ID Detalle</th>
              <th>Producto</th>
              <th>Cantidad</th>
              <th>Precio Unitario</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($detalles as $detalle): ?>
              <tr>
                <td class="text-center"><?= htmlspecialchars($detalle['id_detalles_ventas']) ?></td>
                <td><?= htmlspecialchars($detalle['producto']) ?></td>
                <td class="text-center"><?= htmlspecialchars($detalle['cantidad']) ?></td>
                <td class="text-end">$<?= number_format($detalle['precio_unitario'], 2) ?></td>
                <td class="text-end">$<?= number_format($detalle['sub_total'], 2) ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>

    <a href="javascript:history.back()" class="btn btn-login mt-3">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>

  <!-- Scripts locales -->
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>