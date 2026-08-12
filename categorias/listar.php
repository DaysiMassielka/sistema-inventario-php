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
$categorias = [];

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // CONSULTA EN TIEMPO REAL: Le preguntamos a la base de datos qué rol tiene este usuario exacto
    $stmt_user = $conexion->prepare("SELECT rol FROM usuarios WHERE id = :id");
    $stmt_user->execute([':id' => $_SESSION['user_id']]);
    $user_data = $stmt_user->fetch();

    if ($user_data && !empty($user_data->rol)) {
        $rol_actual = $user_data->rol;
    }

    // Obtener el listado de categorías
    $resultado = $conexion->query("SELECT * FROM categorias ORDER BY id DESC");
    $categorias = $resultado->fetchAll();

} catch (PDOException $e) {
    die("Error en la base de datos: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Categorías - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        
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

        <h2>Listado de Categorías</h2>
        <hr>

        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'creado'): ?>
            <div class="alert-success">¡Categoría agregada correctamente!</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'editado'): ?>
            <div class="alert-success">¡Categoría actualizada correctamente!</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'eliminado'): ?>
            <div class="alert-success">¡Categoría eliminada correctamente!</div>
        <?php endif; ?>
        <?php if (isset($_GET['msg']) && $_GET['msg'] === 'error_fk'): ?>
            <div class="alert-danger">No se puede eliminar la categoría porque tiene productos asignados.</div>
        <?php endif; ?>

        <div class="action-bar">
            <?php if ($rol_actual === 'admin'): ?>
                <a href="crear.php" class="btn-success">+ Nueva Categoría</a>
            <?php endif; ?>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th class="text-center">ID</th>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th class="text-center">Fecha de creación</th>
                    <?php if ($rol_actual === 'admin'): ?>
                        <th class="text-center" style="width: 150px;">Acciones</th>
                    <?php endif; ?>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($categorias)): ?>
                    <?php foreach ($categorias as $cat): ?>
                        <tr>
                            <td class="text-center"><?php echo $cat->id; ?></td>
                            <td><strong><?php echo htmlspecialchars($cat->nombre); ?></strong></td>
                            <td><?php echo htmlspecialchars($cat->descripcion ?? 'Sin descripción'); ?></td>
                            <td class="text-center"><?php echo htmlspecialchars($cat->fecha_creacion ?? $cat->created_at ?? ''); ?></td>
                            
                            <?php if ($rol_actual === 'admin'): ?>
                                <td class="text-center">
                                    <a href="editar.php?id=<?php echo $cat->id; ?>" class="btn-primary btn-sm">Editar</a>
                                    <a href="eliminar.php?id=<?php echo $cat->id; ?>" class="btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta categoría?');">Eliminar</a>
                                </td>
                            <?php endif; ?>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="<?php echo ($rol_actual === 'admin') ? '5' : '4'; ?>" class="text-center">No hay categorías registradas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</body>
</html>