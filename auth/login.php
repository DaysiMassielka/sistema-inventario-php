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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if (!empty($email) && !empty($pass)) {
        try {
            $conexion = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
            $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $conexion->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_OBJ);

            $stmt = $conexion->prepare("SELECT * FROM usuarios WHERE email = :email");
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch();

            if ($usuario && password_verify($pass, $usuario->password)) {
                $_SESSION['user_id'] = $usuario->id;
                $_SESSION['user_nombre'] = $usuario->nombre;
                $_SESSION['user_rol'] = $usuario->rol ?? 'empleado';

                header('Location: ../index.php');
                exit();
            } else {
                $error = "Correo o contraseña incorrectos.";
            }
        } catch (PDOException $e) {
            $error = "Error en la base de datos: " . $e->getMessage();
        }
    } else {
        $error = "Por favor, llena todos los campos.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Sistema de Inventario</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>

<body class="auth-page">

    <div class="auth-card">
        <h2>🔐 Iniciar Sesión</h2>
        <p class="subtitle">Sistema de Gestión de Inventario</p>

       <hr class="divider">

        <!-- Alerta de Error (si las credenciales fallan) -->
        <?php if (!empty($error)): ?>
            <div class="alert-danger" style="margin-bottom: 15px; text-align: left;"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>

        <!-- Alerta de Éxito (cuando viene de registrarse correctamente) -->
        <?php if (isset($_GET['msg']) && $_GET['msg'] == 'registrado'): ?>
            <div class="alert-success" style="background-color: #d4edda; color: #155724; border: 1px solid #c3e6cb; padding: 10px; border-radius: 5px; margin-bottom: 15px; text-align: left; font-size: 0.9rem;">
                ✅ ¡Usuario registrado satisfactoriamente! Ya puedes iniciar sesión.
            </div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label class="form-label">Correo Electrónico:</label>
                <input type="email" name="email" value="" required class="form-control" placeholder="tu@correo.com" autocomplete="off">
            </div>

            <div class="form-group">
                <label class="form-label">Contraseña:</label>
                <input type="password" name="password" value="" required class="form-control" placeholder="********" autocomplete="new-password">
            </div>

            <button type="submit" class="btn-submit">Iniciar Sesión</button>
        </form>

        <hr class="divider">

        <p class="footer-text">
            ¿No tienes cuenta? <a href="registro.php">Registrarse aquí</a>
        </p>
    </div>

</body>

</html>