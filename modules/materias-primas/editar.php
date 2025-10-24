<?php
$titulo_pagina = "Editar Materia Prima";
require_once '../../includes/header.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];
$materia_prima = obtener_materia_prima($pdo, $id);

if (!$materia_prima) {
    header("Location: index.php?error=Materia prima no encontrada");
    exit();
}

// Obtener proveedores
$stmt = $pdo->query("SELECT * FROM proveedores WHERE activo = TRUE ORDER BY nombre");
$proveedores = $stmt->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $codigo = limpiar_datos($_POST['codigo']);
    $nombre = limpiar_datos($_POST['nombre']);
    $descripcion = limpiar_datos($_POST['descripcion']);
    $unidad_medida = limpiar_datos($_POST['unidad_medida']);
    $precio = $_POST['precio'];
    $stock_minimo = $_POST['stock_minimo'];
    $proveedor_id = $_POST['proveedor_id'] ?: null;
    
    try {
        $stmt = $pdo->prepare("UPDATE materias_primas SET codigo = ?, nombre = ?, descripcion = ?, unidad_medida = ?, precio = ?, stock_minimo = ?, proveedor_id = ? WHERE id = ?");
        $stmt->execute([$codigo, $nombre, $descripcion, $unidad_medida, $precio, $stock_minimo, $proveedor_id, $id]);
        
        header("Location: index.php?success=Materia prima actualizada correctamente");
        exit();
    } catch (PDOException $e) {
        $error = "Error al actualizar materia prima: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Editar Materia Prima</h1>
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
                           value="<?php echo $materia_prima['codigo']; ?>" maxlength="20">
                </div>
                
                <div class="form-group">
                    <label for="nombre">Nombre *</label>
                    <input type="text" id="nombre" name="nombre" required 
                           value="<?php echo $materia_prima['nombre']; ?>">
                </div>
            </div>
            
            <div class="form-group">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" rows="3"><?php echo $materia_prima['descripcion']; ?></textarea>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="unidad_medida">Unidad de Medida *</label>
                    <select id="unidad_medida" name="unidad_medida" required>
                        <option value="kg" <?php echo $materia_prima['unidad_medida'] == 'kg' ? 'selected' : ''; ?>>Kilogramos (kg)</option>
                        <option value="g" <?php echo $materia_prima['unidad_medida'] == 'g' ? 'selected' : ''; ?>>Gramos (g)</option>
                        <option value="l" <?php echo $materia_prima['unidad_medida'] == 'l' ? 'selected' : ''; ?>>Litros (l)</option>
                        <option value="ml" <?php echo $materia_prima['unidad_medida'] == 'ml' ? 'selected' : ''; ?>>Mililitros (ml)</option>
                        <option value="unidad" <?php echo $materia_prima['unidad_medida'] == 'unidad' ? 'selected' : ''; ?>>Unidades</option>
                        <option value="paquete" <?php echo $materia_prima['unidad_medida'] == 'paquete' ? 'selected' : ''; ?>>Paquetes</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label for="proveedor_id">Proveedor</label>
                    <select id="proveedor_id" name="proveedor_id">
                        <option value="">Sin proveedor</option>
                        <?php foreach ($proveedores as $proveedor): ?>
                        <option value="<?php echo $proveedor['id']; ?>" <?php echo $materia_prima['proveedor_id'] == $proveedor['id'] ? 'selected' : ''; ?>>
                            <?php echo $proveedor['nombre']; ?>
                        </option>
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
                               step="0.01" min="0" value="<?php echo $materia_prima['precio']; ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock Actual</label>
                    <input type="number" id="stock" value="<?php echo $materia_prima['stock']; ?>" disabled>
                    <small>El stock se modifica mediante movimientos</small>
                </div>
                
                <div class="form-group">
                    <label for="stock_minimo">Stock Mínimo *</label>
                    <input type="number" id="stock_minimo" name="stock_minimo" required 
                           step="0.01" min="0" value="<?php echo $materia_prima['stock_minimo']; ?>">
                </div>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i>
                    Actualizar Materia Prima
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>