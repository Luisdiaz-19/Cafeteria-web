<?php
session_start();
require_once("../models/models_admin.php");

// Validar sesión de cliente
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "cliente") {
    header("Location: login_prueba.php");
    exit();
}

// Redirigir si el carrito está vacío
if (!isset($_SESSION['carrito']) || empty($_SESSION['carrito'])) {
    $_SESSION['mensaje'] = "Tu carrito está vacío.";
    header("Location: carrito.php");
    exit();
}

$error = '';
$mensaje = '';

// Calcular total del carrito
$total_carrito = 0;
foreach ($_SESSION['carrito'] as $item) {
    $total_carrito += $item['precio'] * $item['cantidad'];
}

// Procesar pago local (efectivo o crédito)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['metodo_pago'])) {
    $metodo = $_POST['metodo_pago'];
    $id_cliente = intval($_SESSION['clientes']['id']);
    $fecha = date("Y-m-d H:i:s");
    $total = $total_carrito;

    $conn->begin_transaction();
    try {
        $estado = ($metodo === 'efectivo') ? 'pendiente' : 'completado';

        $stmtVenta = $conn->prepare("INSERT INTO ventas (fecha, estado, total, id_cliente, metodo_pago) VALUES (?, ?, ?, ?, ?)");
        $stmtVenta->bind_param("ssdss", $fecha, $estado, $total, $id_cliente, $metodo);
        if (!$stmtVenta->execute()) {
            throw new Exception("Error al crear venta: " . $stmtVenta->error);
        }
        $id_venta = $conn->insert_id;
        $stmtVenta->close();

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

            $stmtUpdateStock->bind_param("iii", $cantidad, $pid, $cantidad);
            $stmtUpdateStock->execute();
            if ($stmtUpdateStock->affected_rows === 0) {
                throw new Exception("No se pudo actualizar stock para '" . ($item['nombre'] ?? 'producto') . "'.");
            }
        }

        $conn->commit();
        $_SESSION['carrito'] = [];
        $mensaje = "✅ Pago con '$metodo' registrado correctamente. Venta #$id_venta.";

    } catch (Exception $e) {
        $conn->rollback();
        $error = "Error procesando la compra: " . $e->getMessage();
    } finally {
        if (isset($stmtDetalle)) $stmtDetalle->close();
        if (isset($stmtUpdateStock)) $stmtUpdateStock->close();
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Pagar - Cafetería</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
<link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
<link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
<link rel="stylesheet" href="../dist/assets/css/app.css">
<link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="../styles/pago.css">

<!-- SDK PayPal y ePayco -->
<script src="https://www.paypal.com/sdk/js?client-id=AS4_YD1jUHqk94bL3fJ8y8X6gjNp5GBnThRMtXMp_AU-ysjWCvkky8xVUTGi2wrBRHcdw3fXDC9kuP2k&currency=USD"></script>
<script src="https://checkout.epayco.co/checkout.js"></script>
</head>

<body>
<div id="app" class="layout-wrapper">
  <?php include "includes/lateralside.php"; ?>

  <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
    <?php include "includes/header.php"; ?>

    <div class="main-content p-4 flex-grow-1">
      <h3 class="header-title">Resumen de tu Compra</h3>
      <p class="small-muted">Confirma los detalles de tu pedido y selecciona un método de pago.</p>
      <hr>

      <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <?php if (!empty($mensaje)): ?>
          <div class="alert alert-success"><?= htmlspecialchars($mensaje) ?></div>
          <a href="dashboard_cliente.php" class="btn btn-coffee mt-3"><i class="fas fa-home"></i> Volver al menú</a>
      <?php else: ?>

      <div class="card card-summary mb-4">
        <h5><i class="fas fa-shopping-cart"></i> Productos en tu carrito</h5>
        <table class="table mt-3">
          <thead>
            <tr>
              <th>Producto</th>
              <th>Precio</th>
              <th>Cantidad</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($_SESSION['carrito'] as $item): ?>
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <img src="<?= htmlspecialchars($item['imagen'] ?: '../imagenes/default.jpg') ?>" alt="" class="producto-img me-2">
                  <span><?= htmlspecialchars($item['nombre']) ?></span>
                </div>
              </td>
              <td>$<?= number_format($item['precio'], 0, "", ".") ?></td>
              <td><?= $item['cantidad'] ?></td>
              <td>$<?= number_format($item['precio'] * $item['cantidad'], 0, "", ".") ?></td>
            </tr>
            <?php endforeach; ?>
            <tr>
              <th colspan="3" class="text-end">Total</th>
              <th>$<?= number_format($total_carrito, 0, "", ".") ?></th>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- MENU DESPLEGABLE DE MÉTODOS -->
      <h5><i class="fas fa-credit-card"></i> Selecciona tu método de pago</h5>
      <select id="metodoPrincipal" class="form-select w-50 mb-3">
        <option value="">-- Selecciona una opción --</option>
        <option value="transferencia">Transferencia</option>
        <option value="tarjeta">Tarjeta</option>
        <option value="efectivo">Efectivo</option>
        <option value="credito">Crédito</option>
      </select>

      <div id="contenedor-submetodos" style="display:none;">
        <!-- Transferencia -->
        <div id="transferencia" class="submetodo" style="display:none;">
          <h6><i class="fas fa-university"></i> Métodos de Transferencia</h6>
          <button id="btnPayPal" class="btn btn-primary m-2"><i class="fab fa-paypal"></i> PayPal</button>
          <button id="btnNequi" class="btn btn-info m-2"><i class="fas fa-mobile-alt"></i> Nequi</button>

          <!-- BOTÓN EPAYCO CORRECTAMENTE IMPLEMENTADO -->
          <!-- =====================================================================
          ///////////   Este es su botón de Pago Abierto ePayco   ///////////
        ===================================================================== -->
        <form id="frm_ePaycoCheckoutOpen" 
              name="frm_ePaycoCheckoutOpen" 
              method="POST" 
              action="https://secure.payco.co/checkoutopen.php">
            
              <input name="p_cust_id_cliente" type="hidden" value="1566283"/>
              <input name="p_key" type="hidden" value="d101b87a86035490af5a50d8267a09af7de51b00"/>
              <input name="p_id_factura" type="hidden" value=""/>
              <input name="p_description" type="hidden" value="quieres pagar por epayco"/>
              <input name="p_detalle" type="hidden" value="realizar pago del producto seleccionados"/>
              <input name="p_referencia" type="hidden" value="CAFUNI2025"/>
              <input name="p_test_request" type="hidden" value="false"/>
              <input name="p_url_respuesta" type="hidden" value=""/>
              <input name="p_url_confirmacion" type="hidden" value=""/>
              <input type="image" id="imagen" src="https://multimedia.epayco.co/dashboard/btns/btn5.png" alt=""/>
              <input type="hidden" id="idboton" name="idboton" value="c1f6b942-58dc-4e32-9680-287d73d97c0d"/>
                                
        </form> <!-- ================================================================== -->

          <div id="paypal-button-container" class="mt-3" style="display:none;"></div>
        </div>

        <!-- Tarjeta -->
        <div id="tarjeta" class="submetodo" style="display:none;">
          <h6><i class="fas fa-credit-card"></i> Pago con Tarjeta</h6>
          <p>Selecciona el botón de ePayco arriba para pagar con tu tarjeta.</p>
        </div>

        <!-- Efectivo -->
        <div id="efectivo" class="submetodo" style="display:none;">
          <form method="post">
            <p>Tu pedido se marcará como <strong>pendiente</strong> hasta que canceles en caja.</p>
            <button type="submit" name="metodo_pago" value="efectivo" class="btn btn-success">
              <i class="fas fa-money-bill-wave"></i> Confirmar pedido en efectivo
            </button>
          </form>
        </div>

        <!-- Crédito -->
        <div id="credito" class="submetodo" style="display:none;">
          <p>Solicita crédito directamente en la cafetería.</p>
        </div>
      </div>

      <?php endif; ?>
    </div>

    <?php include "includes/footer.php"; ?>
  </div>
</div>

<script>
// Mostrar submenús según selección
document.getElementById("metodoPrincipal").addEventListener("change", function() {
  document.querySelectorAll(".submetodo").forEach(div => div.style.display = "none");
  const val = this.value;
  document.getElementById("contenedor-submetodos").style.display = val ? "block" : "none";
  if (val) document.getElementById(val).style.display = "block";
});

// PayPal
document.getElementById("btnPayPal").addEventListener("click", function(){
  document.getElementById("paypal-button-container").style.display = "block";
  paypal.Buttons({
    createOrder: function(data, actions) {
      return actions.order.create({
        purchase_units: [{
          amount: { value: '<?= number_format($total_carrito / 4000, 2, ".", "") ?>' },
          description: 'Compra Cafetería - Cliente <?= $_SESSION["clientes"]["id"] ?>'
        }]
      });
    },
    onApprove: function(data, actions) {
      return actions.order.capture().then(function(details) {
        alert("✅ Pago completado con PayPal: " + details.id);
        window.location.href = "dashboard_cliente.php";
      });
    }
  }).render("#paypal-button-container");
});

// Nequi
document.getElementById("btnNequi").addEventListener("click", ()=>{
  alert("Redirigiendo al portal de Nequi...");
  window.open("https://recarga.nequi.com.co/bdigitalpsl", "_blank");
});
</script>

<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>
</body>
</html>