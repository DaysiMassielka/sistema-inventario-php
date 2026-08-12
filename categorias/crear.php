<?php
session_start();

// 1. Verificar que haya sesión iniciada
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

// 2. CANDADO DE SEGURIDAD: Solo el admin puede entrar a crear/guardar categorías
$rol_actual = $_SESSION['user_rol'] ?? 'empleado';
if ($rol_actual !== 'admin') {
    header('Location: listar.php');
    exit();
}

$host = 'localhost';
$dbname = 'sistema_inventario';
$username = 'root';
$password = '';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);

    if (empty($nombre)) {
        $error = "El nombre de la categoría es obligatorio.";
    } else {
        try {
            $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            $sql = "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion
            ]);

            header('Location: listar.php?msg=creado');
            exit();
        } catch (PDOException $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Categoría - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-form">
        
        <nav class="navbar">
            <div>
                <a href="../index.php">🏠 Inicio</a>
                <a href="../productos/listar.php">📦 Productos</a>
                <a href="listar.php">🏷️ Categorías</a>
            </div>
            <div>
                <a href="../auth/logout.php" class="btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </nav>

        <h2>+ Agregar Nueva Categoría</h2>
        <hr>

        <?php if (!empty($error)): ?>
            <div class="alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="crear.php" method="POST">
            <div class="form-group">
                <label class="form-label">Nombre de la Categoría:</label>
                <input type="text" name="nombre" required class="form-control" placeholder="Ej: Electrónica, Ropa...">
            </div>

            <div class="form-group">
                <label class="form-label">Descripción:</label>
                <textarea name="descripcion" class="form-control" rows="3" placeholder="Breve descripción de la categoría..."></textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-success">Guardar Categoría</button>
                <a href="listar.php" class="btn-cancel">Cancelar</a>
            </div>
        </form>

    </div>
</body>
</html>