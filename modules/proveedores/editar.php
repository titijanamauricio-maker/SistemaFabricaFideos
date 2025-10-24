<?php
$titulo_pagina = "Editar Proveedor";
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$proveedor = obtener_proveedor($pdo, $id);

if (!$proveedor) {
    header("Location: index.php?error=Proveedor no encontrado");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = limpiar_datos($_POST['nombre']);
    $contacto = limpiar_datos($_POST['contacto']);
    $telefono = limpiar_datos($_POST['telefono']);
    $email = limpiar_datos($_POST['email']);
    $direccion = limpiar_datos($_POST['direccion']);
    
    try {
        $stmt = $pdo->prepare("UPDATE proveedores SET nombre = ?, contacto = ?, telefono = ?, email = ?, direccion = ? WHERE id = ?");
        $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion, $id]);
        
        header("Location: index.php?success=Proveedor actualizado correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al actualizar proveedor: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Editar Proveedor</h1>
    <a href="index.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Volver a Proveedores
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
            
            <div class="form-group">
                <label for="nombre">Nombre del Proveedor *</label>
                <input type="text" id="nombre" name="nombre" required 
                       value="<?php echo $proveedor['nombre']; ?>">
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="contacto">Persona de Contacto</label>
                    <input type="text" id="contacto" name="contacto" 
                           value="<?php echo $proveedor['contacto']; ?>">
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" 
                           value="<?php echo $proveedor['telefono']; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       value="<?php echo $proveedor['email']; ?>">
            </div>
            
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" rows="3"><?php echo $proveedor['direccion']; ?></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Actualizar Proveedor
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>