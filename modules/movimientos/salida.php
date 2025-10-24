<?php
$titulo_pagina = "Salida de Stock";
require_once '../../includes/header.php';

// Obtener productos y materias primas
$stmt_productos = $pdo->query("SELECT * FROM productos WHERE activo = TRUE ORDER BY nombre");
$productos = $stmt_productos->fetchAll();

$stmt_materias = $pdo->query("SELECT * FROM materias_primas WHERE activo = TRUE ORDER BY nombre");
$materias_primas = $stmt_materias->fetchAll();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo_item = $_POST['tipo_item'];
    $item_id = $_POST['item_id'];
    $cantidad = $_POST['cantidad'];
    $motivo = limpiar_datos($_POST['motivo']);
    
    try {
        // Verificar stock disponible
        if ($tipo_item == 'producto') {
            $stmt = $pdo->prepare("SELECT stock FROM productos WHERE id = ?");
            $stmt->execute([$item_id]);
            $stock_actual = $stmt->fetch()['stock'];
            
            if ($stock_actual < $cantidad) {
                $error = "Stock insuficiente. Stock actual: $stock_actual";
            } else {
                registrar_movimiento($pdo, 'salida', $item_id, null, $cantidad, $motivo);
                $stmt = $pdo->prepare("UPDATE productos SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$cantidad, $item_id]);
            }
        } else {
            $stmt = $pdo->prepare("SELECT stock FROM materias_primas WHERE id = ?");
            $stmt->execute([$item_id]);
            $stock_actual = $stmt->fetch()['stock'];
            
            if ($stock_actual < $cantidad) {
                $error = "Stock insuficiente. Stock actual: $stock_actual";
            } else {
                registrar_movimiento($pdo, 'salida', null, $item_id, $cantidad, $motivo);
                $stmt = $pdo->prepare("UPDATE materias_primas SET stock = stock - ? WHERE id = ?");
                $stmt->execute([$cantidad, $item_id]);
            }
        }
        
        if (!isset($error)) {
            header("Location: index.php?success=Salida de stock registrada correctamente");
            exit();
        }
    } catch (PDOException $e) {
        $error = "Error al registrar salida: " . $e->getMessage();
    }
}
?>

<div class="page-header">
    <h1>Salida de Stock</h1>
    <a href="index.php" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i>
        Volver a Movimientos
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
                <label for="tipo_item">Tipo de Item *</label>
                <select id="tipo_item" name="tipo_item" required onchange="actualizarItems()">
                    <option value="">Seleccionar tipo...</option>
                    <option value="producto">Producto Terminado</option>
                    <option value="materia_prima">Materia Prima</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="item_id">Item *</label>
                <select id="item_id" name="item_id" required disabled>
                    <option value="">Seleccione primero el tipo</option>
                </select>
            </div>
            
            <div class="form-grid">
                <div class="form-group">
                    <label for="cantidad">Cantidad *</label>
                    <input type="number" id="cantidad" name="cantidad" required 
                           step="0.01" min="0.01" placeholder="0.00">
                </div>
                
                <div class="form-group">
                    <label for="stock_actual">Stock Actual</label>
                    <input type="text" id="stock_actual" disabled placeholder="--">
                    <small>Stock actual del item seleccionado</small>
                </div>
            </div>
            
            <div class="form-group">
                <label for="motivo">Motivo de la Salida *</label>
                <select id="motivo" name="motivo" required>
                    <option value="">Seleccionar motivo...</option>
                    <option value="Venta">Venta</option>
                    <option value="Consumo interno">Consumo interno</option>
                    <option value="Ajuste de inventario">Ajuste de inventario</option>
                    <option value="Daño o pérdida">Daño o pérdida</option>
                    <option value="Muestra o demostración">Muestra o demostración</option>
                    <option value="Otro">Otro</option>
                </select>
            </div>
            
            <div class="form-group" id="motivo_otro_group" style="display: none;">
                <label for="motivo_otro">Especificar Motivo</label>
                <input type="text" id="motivo_otro" name="motivo_otro" 
                       placeholder="Especifique el motivo de la salida...">
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-check-circle"></i>
                    Registrar Salida
                </button>
                <a href="index.php" class="btn btn-outline">Cancelar</a>
            </div>
        </form>
    </div>
</div>

<script>
const productos = <?php echo json_encode($productos); ?>;
const materiasPrimas = <?php echo json_encode($materias_primas); ?>;

function actualizarItems() {
    const tipo = document.getElementById('tipo_item').value;
    const select = document.getElementById('item_id');
    const stockActual = document.getElementById('stock_actual');
    
    select.innerHTML = '<option value="">Seleccionar item...</option>';
    select.disabled = !tipo;
    stockActual.value = '--';
    
    if (tipo === 'producto') {
        productos.forEach(producto => {
            select.innerHTML += `<option value="${producto.id}" data-stock="${producto.stock}">${producto.nombre} (Stock: ${producto.stock})</option>`;
        });
    } else if (tipo === 'materia_prima') {
        materiasPrimas.forEach(materia => {
            select.innerHTML += `<option value="${materia.id}" data-stock="${materia.stock}">${materia.nombre} (Stock: ${materia.stock} ${materia.unidad_medida})</option>`;
        });
    }
}

// Actualizar stock actual cuando se selecciona un item
document.getElementById('item_id').addEventListener('change', function() {
    const selectedOption = this.options[this.selectedIndex];
    const stockActual = document.getElementById('stock_actual');
    
    if (selectedOption.value) {
        stockActual.value = selectedOption.getAttribute('data-stock');
    } else {
        stockActual.value = '--';
    }
});

// Mostrar campo para motivo personalizado
document.getElementById('motivo').addEventListener('change', function() {
    const motivoOtroGroup = document.getElementById('motivo_otro_group');
    motivoOtroGroup.style.display = this.value === 'Otro' ? 'block' : 'none';
    
    // Si se selecciona "Otro", usar el campo personalizado
    if (this.value === 'Otro') {
        document.getElementById('motivo_otro').required = true;
    } else {
        document.getElementById('motivo_otro').required = false;
    }
});

// Validar cantidad vs stock disponible
document.getElementById('cantidad').addEventListener('blur', function() {
    const cantidad = parseFloat(this.value);
    const stockActual = parseFloat(document.getElementById('stock_actual').value);
    
    if (!isNaN(cantidad) && !isNaN(stockActual) && stockActual > 0) {
        if (cantidad > stockActual) {
            alert(`Advertencia: La cantidad solicitada (${cantidad}) excede el stock disponible (${stockActual})`);
        }
    }
});
</script>

<?php require_once '../../includes/footer.php'; ?>