<?php
session_start();
require_once("../models/models_admin.php");

// Validar sesión de cliente
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "cliente") {
    header("Location: login_prueba.php");
    exit();
}

// Inicializar carrito si no existe
if (!isset($_SESSION["carrito"]) || !is_array($_SESSION["carrito"])) {
    $_SESSION["carrito"] = [];
}

// AGREGAR producto
if (isset($_GET['add'])) {
    $id_producto = intval($_GET['add']);
    if ($id_producto > 0) {
        $stmt = $conn->prepare("SELECT id_producto, nombre, precio, stock, imagen FROM producto WHERE id_producto = ? LIMIT 1");
        $stmt->bind_param("i", $id_producto);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows > 0) {
            $prod = $res->fetch_assoc();
            if (intval($prod['stock']) > 0) {
                if (isset($_SESSION['carrito'][$id_producto])) {
                    $nueva = $_SESSION['carrito'][$id_producto]['cantidad'] + 1;
                    $_SESSION['carrito'][$id_producto]['cantidad'] = min($nueva, intval($prod['stock']));
                } else {
                    $_SESSION['carrito'][$id_producto] = [
                        'id' => $prod['id_producto'],
                        'nombre' => $prod['nombre'],
                        'precio' => floatval($prod['precio']),
                        'cantidad' => 1,
                        'imagen' => $prod['imagen']
                    ];
                }
            } else {
                $_SESSION['mensaje'] = "❌ Stock insuficiente para '" . htmlspecialchars($prod['nombre']) . "'.";
            }
        }
        $stmt->close();
    }
    header("Location: carrito.php");
    exit();
}

// REMOVER producto
if (isset($_GET['remove'])) {
    $id_producto = intval($_GET['remove']);
    unset($_SESSION['carrito'][$id_producto]);
    header("Location: carrito.php");
    exit();
}

// VACIAR carrito
if (isset($_GET['empty'])) {
    $_SESSION['carrito'] = [];
    header("Location: carrito.php");
    exit();
}

// ACTUALIZAR cantidades
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['cantidades']) && is_array($_POST['cantidades'])) {
        foreach ($_POST['cantidades'] as $id => $qty) {
            $id = intval($id);
            $qty = max(1, intval($qty));
            if (isset($_SESSION['carrito'][$id])) {
                $stmt = $conn->prepare("SELECT stock FROM producto WHERE id_producto = ? LIMIT 1");
                $stmt->bind_param("i", $id);
                $stmt->execute();
                $res = $stmt->get_result();
                $r = $res ? $res->fetch_assoc() : null;
                $stmt->close();

                $stockDisponible = $r ? intval($r['stock']) : 0;
                if ($stockDisponible >= $qty && $stockDisponible > 0) {
                    $_SESSION['carrito'][$id]['cantidad'] = $qty;
                } else {
                    $_SESSION['carrito'][$id]['cantidad'] = max(1, $stockDisponible);
                    $_SESSION['mensaje'] = "⚠️ La cantidad de '" . ($_SESSION['carrito'][$id]['nombre'] ?? 'producto') . "' se ajustó por stock disponible.";
                }
            }
        }
    }
    header("Location: carrito.php");
    exit();
}

// CONFIRMAR compra
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    if (empty($_SESSION['carrito'])) {
        $error = "Tu carrito está vacío.";
    } else {
        header("Location: pago.php");
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Mi Carrito | Cafetería Universitaria</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Estilos del dashboard -->
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  
</head>
<body>
  <div id="app" class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
      <?php include "includes/header.php"; ?>

      <main id="main-content" class="flex-grow-1 p-4">
        <div class="page-heading">
          <h3>🛒 Mi Carrito</h3>
          <p class="text-muted">Revisa los productos seleccionados y confirma tu compra.</p>
        </div>

        <?php if (!empty($error)): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($_SESSION['mensaje'])): ?>
          <div class="alert alert-info"><?= htmlspecialchars($_SESSION['mensaje']) ?></div>
          <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <?php if (empty($_SESSION['carrito'])): ?>
          <div class="card p-4 text-center">
            <h5>🪹 Tu carrito está vacío</h5>
            <a href="dashboard_cliente.php" class="btn btn-coffee mt-3"><i class="fas fa-arrow-left"></i> Volver al menú</a>
          </div>
        <?php else: ?>
          <form method="post" action="carrito.php">
            <div class="card p-3 mb-3">
              <table class="table align-middle">
                <thead>
                  <tr>
                    <th>Producto</th>
                    <th>Precio</th>
                    <th>Cantidad</th>
                    <th>Subtotal</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                  <?php $total = 0; ?>
                  <?php foreach ($_SESSION['carrito'] as $item): 
                      $subtotal = $item['precio'] * $item['cantidad'];
                      $total += $subtotal;
                  ?>
                  <tr>
                    <td>
                      <div class="d-flex align-items-center">
                        <img src="<?= htmlspecialchars($item['imagen'] ?: '../imagenes/default.jpg') ?>" class="producto-img me-3" alt="">
                        <strong><?= htmlspecialchars($item['nombre']) ?></strong>
                      </div>
                    </td>
                    <td>$<?= number_format($item['precio'], 2) ?></td>
                    <td style="width:120px;">
                      <input type="number" name="cantidades[<?= $item['id'] ?>]" value="<?= $item['cantidad'] ?>" min="1" class="form-control">
                    </td>
                    <td>$<?= number_format($subtotal, 2) ?></td>
                    <td>
                      <a href="carrito.php?remove=<?= $item['id'] ?>" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></a>
                    </td>
                  </tr>
                  <?php endforeach; ?>
                  <tr>
                    <th colspan="3" class="text-end">Total</th>
                    <th>$<?= number_format($total, 2) ?></th>
                    <th></th>
                  </tr>
                </tbody>
              </table>

              <div class="d-flex justify-content-between">
                <div>
                  <a href="carrito.php?empty=1" class="btn btn-warning"><i class="fas fa-times"></i> Vaciar carrito</a>
                  <a href="dashboard_cliente.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Seguir comprando</a>
                </div>
                <div>
                  <button type="submit" name="update_cart" class="btn btn-outline-secondary me-2">Actualizar cantidades</button>
                  <button type="submit" name="confirmar" class="btn btn-coffee"><i class="fas fa-check"></i> Confirmar compra</button>
                </div>
              </div>
            </div>
          </form>
        <?php endif; ?>
      </main>

      <?php include "includes/footer.php"; ?>
    </div>
  </div>

  <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../dist/assets/js/main.js"></script>
</body>
</html>
