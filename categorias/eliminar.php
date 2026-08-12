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
    $id = $_GET['id'];

    try {
        $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
        $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $stmt = $conexion->prepare("DELETE FROM categorias WHERE id = :id");
        $stmt->execute([':id' => $id]);

        header('Location: listar.php?msg=eliminado');
        exit();
        
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header('Location: listar.php?msg=error_fk');
            exit();
        } else {
            die("Error en la base de datos: " . $e->getMessage());
        }
    }
} else {
    header('Location: listar.php');
    exit();
}