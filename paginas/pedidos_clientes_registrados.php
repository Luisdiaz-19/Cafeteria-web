<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once("../models/models_admin.php");

// Validar sesión del ADMIN
if (!isset($_SESSION["clientes"]) || $_SESSION["clientes"]["rol"] !== "admin") {
    header("Location: login_prueba.php");
    exit();
}

// Búsqueda de pedidos
$busqueda = isset($_GET['busqueda']) ? trim($_GET['busqueda']) : '';

if ($busqueda !== '') {
    $sql = "SELECT v.id_ventas, v.fecha, v.estado, v.total, v.fecha_creacion, v.fecha_edicion, 
                   c.nombre AS nombre_cliente, c.correo AS correo_cliente
            FROM ventas v
            INNER JOIN clientes c ON v.id_cliente = c.id_cliente
            WHERE c.nombre LIKE ? OR c.correo LIKE ?
            ORDER BY v.fecha DESC";
    $stmt = $conn->prepare($sql);
    $like = "%$busqueda%";
    $stmt->bind_param("ss", $like, $like);
    $stmt->execute();
    $result = $stmt->get_result();
    $ventas = $result->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
} else {
    $sql = "SELECT v.id_ventas, v.fecha, v.estado, v.total, v.fecha_creacion, v.fecha_edicion, 
                   c.nombre AS nombre_cliente, c.correo AS correo_cliente
            FROM ventas v
            INNER JOIN clientes c ON v.id_cliente = c.id_cliente
            ORDER BY v.fecha DESC";
    $result = $conn->query($sql);
     $ventas = $result->fetch_all(MYSQLI_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Pedidos Realizados | Cafetería Unicaribe</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Recursos del template -->
    <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
    <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
    <link rel="stylesheet" href="../dist/assets/css/app.css">
    <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">
</head>
<body>
    <!-- Contenedor principal -->
    <div id="app" class="layout-wrapper">
        <?php include "includes/lateralside.php"; ?>

        <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
            <?php include "includes/header.php"; ?>

            <main id="main-content" class="flex-grow-1 p-4">
                <div class="page-heading">
                    <h3><i class="bi bi-receipt"></i> Pedidos Realizados</h3>
                    <p class="text-muted">Consulta y gestiona los pedidos de los clientes.</p>
                </div>

                <!-- Buscador -->
                <div class="card shadow-sm mb-4">
                    <div class="card-body">
                        <form class="row g-3" method="GET">
                            <div class="col-md-5">
                                <label for="busqueda" class="form-label">Buscar por nombre o correo</label>
                                <input 
                                    type="text" 
                                    name="busqueda" 
                                    id="busqueda"
                                    class="form-control" 
                                    placeholder="Ej: Juan Pérez o juan@..." 
                                    value="<?= htmlspecialchars($busqueda) ?>"
                                >
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button class="btn btn-primary w-100" type="submit">
                                    <i class="bi bi-search"></i> Buscar
                                </button>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <a href="pedidos_clientes_registrados.php" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-arrow-counterclockwise"></i> Limpiar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabla de pedidos -->
                <?php if (empty($ventas)): ?>
                    <div class="alert alert-info d-flex align-items-center">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        No se encontraron pedidos.
                    </div>
                <?php else: ?>
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover" id="tabla-pedidos">
                                    <thead>
                                        <tr>
                                            <th># Pedido</th>
                                            <th>Cliente</th>
                                            <th>Correo</th>
                                            <th>Fecha</th>
                                            <th>Total</th>
                                            <th>Estado</th>
                                            <th>Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($ventas as $venta): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($venta['id_ventas']) ?></td>
                                                <td><?= htmlspecialchars($venta['nombre_cliente']) ?></td>
                                                <td><?= htmlspecialchars($venta['correo_cliente']) ?></td>
                                                <td><?= htmlspecialchars($venta['fecha']) ?></td>
                                                <td>$<?= number_format($venta['total'], 2) ?></td>
                                                <td>
                                                    <?php
                                                        switch ($venta['estado']) {
                                                            case 'pendiente':
                                                                echo "<span class='badge bg-warning text-dark'><i class='bi bi-clock'></i> Pendiente</span>";
                                                                break;
                                                            case 'pagada':
                                                                echo "<span class='badge bg-success'><i class='bi bi-check-circle'></i> Pagada</span>";
                                                                break;
                                                            case 'cancelada':
                                                                echo "<span class='badge bg-danger'><i class='bi bi-x-circle'></i> Cancelada</span>";
                                                                break;
                                                            default:
                                                                echo "<span class='badge bg-secondary'>Desconocido</span>";
                                                        }
                                                    ?>
                                                </td>
                                                <td>
                                                    <button 
                                                        class="btn btn-outline-secondary btn-sm me-1" 
                                                        title="Ver detalles"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#detalleModal"
                                                        data-id="<?= $venta['id_ventas'] ?>"
                                                    >
                                                        <i class="bi bi-eye"></i>
                                                    </button>
                                                    <button 
                                                        class="btn btn-primary btn-sm" 
                                                        title="Editar pedido"
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#editarModal"
                                                        data-id="<?= $venta['id_ventas'] ?>"
                                                        data-estado="<?= $venta['estado'] ?>"
                                                    >
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </main>

            <?php include "includes/footer.php"; ?>
        </div>
    </div>

    <!-- Modal Detalle -->
    <div class="modal fade" id="detalleModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-eye"></i> Detalles del Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="detalleContenido">
                    <p class="text-center text-muted">Cargando detalles...</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Editar -->
    <div class="modal fade" id="editarModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="bi bi-pencil"></i> Editar Pedido</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" id="formEditar">
                    <div class="modal-body">
                        <input type="hidden" name="id_venta" id="editar_id">
                        <div class="mb-3">
                            <label for="editar_estado" class="form-label">Estado del pedido</label>
                            <select name="estado" id="editar_estado" class="form-select" required>
                                <option value="pendiente">Pendiente</option>
                                <option value="pagada">Pagada</option>
                                <option value="cancelada">Cancelada</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> Guardar Cambios
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Sonido de notificación -->
    <audio id="notificacionAudio">
        <source src="../assets/sounds/nuevo_pedido.mp3" type="audio/mpeg">
    </audio>

    <!-- Scripts -->
    <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
    <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
    <script src="../dist/assets/js/main.js"></script>

    <script src="../dist/assets/js/pedidos-clientes-res.js"></script>
</body>
</html>