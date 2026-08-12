<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit();
}

$host = 'localhost';
$dbname = 'sistema_inventario';
$username = 'root';
$password = '';

$rol_actual = 'empleado'; // Por defecto
$productos = [];

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // Consultar rol real en la base de datos (infalible)
    $stmt_user = $conexion->prepare("SELECT rol FROM usuarios WHERE id = :id");
    $stmt_user->execute([':id' => $_SESSION['user_id']]);
    $user_data = $stmt_user->fetch();

    if ($user_data && !empty($user_data->rol)) {
        $rol_actual = $user_data->rol;
    }

    // Consulta de productos con el nombre de la categoría (JOIN)
    $sql = "SELECT p.*, c.nombre as categoria_nombre 
            FROM productos p 
            LEFT JOIN categorias c ON p.categoria_id = c.id 
            ORDER BY p.id DESC";
    $resultado = $conexion->query($sql);
    $productos = $resultado->fetchAll();

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Productos - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        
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

        <h2>Listado de Productos</h2>
        <hr>

        <?php if (isset($_GET['msg'])): ?>
            <?php if ($_GET['msg'] === 'creado'): ?>
                <div class="alert-success">¡Producto agregado correctamente!</div>
            <?php elseif ($_GET['msg'] === 'editado'): ?>
                <div class="alert-success">¡Producto actualizado correctamente!</div>
            <?php elseif ($_GET['msg'] === 'eliminado'): ?>
                <div class="alert-success">¡Producto eliminado correctamente!</div>
            <?php endif; ?>
        <?php endif; ?>

        <div class="action-bar">
            <?php if ($rol_actual === 'admin'): ?>
                <a href="crear.php" class="btn-success">+ Nuevo Producto</a>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th>SKU</th>
                    <th>Nombre</th>
                    <th>Categoría</th>
                    <th class="text-center">Stock</th>
                    <th class="text-center">Precio Venta</th>
                    <?php if ($rol_actual === 'admin'): ?>
                        <th class="text-center" style="width: 150px;">Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($productos)): ?>
                    <?php foreach ($productos as $prod): ?>
                        <tr>
                            <td class="text-center"><?php echo $prod->id; ?></td>
                            <td><?php echo htmlspecialchars($prod->sku); ?></td>
                            <td><strong><?php echo htmlspecialchars($prod->nombre); ?></strong></td>
                            <td><?php echo htmlspecialchars($prod->categoria_nombre ?? 'Sin categoría'); ?></td>
                            <td class="text-center">
                                <?php 
                                    if ($prod->stock_actual <= $prod->stock_minimo) {
                                        echo "<span style='color: red; font-weight: bold;'>" . $prod->stock_actual . " (Bajo)</span>";
                                    } else {
                                        echo $prod->stock_actual;
                                    }
                                ?>
                            </td>
                            <td class="text-center">$<?php echo number_format($prod->precio_venta, 2); ?></td>
                            
                            <?php if ($rol_actual === 'admin'): ?>
                                <td class="text-center">
                                    <a href="editar.php?id=<?php echo $prod->id; ?>" class="btn-primary btn-sm">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $prod->id; ?>" class="btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este producto?');">Eliminar</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo ($rol_actual === 'admin') ? '7' : '6'; ?>" class="text-center">No hay productos registrados.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>