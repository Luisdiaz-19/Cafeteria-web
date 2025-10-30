<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
require_once("../models/models_admin.php");

// Validar sesión
if (!isset($_SESSION["clientes"])) {
    header("Location: login_prueba.php");
    exit();
}

$usuario = htmlspecialchars($_SESSION['clientes']['nombre']);
$id_usuario = $_SESSION['clientes']['id'];
$rol = $_SESSION['clientes']['rol'];

// Actualizar estado en línea
$conn->query("UPDATE clientes SET en_linea = 1 WHERE id_cliente = $id_usuario");

// Obtener lista de usuarios (solo si el usuario logueado es admin)
$usuarios = [];
if ($rol === 'admin') {
    $result = $conn->query("SELECT id_cliente, nombre, rol, imagen_perfil, en_linea FROM clientes WHERE id_cliente != $id_usuario");
    if ($result) {
        $usuarios = $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Obtener ID del admin (para cliente)
$id_admin = null;
if ($rol === 'cliente') {
    $resultAdmin = $conn->query("SELECT id_cliente FROM clientes WHERE rol='admin' LIMIT 1");
    if ($resultAdmin && $resultAdmin->num_rows > 0) {
        $id_admin = $resultAdmin->fetch_assoc()['id_cliente'];
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Chat | Cafetería Universitaria</title>
  
  <link rel="stylesheet" href="../dist/assets/css/bootstrap.css">
  <link rel="stylesheet" href="../dist/assets/vendors/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.css">
  <link rel="stylesheet" href="../dist/assets/css/app.css">
  <link rel="stylesheet" href="../dist/assets/css/unicaribe-theme.css">

  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    .chat-container {
      background-color: #f9f9f9;
      border-radius: 12px;
      padding: 1rem;
      max-height: 500px;
      overflow-y: auto;
    }
    .mensaje {
      padding: 8px 12px;
      margin: 6px 0;
      border-radius: 12px;
      display: inline-block;
      max-width: 75%;
      word-wrap: break-word;
    }
    .admin { background-color: #d1e7dd; float: right; clear: both; }
    .cliente { background-color: #f8d7da; float: left; clear: both; }

    /* Usuarios en fila horizontal */
    .lista-horizontal {
      display: flex;
      flex-wrap: nowrap;
      overflow-x: auto;
      gap: 12px;
      padding: 10px;
      background: #fff;
      border-radius: 10px;
      border: 1px solid #ddd;
    }
    .usuario-lista {
      display: flex;
      flex-direction: column;
      align-items: center;
      width: 80px;
      cursor: pointer;
      transition: transform 0.2s;
    }
    .usuario-lista:hover {
      transform: scale(1.05);
    }
    .usuario-lista img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      border: 2px solid #ccc;
      object-fit: cover;
    }
    .usuario-lista span {
      margin-top: 5px;
      font-size: 0.85rem;
      text-align: center;
    }
    .online-dot {
      width: 10px;
      height: 10px;
      border-radius: 50%;
      background: #28a745;
      position: absolute;
      top: 2px;
      right: 10px;
    }
  </style>
</head>
<body>
  <div id="app" class="layout-wrapper">
    <?php include "includes/lateralside.php"; ?>

    <div id="main" class="layout-navbar d-flex flex-column min-vh-100">
      <?php include "includes/header.php"; ?>
      <main id="main-content" class="flex-grow-1 p-4">
  <h3>💬 Chat en Tiempo Real</h3>
  <p><?= $rol === 'admin' ? 'Selecciona un cliente para chatear.' : 'Habla con el equipo de la cafetería.' ?></p>

  <?php if ($rol === 'admin' && !empty($usuarios)): ?>
  <div class="lista-horizontal mb-3" id="lista-usuarios">
    <?php foreach ($usuarios as $u): ?>
      <div class="usuario-lista position-relative" data-id="<?= $u['id_cliente'] ?>">
        <img src="<?= $u['imagen_perfil'] ?: '../dist/assets/images/faces/2.jpg' ?>" alt="foto">
        <?php if ($u['en_linea']) echo '<div class="online-dot"></div>'; ?>
        <span><?= htmlspecialchars($u['nombre']) ?></span>
      </div>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>

  <div class="chat-container mb-3" id="chat-box"></div>

  <form id="form-chat" class="d-flex gap-2">
    <input type="text" id="mensaje" class="form-control" placeholder="Escribe un mensaje..." required>
    <button class="btn btn-primary">Enviar</button>
  </form>
  </main>
    <?php include "includes/footer.php"; ?>
    </div>
  </div>
 <script src="../dist/assets/vendors/perfect-scrollbar/perfect-scrollbar.min.js"></script>
  <script src="../dist/assets/js/bootstrap.bundle.min.js"></script>
  <script src="../dist/assets/js/main.js"></script>
<script>
let receptorSeleccionado = <?= $rol === 'admin' ? 'null' : $id_admin ?>;

// Selección de usuario (solo admin)
document.querySelectorAll('.usuario-lista').forEach(u => {
  u.addEventListener('click', () => {
    receptorSeleccionado = u.dataset.id;
    document.querySelectorAll('.usuario-lista').forEach(el => el.style.borderColor = '#ccc');
    u.querySelector('img').style.borderColor = '#007bff';
    cargarMensajes();
  });
});

async function cargarMensajes() {
  if (!receptorSeleccionado) return;
  const res = await fetch(`obtener_mensajes.php?receptor=${receptorSeleccionado}`);
  const data = await res.json();
  const chat = document.getElementById('chat-box');
  chat.innerHTML = '';
  data.forEach(m => {
    const div = document.createElement('div');
    div.className = 'mensaje ' + (m.emisor == <?= $id_usuario ?> ? 'admin' : 'cliente');
    div.textContent = `${m.nombre}: ${m.mensaje}`;
    chat.appendChild(div);
  });
  chat.scrollTop = chat.scrollHeight;
}

document.getElementById('form-chat').addEventListener('submit', async (e) => {
  e.preventDefault();
  const mensaje = document.getElementById('mensaje').value;
  if (!receptorSeleccionado) {
    alert("Selecciona un usuario para hablar.");
    return;
  }
  await fetch('enviar_mensaje.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: `mensaje=${encodeURIComponent(mensaje)}&receptor=${encodeURIComponent(receptorSeleccionado)}`
  });
  document.getElementById('mensaje').value = '';
  cargarMensajes();
});

setInterval(cargarMensajes, 2000);
</script>
<script>
  // Cuando se abre el chat, marcar los mensajes como leídos
  fetch('marcar_leidos.php')
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        // Refrescar el contador visual
        const contador = document.getElementById('contador-mensajes');
        if (contador) contador.style.display = 'none';
      }
    });
</script>

</body>
</html>
