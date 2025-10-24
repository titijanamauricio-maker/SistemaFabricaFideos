<?php
$titulo_pagina = "Proveedores";
require_once '../../includes/header.php';

// Obtener proveedores
$stmt = $pdo->query("SELECT * FROM proveedores WHERE activo = TRUE ORDER BY nombre");
$proveedores = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="header-actions">
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-plus"></i>
            Nuevo Proveedor
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Lista de Proveedores</h3>
        <div class="card-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar proveedores...">
            </div>
        </div>
    </div>
    
    <div class="card-content">
        <?php if (count($proveedores) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="suppliersTable">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th>Email</th>
                            <th>Dirección</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proveedores as $proveedor): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <i class="fas fa-truck"></i>
                                    <span><?php echo $proveedor['nombre']; ?></span>
                                </div>
                            </td>
                            <td><?php echo $proveedor['contacto'] ?: 'No especificado'; ?></td>
                            <td><?php echo $proveedor['telefono'] ?: 'No especificado'; ?></td>
                            <td><?php echo $proveedor['email'] ?: 'No especificado'; ?></td>
                            <td><?php echo $proveedor['direccion'] ?: 'No especificada'; ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="editar.php?id=<?php echo $proveedor['id']; ?>" class="btn btn-sm btn-outline" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="eliminar.php?id=<?php echo $proveedor['id']; ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este proveedor?')">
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
                <i class="fas fa-truck"></i>
                <h3>No hay proveedores registrados</h3>
                <p>Comienza agregando el primer proveedor al sistema</p>
                <a href="crear.php" class="btn btn-primary">
                    <i class="fas fa-plus"></i>
                    Agregar Proveedor
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#suppliersTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>