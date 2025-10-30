<?php
session_start();

// Validar sesión y rol
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

// Conexión a la base de datos
require_once("../models/models_admin.php");

// =====================
// Obtener todas las categorías con conteo de productos
// =====================
$sql_categorias = "SELECT c.id_categoria, c.nombre, c.descripcion, 
                   COUNT(p.id_producto) AS total_productos
                   FROM categorias c 
                   LEFT JOIN producto p ON c.id_categoria = p.id_categoria 
                   GROUP BY c.id_categoria, c.nombre, c.descripcion
                   ORDER BY c.nombre ASC";
$result_categorias = $conn->query($sql_categorias);

// =====================
// Si se selecciona una categoría, obtener sus productos
// =====================
$categoria_seleccionada = null;
$productos_categoria = null;

if (isset($_GET['categoria']) && is_numeric($_GET['categoria'])) {
    $id_categoria = intval($_GET['categoria']);
    $cat_info = $conn->query("SELECT nombre, descripcion FROM categorias WHERE id_categoria = $id_categoria");
    $categoria_seleccionada = $cat_info->fetch_assoc();

    $productos_categoria = $conn->query("SELECT id_producto, nombre, descripcion, precio, stock, imagen 
                                         FROM producto WHERE id_categoria = $id_categoria 
                                         ORDER BY nombre ASC");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Categorías - Cafetería Unicaribe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  
  <!-- Estilos -->
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
  <link rel="stylesheet" href="../dist/assets/css/categorias.css">

</head>
<body>

<div id="app" class="layout-wrapper">
  <?php include "includes/lateralside.php"; ?>

  <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
    <?php include "includes/header.php"; ?>

    <div id="main-content" class="flex-grow-1 p-4">

      <?php if (!$categoria_seleccionada): ?>
        <h3 class="header-title"><i class="bi bi-tags"></i> Categorías de Productos</h3>
        <hr>
        <p class="text-muted mb-4">Haz clic en una categoría para ver sus productos.</p>

        <div class="row">
          <?php if ($result_categorias && $result_categorias->num_rows > 0): ?>
            <?php while ($cat = $result_categorias->fetch_assoc()): ?>
              <div class="col-md-4 col-lg-3 mb-4">
                <div class="category-card p-4 text-center h-100" onclick="window.location.href='ver_categoria.php?categoria=<?= $cat['id_categoria'] ?>'">
                  <div class="category-icon mb-2">
                    <i class="bi bi-cup-hot fs-3 text-coffee"></i>
                  </div>
                  <h5 class="fw-bold"><?= htmlspecialchars($cat['nombre']) ?></h5>
                  <p class="text-muted small"><?= htmlspecialchars($cat['descripcion']) ?></p>
                  <div class="d-flex justify-content-between align-items-center mt-3">
                    <span class="badge bg-primary"><?= $cat['total_productos'] ?> productos</span>
                    <i class="bi bi-arrow-right text-muted"></i>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5">
              <i class="bi bi-tags fs-1 text-muted"></i>
              <h4 class="text-muted mt-3">No hay categorías registradas</h4>
              <a href="agregar_categoria.php" class="btn btn-coffee mt-2">
                <i class="bi bi-plus-circle"></i> Agregar Categoría
              </a>
            </div>
          <?php endif; ?>
        </div>

      <?php else: ?>
        <div class="d-flex justify-content-between align-items-center mb-4">
          <div>
            <h3 class="header-title"><i class="bi bi-tag"></i> <?= htmlspecialchars($categoria_seleccionada['nombre']) ?></h3>
            <p class="text-muted"><?= htmlspecialchars($categoria_seleccionada['descripcion']) ?></p>
          </div>
          <div>
            <a href="ver_categoria.php" class="btn btn-outline-secondary me-2">
              <i class="bi bi-arrow-left"></i> Volver
            </a>
            <a href="dashboard_admin.php" class="btn btn-coffee">
              <i class="bi bi-house-door"></i> Dashboard
            </a>
          </div>
        </div>

        <div class="row">
          <?php if ($productos_categoria && $productos_categoria->num_rows > 0): ?>
            <?php while ($p = $productos_categoria->fetch_assoc()): ?>
              <?php
                $stock = $p['stock'];
                if ($stock == 0) { $class = 'stock-low'; $txt = 'Agotado'; }
                elseif ($stock <= 5) { $class = 'stock-low'; $txt = 'Bajo'; }
                elseif ($stock <= 15) { $class = 'stock-medium'; $txt = 'Medio'; }
                else { $class = 'stock-high'; $txt = 'Alto'; }
              ?>
              <div class="col-md-6 col-lg-4 mb-4">
                <div class="product-card p-3 position-relative h-100">
                  <span class="stock-badge <?= $class ?>"><?= $txt ?></span>
                  
                  <div class="text-center mb-3">
                    <?php if (!empty($p['imagen'])): ?>
                      <img src="<?= htmlspecialchars($p['imagen']) ?>" class="rounded" width="100" height="100" alt="Producto">
                    <?php else: ?>
                      <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width:100px;height:100px;margin:auto;">
                        <i class="bi bi-image text-muted fs-2"></i>
                      </div>
                    <?php endif; ?>
                  </div>

                  <h6 class="fw-bold"><?= htmlspecialchars($p['nombre']) ?></h6>
                  <p class="text-muted small"><?= htmlspecialchars($p['descripcion']) ?></p>
                  <div class="d-flex justify-content-between align-items-center mt-2">
                    <span class="fw-bold text-success">$<?= number_format($p['precio'], 2) ?></span>
                    <span class="text-muted small"><?= $p['stock'] ?> unidades</span>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5">
              <i class="bi bi-box-seam fs-1 text-muted"></i>
              <h4 class="text-muted mt-3">No hay productos en esta categoría</h4>
              <p class="text-muted">Puedes agregar productos desde el panel de administración</p>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php include "includes/footer.php"; ?>
  </div>
</div>

<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>

<script src="../dist/assets/js/ver_categoria.js"></script>
</body>
</html>
