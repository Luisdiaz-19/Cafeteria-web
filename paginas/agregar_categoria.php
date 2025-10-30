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

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['agregar_categoria'])) {
    $nombre = $conn->real_escape_string(trim($_POST['nombre']));
    $descripcion = $conn->real_escape_string(trim($_POST['descripcion']));

    if (!empty($nombre)) {
        $sql = "INSERT INTO categorias (nombre, descripcion) VALUES ('$nombre', '$descripcion')";
        if ($conn->query($sql)) {
            $_SESSION['mensaje'] = "✅ Categoría agregada correctamente.";
        } else {
            $_SESSION['mensaje'] = "❌ Error al agregar categoría: " . $conn->error;
        }
    } else {
        $_SESSION['mensaje'] = "⚠️ El nombre de la categoría es obligatorio.";
    }

    header("Location: agregar_categoria.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Agregar Categoría | Cafetería Unicaribe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Estilos -->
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

    <div id="main-content"  class="flex-grow-1 p-4">
      <div class="page-heading mb-4">
        <h3 class="header-title"><i class="bi bi-tags me-2"></i>Agregar Nueva Categoría</h3>
        <p class="text-muted">Registra una nueva categoría para los productos de la cafetería.</p>
      </div>

      <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
          <?= $_SESSION['mensaje'] ?>
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['mensaje']); ?>
      <?php endif; ?>

      <div class="card shadow-sm">
        <div class="card-header bg-light">
          <h5 class="card-title mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Datos de la Categoría</h5>
        </div>

        <div class="card-body">
          <form method="POST" novalidate>
            <div class="row">
              <div class="col-md-6 mb-3">
                <label for="nombre" class="form-label fw-bold">Nombre de la categoría <span class="text-danger">*</span></label>
                <input type="text" name="nombre" id="nombre" class="form-control" required>
              </div>

              <div class="col-md-6 mb-3">
                <label for="descripcion" class="form-label fw-bold">Descripción</label>
                <textarea name="descripcion" id="descripcion" class="form-control" rows="2"></textarea>
              </div>
            </div>

            <div class="text-end mt-3">
              <button type="submit" name="agregar_categoria" class="btn btn-primary">
                <i class="bi bi-save me-2"></i>Guardar Categoría
              </button>
              <a href="ver_categoria.php" class="btn btn-secondary">
                <i class="bi bi-arrow-left-circle me-2"></i>Volver
              </a>
            </div>
          </form>
        </div>
      </div>
    </div>

    <?php include "includes/footer.php"; ?>
  </div>
</div>

<!-- Scripts -->
<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>

<script src="../dist/assets/js/alerta-auto-agre-cat.js"></script>

</body>
</html>
