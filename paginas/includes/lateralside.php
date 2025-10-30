<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['clientes'])) {
    header("Location: ../login_prueba.php");
    exit;
}

$rol = $_SESSION['clientes']['rol'] ?? '';
$nombre = htmlspecialchars($_SESSION['clientes']['nombre'] ?? '');
?>

<div id="sidebar" class="active">
    <div class="sidebar-wrapper">
        
        <!-- Encabezado del sidebar -->
        <div class="sidebar-header position-relative text-center" style="background-color: #fff; padding: 0.7rem 0 1rem 0; border-bottom: 0px solid #e5e5e5;">
            <div class="logo">
              <a href="https://www.unicaribe.edu.co/">
                    <img src="../dist/assets/images/logo/unicaribe.png" alt="Logo Unicaribe" class="img-fluid" style="max-width: 230px; height: auto;">
                </a>
            </div>
        </div>

        <!-- Menú -->
        <div class="sidebar-menu" style="padding-top: 1rem;">
            <ul class="menu">

                <!-- Título CAFETERIA (lo dejamos igual) -->
                <li class="sidebar-title" style="
                    text-align: center;
                    font-size: 1.3rem;
                    font-weight: 700;
                    color: #25396f;
                    letter-spacing: 1px;
                    margin-bottom: 1.2rem;
                    text-transform: uppercase;
                    border-bottom: 2px solid #25396f;
                    padding-bottom: 0.5rem;
                ">
                    CAFETERÍA
                </li>

                <?php if ($rol === 'admin'): ?>

                  <li class="sidebar-item active">
                        <a href="dashboard_admin.php" class="sidebar-link">
                            <i class="bi bi-house-door"></i>
                            <span>Inicio</span>
                        </a>
                    </li>

                    <li class="sidebar-item has-sub">
                        <a href="#" class="sidebar-link">
                            <i class="bi bi-box-seam"></i>
                            <span>Productos</span>
                        </a>
                        <ul class="submenu">
                            <li class="submenu-item"><a href="agregar_producto.php">Agregar Producto</a></li>
                            <li class="submenu-item"><a href="listar_producto.php">Listar Productos</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-item has-sub">
                        <a href="#" class="sidebar-link">
                            <i class="bi bi-tags-fill"></i>
                            <span>Categorías</span>
                        </a>
                        <ul class="submenu">
                            <li class="submenu-item"><a href="agregar_categoria.php">Agregar Categoría</a></li>
                            <li class="submenu-item"><a href="ver_categoria.php">Ver Categorías</a></li>
                        </ul>
                    </li>

                    <li class="sidebar-item">
                        <a href="pedidos_clientes_registrados.php" class="sidebar-link">
                            <i class="bi bi-basket-fill"></i>
                            <span>Pedidos Clientes</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="stock_productos.php" class="sidebar-link">
                            <i class="bi bi-basket-fill"></i>
                            <span>Stock</span>
                        </a>
                    </li>

                <?php elseif ($rol === 'cliente'): ?>

                    <li class="sidebar-item active">
                        <a href="dashboard_cliente.php" class="sidebar-link">
                            <i class="bi bi-house-door"></i>
                            <span>Inicio</span>
                        </a>
                    </li>

                    <li class="sidebar-item">
                        <a href="carrito.php" class="sidebar-link">
                            <i class="bi bi-cart4"></i>
                            <span>Mi Carrito</span>
                        </a>
                    </li>

                    

                    <li class="sidebar-item">
                        <a href="mis_pedidos.php" class="sidebar-link">
                            <i class="bi bi-receipt"></i>
                            <span>Mis Pedidos</span>
                        </a>
                    </li>

                <?php endif; ?>
            </ul>
        </div>

        <button class="sidebar-toggler btn x">
            <i data-feather="x"></i>
        </button>

    </div>
</div>
