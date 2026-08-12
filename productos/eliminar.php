<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$rol_actual = $_SESSION['user_rol'] ?? 'empleado';
if ($rol_actual !== 'admin') {
    header('Location: listar.php');
    exit();
}

$host = 'localhost';
$dbname = 'sistema_inventario';
$username = 'root';
$password = '';

if (isset($_GET['id'])) {
    try {
        $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conexion->prepare("DELETE FROM productos WHERE id = :id");
        $stmt->execute([':id' => $_GET['id']]);

        header('Location: listar.php?msg=eliminado');
        exit();
        
    } catch (PDOException $e) {
        die("Error al eliminar: " . $e->getMessage());
    }
} else {
    header('Location: listar.php');
    exit();
}