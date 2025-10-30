<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once("../models/models_admin.php");

$usuario = 'Invitado';
$rol = 'Cliente';
$id_usuario = null;

// Verificar tipo de sesión
if (isset($_SESSION['clientes'])) {
    if (is_array($_SESSION['clientes'])) {
        $usuario = $_SESSION['clientes']['nombre'] ?? 'Invitado';
        $rol = $_SESSION['clientes']['rol'] ?? 'Cliente';
        $id_usuario = $_SESSION['clientes']['id'] ?? null;
    } else {
        $usuario = 'Cliente #' . $_SESSION['clientes'];
        $rol = 'Cliente';
    }
}
?>

<header class="mb-3">
  <nav class="navbar navbar-expand navbar-light bg-light shadow-sm">
    <div class="container-fluid">
      <a href="#" class="burger-btn d-block">
        <i class="bi bi-justify fs-3"></i>
      </a>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

          <!-- 📬 Correo con contador -->
          <li class="nav-item dropdown me-1 position-relative">
            <a class="nav-link active dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i id="icono-correo" class="bi bi-envelope fs-4 text-gray-600"></i>
              <span id="contador-mensajes"
      class="position-absolute top-40 start-80 translate-middle badge rounded-pill bg-danger"
      style="display: none; font-size: 0.6rem; padding: 2px 6px; transform: translate(-100%, -30%);">
  0
</span>

            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header">Mensajes</h6></li>
              <li><a id="texto-correo" class="dropdown-item" href="chat.php">Cargando...</a></li>
            </ul>
          </li>

          <!-- 🔔 Notificaciones -->
          <li class="nav-item dropdown me-3">
            <a class="nav-link active dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="bi bi-bell fs-4 text-gray-600"></i>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><h6 class="dropdown-header">Notificaciones</h6></li>
              <li><a class="dropdown-item" href="#">Sin notificaciones</a></li>
            </ul>
          </li>
        </ul>

        <!-- 👤 Usuario -->
        <div class="dropdown">
          <a href="#" data-bs-toggle="dropdown">
            <div class="user-menu d-flex">
              <div class="user-name text-end me-3">
                <h6 class="mb-0 text-gray-600"><?= htmlspecialchars($usuario) ?></h6>
                <p class="mb-0 text-sm text-gray-600"><?= ucfirst($rol) ?></p>
              </div>
              <div class="user-img d-flex align-items-center">
                <div class="avatar avatar-md">
                  <img src="../dist/assets/images/faces/1.jpg" alt="Usuario">
                </div>
              </div>
            </div>
          </a>

          <ul class="dropdown-menu dropdown-menu-end shadow">
            <li><h6 class="dropdown-header">Hola, <?= htmlspecialchars($usuario) ?>!</h6></li>

            <li><a class="dropdown-item" href="perfil.php"><i class="bi bi-person me-2"></i>Mi Perfil</a></li>

            <?php if ($rol === 'admin'): ?>
              <li><a class="dropdown-item" href="dashboard_admin.php"><i class="bi bi-speedometer2 me-2"></i>Panel de Control</a></li>
              <li><a class="dropdown-item" href="gestion_clientes.php"><i class="bi bi-people me-2"></i>Gestión de Clientes</a></li>
              <li><a class="dropdown-item" href="reportes.php"><i class="bi bi-file-earmark-bar-graph me-2"></i>Reportes</a></li>
            <?php else: ?>
              <li><a class="dropdown-item" href="mis_pedidos.php"><i class="bi bi-basket me-2"></i>Mis Pedidos</a></li>
              <li><a class="dropdown-item" href="historial_compras.php"><i class="bi bi-clock-history me-2"></i>Historial</a></li>
            <?php endif; ?>

            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item text-danger" href="logout.php"><i class="bi bi-box-arrow-left me-2"></i>Cerrar sesión</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
</header>

<!-- 📨 Script para mostrar contador -->
<script>
async function verificarMensajes() {
  try {
    const res = await fetch('verificar_mensajes.php');
    const data = await res.json();

    const icono = document.getElementById('icono-correo');
    const texto = document.getElementById('texto-correo');
    const contador = document.getElementById('contador-mensajes');

    if (data.nuevos > 0) {
      icono.classList.remove('bi-envelope');
      icono.classList.add('bi-envelope-fill', 'text-danger');
      texto.textContent = `Tienes ${data.nuevos} mensaje(s) nuevo(s)`;
      contador.textContent = data.nuevos;
      contador.style.display = 'inline-block';
    } else {
      icono.classList.remove('bi-envelope-fill', 'text-danger');
      icono.classList.add('bi-envelope');
      texto.textContent = 'No tienes nuevos mensajes';
      contador.style.display = 'none';
    }
  } catch (err) {
    console.error('Error al verificar mensajes:', err);
  }
}

setInterval(verificarMensajes, 5000);
verificarMensajes();
</script>
