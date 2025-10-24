<?php
$titulo_pagina = "Crear Usuario";
require_once '../../includes/header.php';

// Solo administradores pueden acceder
if (!es_admin()) {
    header("Location: ../dashboard/index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = limpiar_datos($_POST['nombre']);
    $usuario = limpiar_datos($_POST['usuario']);
    $email = limpiar_datos($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $rol = $_POST['rol'];
    
    if ($password !== $confirm_password) {
        $error = "Las contraseñas no coinciden";
    } else {
        try {
            $password_hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nombre, usuario, email, password, rol) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $usuario, $email, $password_hash, $rol]);
            
            header("Location: index.php?success=Usuario creado correctamente");
            exit();
        } catch (PDOException $e) {
            $error = "Error al crear usuario: " . $e->getMessage();
        }
    }
}
?>

<div class="page-header">
    <h1>Crear Nuevo Usuario</h1>
    <a href="index.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Volver a Usuarios
    </a>
</div>

<div class="card">
    <div class="card-content">
        <form method="POST" class="form">
            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $error; ?>
                </div>
            <?php endif; ?>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="nombre">Nombre Completo *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           placeholder="Ej: Juan Pérez">
                </div>
                
                <div class="form-group">
                    <label for="usuario">Nombre de Usuario *</label>
                    <input type="text" id="usuario" name="usuario" required 
                           placeholder="Ej: juan.perez">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required 
                       placeholder="Ej: juan@empresa.com">
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="password">Contraseña *</label>
                    <input type="password" id="password" name="password" required 
                           placeholder="Mínimo 6 caracteres" minlength="6">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirmar Contraseña *</label>
                    <input type="password" id="confirm_password" name="confirm_password" required 
                           placeholder="Repita la contraseña">
                </div>
            </div>
            
            <div class="form-group">
                <label for="rol">Rol *</label>
                <select id="rol" name="rol" required>
                    <option value="">Seleccionar rol...</option>
                    <option value="usuario">Usuario</option>
                    <option value="admin">Administrador</option>
                </select>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Crear Usuario
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
// Validación de contraseñas en tiempo real
document.getElementById('confirm_password').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.style.borderColor = '#dc3545';
    } else {
        this.style.borderColor = '#28a745';
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>