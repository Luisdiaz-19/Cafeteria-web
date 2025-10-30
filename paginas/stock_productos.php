<?php 
session_start();

// Validar sesión
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

// Conexión BD
require_once("../models/models_admin.php");

// Consulta de productos con categoría
$sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, 
               c.nombre AS categoria_nombre 
        FROM producto p 
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria 
        ORDER BY p.stock ASC, p.nombre ASC";
$result = mysqli_query($conn, $sql);
if (!$result) {
    die("Error en la consulta: " . mysqli_error($conn));
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Stock de Productos - Panel Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap y estilos base -->
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
</head>

<body>
<div id="app" class="layout-wrapper">
  <?php include "includes/lateralside.php"; ?>

  <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
    <?php include "includes/header.php"; ?>

    <main id="main-content" class="flex-grow-1 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0"><i class="bi bi-box-seam"></i> Stock de Productos</h3>
        <a href="dashboard_admin.php" class="btn btn-outline-primary">
          <i class="bi bi-house"></i> Inicio
        </a>
      </div>

      <div class="card shadow-sm">
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-hover mb-0 align-middle">
              <thead class="table-dark text-center">
                <tr>
                  <th>Imagen</th>
                  <th>Producto</th>
                  <th>Categoría</th>
                  <th>Precio</th>
                  <th>Stock</th>
                  <th>Estado</th>
                </tr>
              </thead>
              <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>
                  <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <?php
                      $stock = (int)$row['stock'];
                      if ($stock == 0) {
                          $badge = "bg-danger"; $text = "Agotado"; $icon = "bi-x-circle";
                      } elseif ($stock <= 5) {
                          $badge = "bg-warning text-dark"; $text = "Stock Bajo"; $icon = "bi-exclamation-triangle";
                      } elseif ($stock <= 15) {
                          $badge = "bg-info text-dark"; $text = "Stock Medio"; $icon = "bi-dash-circle";
                      } else {
                          $badge = "bg-success"; $text = "Stock Alto"; $icon = "bi-check-circle";
                      }
                    ?>
                    <tr>
                      <td class="text-center">
                        <?php if (!empty($row['imagen'])): ?>
                          <img src="<?= htmlspecialchars($row['imagen']) ?>" width="50" height="50" class="rounded" alt="Producto">
                        <?php else: ?>
                          <i class="bi bi-image fs-3 text-muted"></i>
                        <?php endif; ?>
                      </td>
                      <td>
                        <strong><?= htmlspecialchars($row['nombre']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($row['descripcion']) ?></small>
                      </td>
                      <td class="text-center">
                        <span class="badge bg-secondary">
                          <?= htmlspecialchars($row['categoria_nombre'] ?? 'Sin categoría') ?>
                        </span>
                      </td>
                      <td class="text-center text-success fw-semibold">
                        $<?= number_format($row['precio'], 2) ?>
                      </td>
                      <td class="text-center"><?= $stock ?></td>
                      <td class="text-center">
                        <span class="badge <?= $badge ?>">
                          <i class="bi <?= $icon ?>"></i> <?= $text ?>
                        </span>
                      </td>
                    </tr>
                  <?php endwhile; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="6" class="text-center py-5">
                      <i class="bi bi-box2-heart fs-1 text-muted"></i>
                      <p class="mt-2 text-muted">No hay productos registrados</p>
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </main>

    <?php include "includes/footer.php"; ?>
  </div>
</div>


<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>
</body>
</html>
