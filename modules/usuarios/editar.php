<?php
$titulo_pagina = "Editar Usuario";
require_once '../../includes/header.php';

// Solo administradores pueden acceder
if (!es_admin()) {
    header("Location: ../dashboard/index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM usuarios WHERE id = ? AND activo = TRUE");
$stmt->execute([$id]);
$usuario = $stmt->fetch();

if (!$usuario) {
    header("Location: index.php?error=Usuario no encontrado");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = limpiar_datos($_POST['nombre']);
    $usuario_nuevo = limpiar_datos($_POST['usuario']);
    $email = limpiar_datos($_POST['email']);
    $rol = $_POST['rol'];
    $cambiar_password = isset($_POST['cambiar_password']);
    
    try {
        if ($cambiar_password && !empty($_POST['password'])) {
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            
            if ($password !== $confirm_password) {
                $error = "Las contraseñas no coinciden";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, usuario = ?, email = ?, password = ?, rol = ? WHERE id = ?");
                $stmt->execute([$nombre, $usuario_nuevo, $email, $password_hash, $rol, $id]);
            }
        } else {
            $stmt = $pdo->prepare("UPDATE usuarios SET nombre = ?, usuario = ?, email = ?, rol = ? WHERE id = ?");
            $stmt->execute([$nombre, $usuario_nuevo, $email, $rol, $id]);
        }
        
        if (!isset($error)) {
            header("Location: index.php?success=Usuario actualizado correctamente");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error al actualizar usuario: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Editar Usuario</h1>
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
                           value="<?php echo $usuario['nombre']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="usuario">Nombre de Usuario *</label>
                    <input type="text" id="usuario" name="usuario" required 
                           value="<?php echo $usuario['usuario']; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" required 
                       value="<?php echo $usuario['email']; ?>">
            </div>
            
            <div class="form-group">
                <label for="rol">Rol *</label>
                <select id="rol" name="rol" required>
                    <option value="usuario" <?php echo $usuario['rol'] == 'usuario' ? 'selected' : ''; ?>>Usuario</option>
                    <option value="admin" <?php echo $usuario['rol'] == 'admin' ? 'selected' : ''; ?>>Administrador</option>
                </select>
            </div>
            
            <div class="form-group">
                <label class="checkbox">
                    <input type="checkbox" id="cambiar_password" name="cambiar_password" onchange="togglePasswordFields()">
                    <span>Cambiar contraseña</span>
                </label>
            </div>
            
            <div id="password_fields" style="display: none;">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="password">Nueva Contraseña</label>
                        <input type="password" id="password" name="password" 
                               placeholder="Dejar en blanco para mantener la actual">
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmar Contraseña</label>
                        <input type="password" id="confirm_password" name="confirm_password" 
                               placeholder="Repita la nueva contraseña">
                    </div>
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Actualizar Usuario
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
function togglePasswordFields() {
    const cambiarPassword = document.getElementById('cambiar_password').checked;
    const passwordFields = document.getElementById('password_fields');
    
    passwordFields.style.display = cambiarPassword ? 'block' : 'none';
    
    if (cambiarPassword) {
        document.getElementById('password').required = true;
        document.getElementById('confirm_password').required = true;
    } else {
        document.getElementById('password').required = false;
        document.getElementById('confirm_password').required = false;
    }
}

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