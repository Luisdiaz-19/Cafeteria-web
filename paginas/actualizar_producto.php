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

// Obtener categorías
$categorias = $conn->query("SELECT id_categoria, nombre FROM categorias");

// ============================
// 1. Cargar datos del producto
// ============================
$producto = null;
if (isset($_GET['id'])) {
    $id_producto = intval($_GET['id']);
    $res = $conn->query("SELECT * FROM producto WHERE id_producto = $id_producto");
    $producto = $res->fetch_assoc();
}

// ============================
// 2. Actualizar producto
// ============================
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_producto'])) {
    $id_producto = intval($_POST['id_producto']);
    $nombre = $conn->real_escape_string($_POST['nombre']);
    $descripcion = $conn->real_escape_string($_POST['descripcion']);
    $precio = floatval($_POST['precio']);
    $stock = intval($_POST['stock']);
    $id_categoria = intval($_POST['id_categoria']);

    // Manejo de imagen (si se sube una nueva)
    $imagen_sql = "";
    if (!empty($_FILES['imagen']['name'])) {
        $directorio = "uploads/";
        if (!file_exists($directorio)) {
            mkdir($directorio, 0777, true);
        }
        $nombreArchivo = time() . "_" . basename($_FILES["imagen"]["name"]);
        $rutaArchivo = $directorio . $nombreArchivo;

        if (move_uploaded_file($_FILES["imagen"]["tmp_name"], $rutaArchivo)) {
            $imagen_sql = ", imagen = '$rutaArchivo'";
        }
    }

    $sql = "UPDATE producto 
            SET nombre = '$nombre',
                descripcion = '$descripcion',
                precio = $precio,
                stock = $stock,
                id_categoria = $id_categoria
                $imagen_sql
            WHERE id_producto = $id_producto";

    if ($conn->query($sql)) {
        $_SESSION['mensaje'] = "✅ Producto actualizado correctamente.";
    } else {
        $_SESSION['mensaje'] = "❌ Error al actualizar: " . $conn->error;
    }

    header("Location: actualizar_producto.php?id=$id_producto");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Actualizar Producto - Cafetería Unicaribe</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Estilos del sistema -->
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
  <link rel="shortcut icon" href="../dist/assets/images/favicon.svg" type="image/x-icon">
</head>
<body>

<div id="app">
  <?php include "includes/lateralside.php"; ?>

  <div id="main" class="layout-navbar">
    <?php include "includes/header.php"; ?>

    <div id="main-content">
      <div class="page-heading mb-4">
      <h3 class="header-title">Actualizar Producto ☕</h3>
      <p>Modifique los datos del producto seleccionado.</p>
      <hr>
      </div>

      <?php if (isset($_SESSION['mensaje'])): ?>
        <div class="alert alert-info"><?= $_SESSION['mensaje'] ?></div>
        <?php unset($_SESSION['mensaje']); ?>
      <?php endif; ?>

      <?php if ($producto): ?>
      <div class="card p-4 shadow-sm">
        <h5><i class="bi bi-pencil-square me-2"></i>Datos del Producto</h5>

        <form method="POST" enctype="multipart/form-data" class="mt-3">
          <input type="hidden" name="id_producto" value="<?= $producto['id_producto'] ?>">

          <div class="mb-3">
            <label for="nombre" class="form-label fw-bold">Nombre del producto</label>
            <input type="text" name="nombre" id="nombre" class="form-control" 
                   value="<?= htmlspecialchars($producto['nombre']) ?>" required>
          </div>

          <div class="mb-3">
            <label for="descripcion" class="form-label fw-bold">Descripción</label>
            <textarea name="descripcion" id="descripcion" class="form-control" required><?= htmlspecialchars($producto['descripcion']) ?></textarea>
          </div>

          <div class="row">
            <div class="col-md-4 mb-3">
              <label for="precio" class="form-label fw-bold">Precio</label>
              <input type="number" step="0.01" name="precio" id="precio" class="form-control"
                     value="<?= $producto['precio'] ?>" required>
            </div>

            <div class="col-md-4 mb-3">
              <label for="stock" class="form-label fw-bold">Stock</label>
              <input type="number" name="stock" id="stock" class="form-control"
                     value="<?= $producto['stock'] ?>" required>
            </div>

            <div class="col-md-4 mb-3">
              <label for="id_categoria" class="form-label fw-bold">Categoría</label>
              <select name="id_categoria" id="id_categoria" class="form-select" required>
                <option value="">Seleccione una categoría</option>
                <?php 
                $categorias->data_seek(0);
                while ($cat = $categorias->fetch_assoc()): ?>
                  <option value="<?= $cat['id_categoria'] ?>" <?= ($producto['id_categoria'] == $cat['id_categoria']) ? "selected" : "" ?>>
                    <?= htmlspecialchars($cat['nombre']) ?>
                  </option>
                <?php endwhile; ?>
              </select>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-bold">Imagen actual</label><br>
            <?php if ($producto['imagen']): ?>
              <img src="<?= $producto['imagen'] ?>" alt="Imagen actual" class="rounded" style="max-width:120px;">
            <?php else: ?>
              <p class="text-muted">No hay imagen cargada</p>
            <?php endif; ?>
          </div>

          <div class="mb-3">
            <label for="imagen" class="form-label fw-bold">Cambiar Imagen</label>
            <input type="file" name="imagen" id="imagen" class="form-control">
          </div>

          <button type="submit" name="actualizar_producto" class="btn btn-primary">
            <i class="bi bi-save"></i> Guardar Cambios
          </button>
        </form>
      </div>
      <?php else: ?>
        <div class="alert alert-warning">⚠️ No se encontró el producto seleccionado.</div>
      <?php endif; ?>
    </div>

    <?php include "includes/footer.php"; ?>
  </div>
</div>

<script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
<script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
<script src="../dist/assets/js/main.js"></script>

<script src="../dist/assets/js/alerta-5-seg.js"></script>
</body>
</html>
