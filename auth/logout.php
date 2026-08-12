<?php
session_start();
session_unset();    // Libera todas las variables de sesión
session_destroy();  // Destruye la sesión por completo

// Redirige al login
header('Location: login.php');
exit();
?>