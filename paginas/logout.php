<?php
session_start(); 
session_unset();    // Borra todas las variables de sesión
session_destroy();  // Destruye la sesión
header("Location: login_prueba.php"); // Redirige al login
exit;
