<?php
session_start();

// Si ya inició sesión, redirigir al panel principal
if (isset($_SESSION['user_id'])) {
    header('Location: ../index.php');
    exit();
}

$host = 'localhost';
$dbname = 'sistema_inventario';
$username = 'root';
$password = '';

$error = '';
$exito = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (!empty($nombre) && !empty($email) && !empty($pass)) {
        try {
            $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            // 1. Verificar si el correo ya existe
            $stmt_check = $conexion->prepare("SELECT id FROM usuarios WHERE email = :email");
            $stmt_check->execute([':email' => $email]);

            if ($stmt_check->fetch()) {
                $error = "El correo electrónico ya está registrado.";
            } else {
                // 2. Encriptar la contraseña de forma segura
                $password_hash = password_hash($pass, PASSWORD_BCRYPT);

                // 3. Insertar el nuevo usuario con rol por defecto 'empleado'
                $sql = "INSERT INTO usuarios (nombre, email, password, rol) VALUES (:nombre, :email, :password, 'empleado')";
                $stmt = $conexion->prepare($sql);
                $stmt->execute([
                    ':nombre' => $nombre,
                    ':email' => $email,
                    ':password' => $password_hash
                ]);

                // 4. Redirigir al login con mensaje de éxito
                header('Location: login.php?msg=registrado');
                exit();
            }
        } catch (PDOException $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, completa todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cuenta - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="auth-page">

    <div class="auth-card">
        <h2>📝 Crear Cuenta</h2>
        <p class="subtitle">Regístrate para acceder al inventario</p>
        
        <hr class="divider">

        <?php if (!empty($error)): ?>
            <div class="alert-danger" style="margin-bottom: 15px; text-align: left;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <form action="registro.php" method="POST">
            <div class="form-group">
                <label class="form-label">Nombre Completo:</label>
                <input type="text" name="nombre" required class="form-control" placeholder="Ej: Juan Pérez">
            </div>

            <div class="form-group">
                <label class="form-label">Correo Electrónico:</label>
                <input type="email" name="email" required class="form-control" placeholder="usuario@ejemplo.com">
            </div>

            <div class="form-group">
                <label class="form-label">Contraseña:</label>
                <input type="password" name="password" required class="form-control" placeholder="••••••••">
            </div>

            <button type="submit" class="btn-submit">Registrarse</button>
        </form>

        <hr class="divider">

        <p class="footer-text">
            ¿Ya tienes cuenta? <a href="login.php">Inicia sesión aquí</a>
        </p>
    </div>

</body>
</html>