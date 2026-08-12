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

$error = '';
$categorias = [];

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    $stmt_cat = $conexion->query("SELECT id, nombre FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt_cat->fetchAll();

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $sku = trim($_POST['sku']);
        $nombre = trim($_POST['nombre']);
        $categoria_id = !empty($_POST['categoria_id']) ? $_POST['categoria_id'] : null;
        $precio_compra = $_POST['precio_compra'];
        $precio_venta = $_POST['precio_venta'];
        $stock_actual = $_POST['stock_actual'];
        $stock_minimo = $_POST['stock_minimo'];

        if (empty($sku) || empty($nombre)) {
            $error = "El SKU y el Nombre son obligatorios.";
        } else {
            $sql = "INSERT INTO productos (sku, nombre, categoria_id, precio_compra, precio_venta, stock_actual, stock_minimo) 
                    VALUES (:sku, :nombre, :categoria_id, :precio_compra, :precio_venta, :stock_actual, :stock_minimo)";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':sku' => $sku,
                ':nombre' => $nombre,
                ':categoria_id' => $categoria_id,
                ':precio_compra' => $precio_compra,
                ':precio_venta' => $precio_venta,
                ':stock_actual' => $stock_actual,
                ':stock_minimo' => $stock_minimo
            ]);

            header('Location: listar.php?msg=creado');
            exit();
        }
    }
} catch (PDOException $e) {
    $error = "Error en la base de datos: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Producto - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container-form">
        
        <nav class="navbar">
            <div>
                <a href="../index.php">🏠 Inicio</a>
                <a href="listar.php">📦 Productos</a>
                <a href="../categorias/listar.php">🏷️ Categorías</a>
            </div>
            <div>
                <a href="../auth/logout.php" class="btn-danger btn-sm">Cerrar Sesión</a>
            </div>
        </nav>

        <h2>+ Agregar Nuevo Producto</h2>
        <hr>

        <?php if (!empty($error)): ?>
            <div class="alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="crear.php" method="POST">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">SKU / Código:</label>
                    <input type="text" name="sku" required class="form-control" placeholder="Ej: PROD-001">
                </div>
                <div class="form-group">
                    <label class="form-label">Categoría:</label>
                    <select name="categoria_id" class="form-control">
                        <option value="">-- Sin Categoría --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->nombre); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Nombre del Producto:</label>
                <input type="text" name="nombre" required class="form-control" placeholder="Ej: Monitor LED 24 Pulgadas">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Precio de Compra (€):</label>
                    <input type="number" step="0.01" name="precio_compra" value="0.00" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Precio de Venta (€):</label>
                    <input type="number" step="0.01" name="precio_venta" value="0.00" class="form-control">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Stock Actual:</label>
                    <input type="number" name="stock_actual" value="0" class="form-control">
                </div>
                <div class="form-group">
                    <label class="form-label">Stock Mínimo:</label>
                    <input type="number" name="stock_minimo" value="5" class="form-control">
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-success">Guardar Producto</button>
                <a href="listar.php" class="btn-cancel">Cancelar</a>
            </div>
        </form>

    </div>
</body>
</html>