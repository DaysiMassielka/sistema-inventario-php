<?php
session_start();

// Validar que el usuario esté logueado
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit();
}

$host = 'localhost';
$dbname = 'sistema_inventario';
$username = 'root';
$password = '';

$total_productos = 0;
$total_categorias = 0;
$productos_bajo_stock = 0;
$rol_actual = $_SESSION['user_rol'] ?? 'empleado';

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Contar total de productos
    $stmt = $conexion->query("SELECT COUNT(*) FROM productos");
    $total_productos = $stmt->fetchColumn();

    // 2. Contar productos con stock crítico (menor o igual al mínimo)
    $stmt = $conexion->query("SELECT COUNT(*) FROM productos WHERE stock_actual <= stock_minimo");
    $productos_bajo_stock = $stmt->fetchColumn();

    // 3. Contar total de categorías
    $stmt = $conexion->query("SELECT COUNT(*) FROM categorias");
    $total_categorias = $stmt->fetchColumn();

} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Principal - Sistema de Inventario</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="container">
        
        <nav class="navbar">
            <div>
                <a href="index.php">🏠 Inicio</a>
                <a href="productos/listar.php">📦 Productos</a>
                <a href="categorias/listar.php">🏷️ Categorías</a>
            </div>
            <div>
                <span class="user-badge">👤 Hola, <?php echo htmlspecialchars($_SESSION['user_nombre']); ?> (<?php echo ucfirst($rol_actual); ?>)</span>
                <a href="auth/logout.php" class="btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </nav>

        <h2>📊 Resumen del Inventario</h2>
        <hr>

        <div class="dashboard-grid">
            <div class="card summary-card">
                <div class="card-icon">📦</div>
                <h3><?php echo $total_productos; ?></h3>
                <p>Total de Productos</p>
            </div>

            <div class="card summary-card alert-card">
                <div class="card-icon">⚠️</div>
                <h3><?php echo $productos_bajo_stock; ?></h3>
                <p>Productos con Bajo Stock</p>
            </div>

            <div class="card summary-card">
                <div class="card-icon">🏷️</div>
                <h3><?php echo $total_categorias; ?></h3>
                <p>Categorías Registradas</p>
            </div>
        </div>

        <div class="dashboard-actions">
            <a href="productos/listar.php" class="btn-primary">Ver Inventario</a>
            <?php if ($rol_actual === 'admin'): ?>
                <a href="productos/crear.php" class="btn-success">+ Agregar Nuevo Producto</a>
            <?php endif; ?>
        </div>

    </div>
</body>
</html>