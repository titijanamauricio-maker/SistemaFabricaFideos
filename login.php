<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: modules/dashboard/index.php");
    exit();
}

$root_dir = dirname(__FILE__);
require_once $root_dir . '/config/database.php';
require_once $root_dir . '/includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = limpiar_datos($_POST['usuario']);
    $password = $_POST['password'];
    
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ?");
    $stmt->execute([$usuario]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['usuario_id'] = $user['id'];
        $_SESSION['usuario_nombre'] = $user['nombre'];
        $_SESSION['rol'] = $user['rol'];
        header("Location: modules/dashboard/index.php");
        exit();
    } else {
        $error = "Usuario o contraseña incorrectos";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Fábrica de Fideos</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="login-body">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo">
                    <i class="fas fa-pasta"></i>
                    <span>Fábrica de Fideos</span>
                </div>
                <h1>Iniciar Sesión</h1>
                <p>Accede al sistema de inventarios</p>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="login-form">
                <div class="form-group">
                    <label for="usuario">
                        <i class="fas fa-user"></i>
                        Usuario
                    </label>
                    <input type="text" id="usuario" name="usuario" required placeholder="Ingrese su usuario">
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Contraseña
                    </label>
                    <input type="password" id="password" name="password" required placeholder="Ingrese su contraseña">
                </div>

                <button type="submit" class="btn btn-primary btn-full">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </button>
            </form>

            <div class="login-footer">
                <p>"<strong>BIENBENIDO</strong>"<strong>.</strong></p>
            </div>
        </div>
    </div>

    <script src="assets/js/script.js"></script>
</body>
</html>