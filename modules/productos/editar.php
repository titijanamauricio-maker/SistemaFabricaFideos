<?php
$titulo_pagina = "Editar Producto";
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$producto = obtener_producto($pdo, $id);

if (!$producto) {
    header("Location: index.php?error=Producto no encontrado");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = limpiar_datos($_POST['codigo']);
    $nombre = limpiar_datos($_POST['nombre']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    $precio = $_POST['precio'];
    $stock_minimo = $_POST['stock_minimo'];
    
    try {
        $stmt = $pdo->prepare("UPDATE productos SET codigo = ?, nombre = ?, descripcion = ?, precio = ?, stock_minimo = ? WHERE id = ?");
        $stmt->execute([$codigo, $nombre, $descripcion, $precio, $stock_minimo, $id]);
        
        header("Location: index.php?success=Producto actualizado correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al actualizar producto: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Editar Producto</h1>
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
                           value="<?php echo $producto['codigo']; ?>" maxlength="20">
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre del Producto *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           value="<?php echo $producto['nombre']; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"><?php echo $producto['descripcion']; ?></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="precio">Precio de Venta *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-dollar-sign"></i>
                        <input type="number" id="precio" name="precio" required 
                               step="0.01" min="0" value="<?php echo $producto['precio']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Actual</label>
                    <input type="number" id="stock" value="<?php echo $producto['stock']; ?>" disabled>
                    <small>El stock se modifica mediante movimientos</small>
                </div>
                
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" required 
                           min="0" value="<?php echo $producto['stock_minimo']; ?>">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Actualizar Producto
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>