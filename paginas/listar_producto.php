<?php 
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Validar sesión y rol
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

// Conexión a la base de datos
require_once("../models/models_admin.php");

// =============================
// Eliminar producto (si se pide)
// =============================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);
    $conn->query("DELETE FROM producto WHERE id_producto = $id");
    $_SESSION['mensaje'] = "🗑️ Producto eliminado correctamente.";
    header("Location: listar_productos.php");
    exit();
}

// =============================
// Consultar productos
// =============================
$sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, c.nombre AS categoria
        FROM producto p
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria
        ORDER BY p.id_producto DESC";
$productos = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Lista de Productos | Cafetería Unicaribe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="shortcut icon" href="../dist/assets/images/favicon.svg" type="image/x-icon">
  
</head>
<body>
  <div id="app"class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
      <?php include "includes/header.php"; ?>

      <div id="main-content" class="flex-grow-1 p-4">
        <div class="page-heading mb-4">
          <h3><i class="bi bi-basket me-2 text-primary"></i>Lista de Productos</h3>
          <p class="text-muted">Gestione todos los productos registrados en la cafetería universitaria.</p>
        </div>

        <!-- Mensaje de sesión -->
        <?php if (isset($_SESSION['mensaje'])): ?>
          <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <div class="card shadow-sm">
          <div class="card-header bg-light d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0">
              <i class="bi bi-list-ul text-primary me-2"></i>Productos Registrados
            </h5>
            <a href="agregar_producto.php" class="btn btn-sm btn-primary">
              <i class="bi bi-plus-circle me-1"></i>Agregar nuevo
            </a>
          </div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-striped align-middle text-center">
                <thead class="table-primary">
                  <tr>
                    <th>ID</th>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Categoría</th>
                    <th>Precio</th>
                    <th>Stock</th>
                    <th>Acciones</th>
                  </tr>
                </thead>
                <tbody>
                  <?php if ($productos->num_rows > 0): ?>
                    <?php while ($p = $productos->fetch_assoc()): ?>
                      <tr>
                        <td><?= $p['id_producto'] ?></td>
                        <td>
                          <?php if ($p['imagen']): ?>
                            <img src="<?= htmlspecialchars($p['imagen']) ?>" alt="Imagen" class="thumb">
                          <?php else: ?>
                            <span class="text-muted">Sin imagen</span>
                          <?php endif; ?>
                        </td>
                        <td><?= htmlspecialchars($p['nombre']) ?></td>
                        <td><?= htmlspecialchars($p['descripcion']) ?></td>
                        <td><?= htmlspecialchars($p['categoria'] ?? "Sin categoría") ?></td>
                        <td>$<?= number_format($p['precio'], 2) ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td>
                          <a href="actualizar_producto.php?id=<?= $p['id_producto'] ?>" class="btn btn-sm btn-warning">
                            <i class="bi bi-pencil-square"></i>
                          </a>
                          <a href="listar_productos.php?eliminar=<?= $p['id_producto'] ?>" 
                             class="btn btn-sm btn-danger"
                             onclick="return confirm('¿Seguro que deseas eliminar este producto?');">
                            <i class="bi bi-trash3"></i>
                          </a>
                        </td>
                      </tr>
                    <?php endwhile; ?>
                  <?php else: ?>
                    <tr>
                      <td colspan="8" class="text-center text-muted">⚠️ No hay productos registrados.</td>
                    </tr>
                  <?php endif; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>

        
      </div>
      <?php include "includes/footer.php"; ?>
    </div>
  </div>

  <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../dist/assets/js/main.js"></script>
</body>
</html>
