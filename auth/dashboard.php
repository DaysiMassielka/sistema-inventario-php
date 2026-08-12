<?php
session_start();

// Control de sesiones: verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['usuario_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Principal</title>
</head>
<body>
    <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario_nombre']); ?>!</h1>
    <p>Este es tu panel de control protegido por autenticación de sesiones en PHP.</p>
    <p>Tu correo registrado es: <?php echo htmlspecialchars($_SESSION['usuario_email']); ?></p>
    
    <br>
    <a href="logout.php">Cerrar Sesión</a>
</body>
</html>