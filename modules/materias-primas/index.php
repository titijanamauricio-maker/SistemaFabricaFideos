<?php
$titulo_pagina = "Materias Primas";
require_once '../../includes/header.php';

// Obtener materias primas
$stmt = $pdo->query("SELECT mp.*, p.nombre as proveedor_nombre 
                     FROM materias_primas mp 
                     LEFT JOIN proveedores p ON mp.proveedor_id = p.id 
                     WHERE mp.activo = TRUE 
                     ORDER BY mp.nombre");
$materias_primas = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="header-actions">
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nueva Materia Prima
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Lista de Materias Primas</h3>
        <div class="card-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar materias primas...">
            </div>
        </div>
    </div>
    
    <div class="card-content">
        <?php if (count($materias_primas) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="materialsTable">
                    <thead>
                        <tr>
                            <th>Código</th>
                            <th>Nombre</th>
                            <th>Unidad</th>
                            <th>Stock</th>
                            <th>Stock Mínimo</th>
                            <th>Precio</th>
                            <th>Proveedor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($materias_primas as $materia): ?>
                        <tr>
                            <td>
                                <span class="badge badge-secondary"><?php echo $materia['codigo']; ?></span>
                            </td>
                            <td>
                                <div class="product-info">
                                    <i class="fas fa-seedling"></i>
                                    <span><?php echo $materia['nombre']; ?></span>
                                </div>
                            </td>
                            <td>
                                <span class="badge badge-outline"><?php echo $materia['unidad_medida']; ?></span>
                            </td>
                            <td>
                                <span class="stock-indicator <?php echo $materia['stock_actual'] <= $materia['stock_minimo'] ? 'low' : 'normal'; ?>">
                                    <?php echo $materia['stock_actual']; ?>
                                </span>
                            </td>
                            <td><?php echo $materia['stock_minimo']; ?></td>
                            <td class="text-right"><?php echo formato_moneda($materia['precio_unitario']); ?></td>
                            <td><?php echo $materia['proveedor_nombre'] ?: 'No asignado'; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="editar.php?id=<?php echo $materia['id']; ?>" class="btn btn-sm btn-outline" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?php echo $materia['id']; ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar esta materia prima?')">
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
                <i class="fas fa-seedling"></i>
                <h3>No hay materias primas registradas</h3>
                <p>Comienza agregando la primera materia prima al inventario</p>
                <a href="crear.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Agregar Materia Prima
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#materialsTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>