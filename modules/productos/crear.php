<?php
$titulo_pagina = "Crear Producto";
require_once '../../includes/header.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = limpiar_datos($_POST['codigo']);
    $nombre = limpiar_datos($_POST['nombre']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $stock_minimo = $_POST['stock_minimo'];
    
    try {
        $stmt = $pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$codigo, $nombre, $descripcion, $precio, $stock, $stock_minimo]);
        
        // Registrar movimiento de entrada inicial
        $producto_id = $pdo->lastInsertId();
        registrar_movimiento($pdo, 'entrada', $producto_id, null, $stock, 'Stock inicial del producto');
        
        header("Location: index.php?success=Producto creado correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al crear producto: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Crear Nuevo Producto</h1>
    <a href="index.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Volver a Productos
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
                    <label for="codigo">Código del Producto *</label>
                    <input type="text" id="codigo" name="codigo" required 
                           placeholder="Ej: FIDE-001" maxlength="20">
                    <small>Identificador único para el producto</small>
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre del Producto *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           placeholder="Ej: Tallarín Tradicional">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" 
                          placeholder="Descripción detallada del producto..."></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="precio">Precio de Venta *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-dollar-sign"></i>
                        <input type="number" id="precio" name="precio" required 
                               step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Inicial *</label>
                    <input type="number" id="stock" name="stock" required 
                           min="0" placeholder="0">
                </div>
                
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" required 
                           min="0" placeholder="10" value="10">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Producto
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>