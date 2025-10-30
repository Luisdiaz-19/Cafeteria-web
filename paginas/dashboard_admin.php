<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Validar sesión y rol
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

$nombreUsuario = htmlspecialchars($_SESSION['clientes']['nombre']);

// Conexión a la base de datos
require_once("../models/models_admin.php");

// Consultas
$total_productos   = $conn->query("SELECT COUNT(*) AS total FROM producto")->fetch_assoc()['total'];
$total_categorias  = $conn->query("SELECT COUNT(*) AS total FROM categorias")->fetch_assoc()['total'];
$total_ventas      = $conn->query("SELECT COUNT(*) AS total FROM ventas")->fetch_assoc()['total'];
$ingresos_totales  = $conn->query("SELECT COALESCE(SUM(total),0) AS suma FROM ventas")->fetch_assoc()['suma'];
$ventas_hoy        = $conn->query("SELECT COUNT(*) AS total FROM ventas WHERE DATE(fecha)=CURDATE()")->fetch_assoc()['total'];

$producto_top = $conn->query("
    SELECT p.nombre, SUM(d.cantidad) AS cantidad 
    FROM detalles_venta d 
    INNER JOIN producto p ON d.id_producto = p.id_producto 
    GROUP BY p.id_producto 
    ORDER BY cantidad DESC 
    LIMIT 1
")->fetch_assoc();

$ventas_dias = $conn->query("
    SELECT DATE(fecha) AS dia, COUNT(*) AS total
    FROM ventas
    WHERE fecha >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    GROUP BY DATE(fecha)
    ORDER BY dia ASC
");

$labels = [];
$valores = [];
while ($fila = $ventas_dias->fetch_assoc()) {
    $labels[] = $fila['dia'];
    $valores[] = $fila['total'];
}
$conn->close();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Administrador | Cafetería</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <!-- Contenedor principal -->
  <div id="app" class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
      <?php include "includes/header.php"; ?>

      <main id="main-content" class="flex-grow-1 p-4">
        <div class="page-heading">
          <h3>Panel de Administración</h3>
          <p class="text-muted">Resumen general de la Cafetería Universitaria</p>
        </div>

        <!-- Tarjetas de resumen -->
        <div class="row">
          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card shadow-sm">
              <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-primary text-white rounded-circle p-3 me-3">
                  <i class="bi bi-cup-hot fs-4"></i>
                </div>
                <div>
                  <h6 class="text-muted">Productos</h6>
                  <h5><?= $total_productos ?></h5>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card shadow-sm">
              <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-warning text-white rounded-circle p-3 me-3">
                  <i class="bi bi-tags fs-4"></i>
                </div>
                <div>
                  <h6 class="text-muted">Categorías</h6>
                  <h5><?= $total_categorias ?></h5>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card shadow-sm">
              <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-success text-white rounded-circle p-3 me-3">
                  <i class="bi bi-cart-check fs-4"></i>
                </div>
                <div>
                  <h6 class="text-muted">Total Ventas</h6>
                  <h5><?= $total_ventas ?></h5>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card shadow-sm">
              <div class="card-body d-flex align-items-center">
                <div class="stat-icon bg-danger text-white rounded-circle p-3 me-3">
                  <i class="bi bi-cash-stack fs-4"></i>
                </div>
                <div>
                  <h6 class="text-muted">Ingresos Totales</h6>
                  <h5>$<?= number_format($ingresos_totales, 2) ?></h5>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Más vendido y ventas de hoy -->
        <div class="row mt-4">
          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h6>Producto Más Vendido</h6>
                <p class="mt-3 mb-0">
                  <?php if ($producto_top): ?>
                    <strong><?= htmlspecialchars($producto_top['nombre']) ?></strong>
                    (<?= $producto_top['cantidad'] ?> ventas)
                  <?php else: ?>
                    Sin registros.
                  <?php endif; ?>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="card">
              <div class="card-body">
                <h6>Ventas de Hoy</h6>
                <p class="mt-3 mb-0"><?= $ventas_hoy ?> ventas registradas hoy.</p>
              </div>
            </div>
          </div>
        </div>

        <!-- Gráfico -->
        <div class="card mt-4 shadow-sm">
          <div class="card-header">
            <h6>Ventas de los últimos 7 días</h6>
          </div>
          <div class="card-body">
            <canvas id="ventasChart" height="100"></canvas>
          </div>
        </div>
      </main>

      <?php include "includes/footer.php"; ?>
    </div>
  </div>

  <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../dist/assets/js/main.js"></script>

  <!-- Archivo JS externo -->
  <script>
    const labels = <?= json_encode($labels) ?>;
    const valores = <?= json_encode($valores) ?>;
  </script>
  <script src="../dist/assets/js/dashboard_admin.js"></script>
</body>
</html>
