<?php
$titulo_pagina = "Crear Materia Prima";
require_once '../../includes/header.php';

// Obtener proveedores
$stmt = $pdo->query("SELECT * FROM proveedores WHERE activo = TRUE ORDER BY nombre");
$proveedores = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = limpiar_datos($_POST['codigo']);
    $nombre = limpiar_datos($_POST['nombre']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    $unidad_medida = limpiar_datos($_POST['unidad_medida']);
    $precio = $_POST['precio'];
    $stock = $_POST['stock'];
    $stock_minimo = $_POST['stock_minimo'];
    $proveedor_id = $_POST['proveedor_id'] ?: null;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO materias_primas (codigo, nombre, descripcion, unidad_medida, precio, stock, stock_minimo, proveedor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$codigo, $nombre, $descripcion, $unidad_medida, $precio, $stock, $stock_minimo, $proveedor_id]);
        
        // Registrar movimiento de entrada inicial
        $materia_prima_id = $pdo->lastInsertId();
        registrar_movimiento($pdo, 'entrada', null, $materia_prima_id, $stock, 'Stock inicial de materia prima');
        
        header("Location: index.php?success=Materia prima creada correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al crear materia prima: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Crear Nueva Materia Prima</h1>
    <a href="index.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Volver a Materias Primas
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
                    <label for="codigo">Código *</label>
                    <input type="text" id="codigo" name="codigo" required 
                           placeholder="Ej: MP-001" maxlength="20">
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           placeholder="Ej: Harina de Trigo">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3" 
                          placeholder="Descripción detallada de la materia prima..."></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida *</label>
                    <select id="unidad_medida" name="unidad_medida" required>
                        <option value="">Seleccionar unidad...</option>
                        <option value="kg">Kilogramos (kg)</option>
                        <option value="g">Gramos (g)</option>
                        <option value="l">Litros (l)</option>
                        <option value="ml">Mililitros (ml)</option>
                        <option value="unidad">Unidades</option>
                        <option value="paquete">Paquetes</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="proveedor_id">Proveedor</label>
                    <select id="proveedor_id" name="proveedor_id">
                        <option value="">Sin proveedor</option>
                        <?php foreach ($proveedores as $proveedor): ?>
                        <option value="<?php echo $proveedor['id']; ?>"><?php echo $proveedor['nombre']; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="precio">Precio por Unidad *</label>
                    <div class="input-with-icon">
                        <i class="fas fa-dollar-sign"></i>
                        <input type="number" id="precio" name="precio" required 
                               step="0.01" min="0" placeholder="0.00">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Inicial *</label>
                    <input type="number" id="stock" name="stock" required 
                           step="0.01" min="0" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" required 
                           step="0.01" min="0" placeholder="10.00" value="10.00">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Guardar Materia Prima
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>