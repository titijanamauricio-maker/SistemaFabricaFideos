<?php
$titulo_pagina = "Crear Proveedor";
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nombre = limpiar_datos($_POST['nombre']);
    $contacto = limpiar_datos($_POST['contacto']);
    $telefono = limpiar_datos($_POST['telefono']);
    $email = limpiar_datos($_POST['email']);
    $direccion = limpiar_datos($_POST['direccion']);
    
    try {
        $stmt = $pdo->prepare("INSERT INTO proveedores (nombre, contacto, telefono, email, direccion) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$nombre, $contacto, $telefono, $email, $direccion]);
        
        header("Location: index.php?success=Proveedor creado correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al crear proveedor: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Crear Nuevo Proveedor</h1>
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
                       placeholder="Ej: Molinos Nacionales S.A.">
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="contacto">Persona de Contacto</label>
                    <input type="text" id="contacto" name="contacto" 
                           placeholder="Ej: Juan Pérez">
                </div>
                
                <div class="form-group">
                    <label for="telefono">Teléfono</label>
                    <input type="tel" id="telefono" name="telefono" 
                           placeholder="Ej: (01) 234-5678">
                </div>
            </div>
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" 
                       placeholder="Ej: contacto@proveedor.com">
            </div>
            
            <div class="form-group">
                <label for="direccion">Dirección</label>
                <textarea id="direccion" name="direccion" rows="3" 
                          placeholder="Dirección completa del proveedor..."></textarea>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Proveedor
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>