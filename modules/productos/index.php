<?php
$titulo_pagina = "Productos Terminados";
require_once '../../includes/header.php';

// Obtener productos
$stmt = $pdo->query("SELECT * FROM productos WHERE activo = TRUE ORDER BY nombre");
$productos = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="header-actions">
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nuevo Producto
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Lista de Productos</h3>
        <div class="card-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar productos...">
            </div>
        </div>
    </div>
    
    <div class="card-content">
        <?php if (count($productos) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="productsTable">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Descripción</th>
                            <th>Precio Venta</th>
                            <th>Stock</th>
                            <th>Stock Mínimo</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($productos as $producto): ?>
                        <tr>
                            <td>
                                <span class="badge badge-secondary"><?php echo $producto['codigo']; ?></span>
                            </td>
                            <td>
                                <div class="product-info">
                                    <i class="fas fa-pasta"></i>
                                    <span><?php echo $producto['nombre']; ?></span>
                                </div>
                            </td>
                            <td><?php echo $producto['descripcion'] ?: 'Sin descripción'; ?></td>
                            <td class="text-right"><?php echo formato_moneda($producto['precio_venta']); ?></td>
                            <td>
                                <span class="stock-indicator <?php echo $producto['stock_actual'] <= $producto['stock_minimo'] ? 'low' : 'normal'; ?>">
                                    <?php echo $producto['stock_actual']; ?>
                                </span>
                            </td>
                            <td><?php echo $producto['stock_minimo']; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="editar.php?id=<?php echo $producto['id']; ?>" class="btn btn-sm btn-outline" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?php echo $producto['id']; ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este producto?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h3>No hay productos registrados</h3>
                <p>Comienza agregando tu primer producto al inventario</p>
                <a href="crear.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Agregar Producto
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#productsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>