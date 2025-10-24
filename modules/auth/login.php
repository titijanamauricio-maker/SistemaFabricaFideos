<?php
$titulo_pagina = "Iniciar Sesión";
require_once '../../includes/header.php';

// Si ya está autenticado, redirigir al dashboard
if (isset($_SESSION['usuario_id'])) {
    header("Location: ../dashboard/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $usuario = limpiar_datos($_POST['usuario']);
    $password = $_POST['password'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = ? AND activo = TRUE");
        $stmt->execute([$usuario]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            // Iniciar sesión
            $_SESSION['usuario_id'] = $user['id'];
            $_SESSION['usuario_nombre'] = $user['nombre'];
            $_SESSION['rol'] = $user['rol'];
            
            // Registrar el inicio de sesión
            error_log("Usuario " . $user['usuario'] . " inició sesión desde " . $_SERVER['REMOTE_ADDR']);
            
            // Redirigir al dashboard
            header("Location: ../dashboard/index.php");
            exit();
        } else {
            $error = "Usuario o contraseña incorrectos";
            error_log("Intento fallido de inicio de sesión para usuario: " . $usuario . " desde " . $_SERVER['REMOTE_ADDR']);
        }
    } catch (PDOException $e) {
        $error = "Error en el sistema: " . $e->getMessage();
        error_log("Error en login: " . $e->getMessage());
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión - Fábrica de Fideos</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .login-page {
            min-height: 100vh;
            background: linear-gradient(135deg, #3498db, #2980b9);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            width: 100%;
            max-width: 400px;
        }
        
        .login-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }
        
        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: rgba(255,255,255,0.1);
            transform: rotate(45deg);
        }
        
        .logo-large {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 1rem;
            position: relative;
            z-index: 2;
        }
        
        .logo-large i {
            font-size: 3rem;
            color: rgba(255,255,255,0.9);
        }
        
        .logo-large span {
            font-size: 1.8rem;
            font-weight: bold;
            color: white;
        }
        
        .login-header h1 {
            margin: 0.5rem 0 0;
            font-size: 1.5rem;
            font-weight: 600;
            position: relative;
            z-index: 2;
        }
        
        .login-header p {
            margin: 0.5rem 0 0;
            opacity: 0.9;
            font-size: 0.9rem;
            position: relative;
            z-index: 2;
        }
        
        .login-form {
            padding: 2.5rem 2rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #2c3e50;
            font-size: 0.9rem;
        }
        
        .form-group input {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            background: white;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn-login {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .login-footer {
            padding: 1.5rem 2rem;
            background: #f8f9fa;
            border-top: 1px solid #e9ecef;
            text-align: center;
        }
        
        .demo-credentials {
            background: #e3f2fd;
            border: 1px solid #bbdefb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1rem;
        }
        
        .demo-credentials h4 {
            margin: 0 0 0.5rem 0;
            color: #1976d2;
            font-size: 0.9rem;
        }
        
        .demo-credentials p {
            margin: 0.25rem 0;
            font-size: 0.8rem;
            color: #424242;
        }
        
        .demo-credentials strong {
            color: #1976d2;
        }
        
        .forgot-password {
            text-align: center;
            margin-top: 1rem;
        }
        
        .forgot-password a {
            color: #3498db;
            text-decoration: none;
            font-size: 0.9rem;
            transition: color 0.3s;
        }
        
        .forgot-password a:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        .pasta-decoration {
            text-align: center;
            margin: 1rem 0;
            opacity: 0.6;
        }
        
        .pasta-decoration i {
            font-size: 1.5rem;
            margin: 0 0.25rem;
            animation: float 3s ease-in-out infinite;
        }
        
        .pasta-decoration i:nth-child(2) {
            animation-delay: 0.5s;
        }
        
        .pasta-decoration i:nth-child(3) {
            animation-delay: 1s;
        }
        
        @keyframes float {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-5px);
            }
        }
        
        @media (max-width: 480px) {
            .login-header {
                padding: 2rem 1.5rem;
            }
            
            .login-form {
                padding: 2rem 1.5rem;
            }
            
            .logo-large {
                flex-direction: column;
                gap: 10px;
            }
            
            .logo-large span {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="logo-large">
                    <i class="fas fa-pasta"></i>
                    <span>Fábrica de Fideos</span>
                </div>
                <h1>Sistema de Inventarios</h1>
                <p>Accede a la plataforma de gestión</p>
            </div>

            <div class="pasta-decoration">
                <i class="fas fa-pasta"></i>
                <i class="fas fa-pasta"></i>
                <i class="fas fa-pasta"></i>
            </div>

            <?php if (isset($error)): ?>
                <div class="alert alert-error" style="margin: 0 2rem; border-radius: 8px;">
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
                    <input type="text" id="usuario" name="usuario" required 
                           placeholder="Ingrese su nombre de usuario"
                           value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
                </div>
                
                <div class="form-group">
                    <label for="password">
                        <i class="fas fa-lock"></i>
                        Contraseña
                    </label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Ingrese su contraseña">
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Iniciar Sesión
                </button>

                <div class="forgot-password">
                    <a href="#" onclick="alert('Contacte al administrador del sistema para recuperar su contraseña.')">
                        ¿Olvidó su contraseña?
                    </a>
                </div>
            </form>

            <div class="login-footer">
                <div class="demo-credentials">
                    <h4><i class="fas fa-info-circle"></i> Credenciales de Demo</h4>
                    <p><strong>Usuario:</strong> admin</p>
                    <p><strong>Contraseña:</strong> admin123</p>
                </div>
                <p style="margin: 0; color: #6c757d; font-size: 0.8rem;">
                    &copy; 2024 Fábrica de Fideos "La Tradición"
                </p>
            </div>
        </div>
    </div>

    <script>
        // Efectos de interacción
        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input[type="text"], input[type="password"]');
            
            inputs.forEach(input => {
                // Efecto al enfocar
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'translateY(-2px)';
                });
                
                // Efecto al perder el foco
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'translateY(0)';
                });
                
                // Validación en tiempo real
                input.addEventListener('input', function() {
                    if (this.value.trim() !== '') {
                        this.style.borderColor = '#28a745';
                    } else {
                        this.style.borderColor = '#e9ecef';
                    }
                });
            });
            
            // Prevenir envío del formulario con Enter en campos individuales
            document.getElementById('usuario').addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    e.preventDefault();
                    document.getElementById('password').focus();
                }
            });
            
            // Efecto de carga al enviar el formulario
            const form = document.querySelector('form');
            form.addEventListener('submit', function() {
                const btn = this.querySelector('button[type="submit"]');
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Iniciando sesión...';
                btn.disabled = true;
            });
            
            // Auto-focus en el campo de usuario
            document.getElementById('usuario').focus();
        });

        // Mostrar/ocultar contraseña (función adicional)
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
        }
    </script>
</body>
</html>