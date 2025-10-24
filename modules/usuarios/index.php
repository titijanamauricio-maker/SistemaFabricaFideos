<?php
$titulo_pagina = "Gestión de Usuarios";
require_once '../../includes/header.php';

// Solo administradores pueden acceder
if (!es_admin()) {
    header("Location: ../dashboard/index.php");
    exit();
}

// Obtener usuarios
$stmt = $pdo->query("SELECT * FROM usuarios WHERE activo = TRUE ORDER BY nombre");
$usuarios = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="header-actions">
        <a href="crear.php" class="btn btn-primary">
            <i class="fas fa-user-plus"></i>
            Nuevo Usuario
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Lista de Usuarios</h3>
        <div class="card-actions">
            <div class="search-box">
                <i class="fas fa-search"></i>
                <input type="text" id="searchInput" placeholder="Buscar usuarios...">
            </div>
        </div>
    </div>
    
    <div class="card-content">
        <?php if (count($usuarios) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="usersTable">
                    <thead>
                        <tr>
                            <th>Nombre</th>
                            <th>Usuario</th>
                            <th>Email</th>
                            <th>Rol</th>
                            <th>Fecha de Creación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($usuarios as $usuario): ?>
                        <tr>
                            <td>
                                <div class="product-info">
                                    <i class="fas fa-user"></i>
                                    <span><?php echo $usuario['nombre']; ?></span>
                                </div>
                            </td>
                            <td><?php echo $usuario['usuario']; ?></td>
                            <td><?php echo $usuario['email']; ?></td>
                            <td>
                                <span class="badge <?php echo $usuario['rol'] == 'admin' ? 'badge-primary' : 'badge-secondary'; ?>">
                                    <?php echo $usuario['rol'] == 'admin' ? 'Administrador' : 'Usuario'; ?>
                                </span>
                            </td>
                            <td><?php echo formato_fecha($usuario['fecha_creacion']); ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="editar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-sm btn-outline" title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if ($usuario['id'] != $_SESSION['usuario_id']): ?>
                                    <a href="eliminar.php?id=<?php echo $usuario['id']; ?>" class="btn btn-sm btn-danger" title="Eliminar" onclick="return confirm('¿Está seguro de eliminar este usuario?')">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-users"></i>
                <h3>No hay usuarios registrados</h3>
                <p>Comienza agregando el primer usuario al sistema</p>
                <a href="crear.php" class="btn btn-primary">
                    <i class="fas fa-user-plus"></i>
                    Agregar Usuario
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
// Búsqueda en tiempo real
document.getElementById('searchInput').addEventListener('keyup', function() {
    const searchTerm = this.value.toLowerCase();
    const rows = document.querySelectorAll('#usersTable tbody tr');
    
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(searchTerm) ? '' : 'none';
    });
});
</script>

<?php require_once '../../includes/footer.php'; ?>