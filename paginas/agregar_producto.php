<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();

// Validar sesión y rol
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

// Conexión
require_once("../models/models_admin.php");

// Obtener categorías
$categorias = $conn->query("SELECT id_categoria, nombre FROM categorias");

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_producto'])) {
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $id_categoria = intval($_POST['id_categoria']);

    // Imagen
    $imagen = null;
    if (!empty($_FILES['imagen']['name'])) {
        $dir = "uploads/";
        if (!file_exists($dir)) mkdir($dir, 0777, true);
        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaArchivo = $dir . $nombreArchivo;
        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaArchivo)) {
            $imagen = $rutaArchivo;
        }
    }

    $sql = "INSERT INTO producto (nombre, descripcion, precio, stock, imagen, id_categoria) 
            VALUES ('$nombre', '$descripcion', $precio, $stock, " . ($imagen ? "'$imagen'" : "NULL") . ", $id_categoria)";
    if ($conn->query($sql)) {
        $_SESSION['mensaje'] = "✅ Producto agregado correctamente.";
    } else {
        $_SESSION['mensaje'] = "❌ Error: " . $conn->error;
    }
    header("Location: agregar_producto.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Producto | Cafetería Unicaribe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
  <link rel="shortcut icon" href="../dist/assets/images/favicon.svg" type="image/x-icon">
</head>
<body>
  <div id="app" class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
      <?php include "includes/header.php"; ?>

      <div id="main-content" class="flex-grow-1 p-4">
        <div class="page-heading mb-4">
          <h3>Agregar Nuevo Producto</h3>
          <p class="text-muted">Registre los datos de un nuevo producto en la Cafetería Universitaria.</p>
        </div>

        <!-- Mensaje -->
        <?php if (isset($_SESSION['mensaje'])): ?>
          <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?= $_SESSION['mensaje'] ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>
          <?php unset($_SESSION['mensaje']); ?>
        <?php endif; ?>

        <!-- Formulario -->
        <div class="card shadow-sm">
          <div class="card-header bg-light">
            <h5 class="card-title mb-0"><i class="bi bi-bag-plus me-2 text-primary"></i>Datos del Producto</h5>
          </div>
          <div class="card-body">
            <form method="POST" enctype="multipart/form-data">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="nombre" class="form-label fw-bold">Nombre del producto</label>
                  <input type="text" name="nombre" id="nombre" class="form-control" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="id_categoria" class="form-label fw-bold">Categoría</label>
                  <select name="id_categoria" id="id_categoria" class="form-select" required>
                    <option value="">Seleccione una categoría</option>
                    <?php while ($cat = $categorias->fetch_assoc()): ?>
                      <option value="<?= $cat['id_categoria'] ?>"><?= htmlspecialchars($cat['nombre']) ?></option>
                    <?php endwhile; ?>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label for="descripcion" class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion" id="descripcion" rows="3" class="form-control" required></textarea>
              </div>

              <div class="row">
                <div class="col-md-4 mb-3">
                  <label for="precio" class="form-label fw-bold">Precio ($)</label>
                  <input type="number" step="0.01" name="precio" id="precio" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label for="stock" class="form-label fw-bold">Stock</label>
                  <input type="number" name="stock" id="stock" class="form-control" required>
                </div>
                <div class="col-md-4 mb-3">
                  <label for="imagen" class="form-label fw-bold">Imagen del producto</label>
                  <input type="file" name="imagen" id="imagen" class="form-control">
                </div>
              </div>

              <div class="mt-3 text-end">
                <button type="submit" name="agregar_producto" class="btn btn-primary">
                  <i class="bi bi-save me-2"></i>Guardar Producto
                </button>
              </div>
            </form>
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
