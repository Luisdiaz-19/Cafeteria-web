<?php
session_start();
require_once("../models/models_admin.php");

// Validar sesión de cliente
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "cliente") {
    header("Location: login_prueba.php");
    exit();
}

$id_cliente = intval($_SESSION["clientes"]["id"]);

// Mensaje opcional
if (!empty($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
}

// Obtener ventas (pedidos) del cliente
$stmt = $conn->prepare("SELECT id_ventas, fecha, estado, total FROM ventas WHERE id_cliente = ? ORDER BY fecha DESC");
$stmt->bind_param("i", $id_cliente);
$stmt->execute();
$ventas = $stmt->get_result();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mis Pedidos - Cafetería</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
<link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
<link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
<link rel="stylesheet" href="../dist/assets/css/app.css">
<link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../styles/mis_pedidos.css">
</head>
<body>

 <div id="app" class="layout-wrapper">
  <?php include "includes/lateralside.php"; ?>

  <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
    <?php include "includes/header.php"; ?>

    <div class="main-content" class="flex-grow-1 p-4">
  <h3 class="header-title">Mis Pedidos, <?= htmlspecialchars($_SESSION["clientes"]["nombre"]) ?> ☕</h3>
  <p>Historial de compras y detalle de cada pedido.</p>
  <hr>

  <?php if (!empty($mensaje)): ?>
    <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
  <?php endif; ?>

  <?php if ($ventas && $ventas->num_rows > 0): ?>
    <div class="accordion" id="ventasAccordion">
      <?php while ($venta = $ventas->fetch_assoc()): ?>
        <?php
          $id_venta = intval($venta['id_ventas']);
          // Obtener detalles de la venta
          $stmtDet = $conn->prepare("SELECT d.cantidad, d.precio_unitario, p.nombre 
                                     FROM detalles_venta d 
                                     JOIN producto p ON d.id_producto = p.id_producto 
                                     WHERE d.id_ventas = ?");
          $stmtDet->bind_param("i", $id_venta);
          $stmtDet->execute();
          $detalles = $stmtDet->get_result();
        ?>
        <div class="accordion-item">
          <h2 class="accordion-header" id="heading<?= $id_venta ?>">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $id_venta ?>" aria-expanded="false">
              Pedido #<?= $id_venta ?> — <?= $venta['fecha'] ?> (<?= htmlspecialchars($venta['estado']) ?>) — Total: $<?= number_format($venta['total'], 2) ?>
            </button>
          </h2>
          <div id="collapse<?= $id_venta ?>" class="accordion-collapse collapse">
            <div class="accordion-body">
              <table class="table table-sm">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th>Cantidad</th>
                    <th>Precio</th>
                    <th>Subtotal</th>
                  </tr>
                </thead>
                <tbody>
                  <?php while ($det = $detalles->fetch_assoc()): 
                      $subtotal = $det['cantidad'] * $det['precio_unitario'];
                  ?>
                    <tr>
                      <td><?= htmlspecialchars($det['nombre']) ?></td>
                      <td><?= intval($det['cantidad']) ?></td>
                      <td>$<?= number_format($det['precio_unitario'], 2) ?></td>
                      <td>$<?= number_format($subtotal, 2) ?></td>
                    </tr>
                  <?php endwhile; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <?php $stmtDet->close(); ?>
      <?php endwhile; ?>
    </div>
  <?php else: ?>
    <div class="card p-4">
      <p>No tienes pedidos registrados. <a href="dashboard_cliente.php">Ir al menú</a></p>
    </div>
  <?php endif; ?>
</div>
<?php include "includes/footer.php"; ?>
  </div>
</div>

<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>
</body>
</html>
