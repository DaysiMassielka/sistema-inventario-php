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
$producto = null;
$categorias = [];

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // Cargar las categorías para el select
    $stmt_cat = $conexion->query("SELECT * FROM categorias ORDER BY nombre ASC");
    $categorias = $stmt_cat->fetchAll();

    // Obtener datos del producto
    if (isset($_GET['id'])) {
        $stmt = $conexion->prepare("SELECT * FROM productos WHERE id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $producto = $stmt->fetch();
        
        if (!$producto) {
            header('Location: listar.php');
            exit();
        }
    }

    // Procesar formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $sku = trim($_POST['sku']);
        $nombre = trim($_POST['nombre']);
        $categoria_id = !empty($_POST['categoria_id']) ? $_POST['categoria_id'] : null;
        $precio_compra = $_POST['precio_compra'];
        $precio_venta = $_POST['precio_venta'];
        $stock_actual = $_POST['stock_actual'];
        $stock_minimo = $_POST['stock_minimo'];

        if (empty($nombre) || empty($sku)) {
            $error = "El SKU y el Nombre son obligatorios.";
        } else {
            $sql = "UPDATE productos SET 
                    sku = :sku, nombre = :nombre, categoria_id = :categoria_id, 
                    precio_compra = :precio_compra, precio_venta = :precio_venta, 
                    stock_actual = :stock_actual, stock_minimo = :stock_minimo 
                    WHERE id = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':sku' => $sku, ':nombre' => $nombre, ':categoria_id' => $categoria_id,
                ':precio_compra' => $precio_compra, ':precio_venta' => $precio_venta,
                ':stock_actual' => $stock_actual, ':stock_minimo' => $stock_minimo, ':id' => $id
            ]);

            header('Location: listar.php?msg=editado');
            exit();
        }
    }
} catch (PDOException $e) {
    $error = "Error: " . $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Producto - Sistema de Inventario</title>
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

        <h2>✏️ Editar Producto</h2>
        <hr>

        <?php if (!empty($error)): ?>
            <div class="alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($producto): ?>
            <form action="editar.php?id=<?php echo $producto->id; ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo $producto->id; ?>">
                
                <div class="form-group">
                    <label class="form-label">SKU (Código):</label>
                    <input type="text" name="sku" required class="form-control" value="<?php echo htmlspecialchars($producto->sku); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Nombre del Producto:</label>
                    <input type="text" name="nombre" required class="form-control" value="<?php echo htmlspecialchars($producto->nombre); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Categoría:</label>
                    <select name="categoria_id" class="form-control">
                        <option value="">-- Seleccionar --</option>
                        <?php foreach ($categorias as $cat): ?>
                            <option value="<?php echo $cat->id; ?>" <?php echo ($producto->categoria_id == $cat->id) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat->nombre); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Precio Compra ($):</label>
                    <input type="number" step="0.01" name="precio_compra" class="form-control" value="<?php echo $producto->precio_compra; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Precio Venta ($):</label>
                    <input type="number" step="0.01" name="precio_venta" class="form-control" value="<?php echo $producto->precio_venta; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Stock Actual:</label>
                    <input type="number" name="stock_actual" class="form-control" value="<?php echo $producto->stock_actual; ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Stock Mínimo (Alerta):</label>
                    <input type="number" name="stock_minimo" class="form-control" value="<?php echo $producto->stock_minimo; ?>">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-success">Actualizar Producto</button>
                    <a href="listar.php" class="btn-cancel">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>
</html>