<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Validar sesión y rol
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "cliente") {
    header("Location: login_prueba.php");
    exit();
}

$nombreUsuario = htmlspecialchars($_SESSION['clientes']['nombre']);

require_once("../models/models_admin.php");

// Buscador
$busqueda = isset($_GET['q']) ? $conn->real_escape_string($_GET['q']) : "";

// Consulta de productos
$sql = "SELECT p.id_producto, p.nombre, p.descripcion, p.precio, p.stock, p.imagen, c.nombre AS categoria
        FROM producto p
        LEFT JOIN categorias c ON p.id_categoria = c.id_categoria";
if ($busqueda) {
    $sql .= " WHERE p.nombre LIKE '%$busqueda%' OR c.nombre LIKE '%$busqueda%'";
}
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Cliente | Cafetería Universitaria</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Estilos del tema -->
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
          <h3>Bienvenido, <?= $nombreUsuario ?> ☕</h3>
          <p class="text-muted">Explora los productos disponibles en nuestra cafetería universitaria.</p>
        </div>

        <!-- Buscador -->
        <form class="search-bar mb-4 d-flex" method="get" action="">
          <input type="text" name="q" class="form-control me-2" placeholder="Buscar producto o categoría..." value="<?= htmlspecialchars($busqueda) ?>">
          <button class="btn btn-coffee"><i class="fas fa-search"></i></button>
        </form>

        <!-- Grid de productos -->
        <div class="row">
          <?php if ($result && $result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card card-producto h-100">
                  <img src="<?= htmlspecialchars($row['imagen'] ?: 'default.jpg') ?>" alt="<?= htmlspecialchars($row['nombre']) ?>">
                  <div class="card-body">
                    <h5 class="card-title text-dark"><?= htmlspecialchars($row['nombre']) ?></h5>
                    <p class="text-muted mb-1"><i class="bi bi-tag"></i> <?= htmlspecialchars($row['categoria']) ?></p>
                    <p class="small text-secondary"><?= htmlspecialchars($row['descripcion']) ?></p>
                    <h6 class="text-success fw-bold">$<?= number_format($row['precio'], 2) ?></h6>
                  </div>
                  <div class="card-footer bg-white border-0 pb-3">
                    <a href="carrito.php?add=<?= $row['id_producto'] ?>" class="btn btn-coffee w-100">
                      <i class="fas fa-cart-plus"></i> Añadir al carrito
                    </a>
                  </div>
                </div>
              </div>
            <?php endwhile; ?>
          <?php else: ?>
            <div class="col-12 text-center py-5">
              <h6 class="text-muted">No se encontraron productos con ese nombre.</h6>
            </div>
          <?php endif; ?>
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
