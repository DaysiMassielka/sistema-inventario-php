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
$categoria = null;

try {
    $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

    // Obtener los datos actuales de la categoría
    if (isset($_GET['id'])) {
        $stmt = $conexion->prepare("SELECT * FROM categorias WHERE id = :id");
        $stmt->execute([':id' => $_GET['id']]);
        $categoria = $stmt->fetch();
        
        if (!$categoria) {
            header('Location: listar.php');
            exit();
        }
    }

    // Procesar la actualización
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = $_POST['id'];
        $nombre = trim($_POST['nombre']);
        $descripcion = trim($_POST['descripcion']);

        if (empty($nombre)) {
            $error = "El nombre de la categoría es obligatorio.";
        } else {
            $sql = "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id";
            $stmt = $conexion->prepare($sql);
            $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':id' => $id
            ]);

            header('Location: listar.php?msg=editado');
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
    <title>Editar Categoría - Sistema de Inventario</title>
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

        <h2>✏️ Editar Categoría</h2>
        <hr>

        <?php if (!empty($error)): ?>
            <div class="alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <?php if ($categoria): ?>
            <form action="editar.php?id=<?php echo $categoria->id; ?>" method="POST">
                <input type="hidden" name="id" value="<?php echo $categoria->id; ?>">
                
                <div class="form-group">
                    <label class="form-label">Nombre de la Categoría:</label>
                    <input type="text" name="nombre" required class="form-control" value="<?php echo htmlspecialchars($categoria->nombre); ?>">
                </div>

                <div class="form-group">
                    <label class="form-label">Descripción:</label>
                    <textarea name="descripcion" class="form-control" rows="3"><?php echo htmlspecialchars($categoria->descripcion ?? ''); ?></textarea>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-success">Actualizar Categoría</button>
                    <a href="listar.php" class="btn-cancel">Cancelar</a>
                </div>
            </form>
        <?php endif; ?>

    </div>
</body>
</html>