<?php
$titulo_pagina = "Dashboard";
require_once '../../includes/header.php';

// Inicializar variables con valores por defecto
$total_productos = 0;
$stock_productos = 0;
$valor_productos = 0;
$total_materias = 0;
$stock_materias = 0;
$movimientos_hoy = 0;
$productos_bajo_stock = [];
$materias_bajo_stock = [];
$movimientos_recientes = [];
$error_bd = null;

// Obtener estadísticas
try {
    // Productos
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM productos WHERE activo = TRUE");
    $total_productos = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT SUM(stock) as total FROM productos WHERE activo = TRUE");
    $stock_productos = $stmt->fetch()['total'] ?? 0;
    
    $stmt = $pdo->query("SELECT SUM(stock * precio) as total FROM productos WHERE activo = TRUE");
    $valor_productos = $stmt->fetch()['total'] ?? 0;

    // Materias primas
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM materias_primas WHERE activo = TRUE");
    $total_materias = $stmt->fetch()['total'];
    
    $stmt = $pdo->query("SELECT SUM(stock) as total FROM materias_primas WHERE activo = TRUE");
    $stock_materias = $stmt->fetch()['total'] ?? 0;

    // Movimientos del día
    $hoy = date('Y-m-d');
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM movimientos WHERE DATE(fecha_movimiento) = ?");
    $stmt->execute([$hoy]);
    $movimientos_hoy = $stmt->fetch()['total'];

    // Productos con stock bajo
    $stmt = $pdo->query("SELECT * FROM productos WHERE stock <= stock_minimo AND activo = TRUE ORDER BY stock ASC LIMIT 5");
    $productos_bajo_stock = $stmt->fetchAll();

    // Materias primas con stock bajo
    $stmt = $pdo->query("SELECT * FROM materias_primas WHERE stock <= stock_minimo AND activo = TRUE ORDER BY stock ASC LIMIT 5");
    $materias_bajo_stock = $stmt->fetchAll();

    // Movimientos recientes
    $stmt = $pdo->query("SELECT m.*, p.nombre as producto_nombre, mp.nombre as materia_nombre, u.nombre as usuario_nombre 
                         FROM movimientos m 
                         LEFT JOIN productos p ON m.producto_id = p.id 
                         LEFT JOIN materias_primas mp ON m.materia_prima_id = mp.id 
                         LEFT JOIN usuarios u ON m.usuario_id = u.id 
                         ORDER BY m.fecha_movimiento DESC LIMIT 10");
    $movimientos_recientes = $stmt->fetchAll();

} catch (PDOException $e) {
    $error_bd = "Error al cargar estadísticas: " . $e->getMessage();
}
?>

<?php if ($error_bd): ?>
<div class="alert alert-danger">
    <?php echo $error_bd; ?>
</div>
<?php endif; ?>

<div class="dashboard-grid">
    <!-- Estadísticas principales -->
    <div class="stats-row">
        <div class="stat-card">
            <div class="stat-icon primary">
                <i class="fas fa-boxes"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_productos; ?></h3>
                <p>Productos Activos</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon success">
                <i class="fas fa-seedling"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $total_materias; ?></h3>
                <p>Materias Primas</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon warning">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo $movimientos_hoy; ?></h3>
                <p>Movimientos Hoy</p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon info">
                <i class="fas fa-dollar-sign"></i>
            </div>
            <div class="stat-info">
                <h3><?php echo formato_moneda($valor_productos); ?></h3>
                <p>Valor Inventario</p>
            </div>
        </div>
    </div>

    <!-- Alertas de stock bajo -->
    <div class="alerts-row">
        <div class="alert-card warning">
            <div class="alert-header">
                <i class="fas fa-exclamation-triangle"></i>
                <h3>Productos con Stock Bajo</h3>
            </div>
            <div class="alert-content">
                <?php if (count($productos_bajo_stock) > 0): ?>
                    <?php foreach ($productos_bajo_stock as $producto): ?>
                    <div class="alert-item">
                        <span class="product-name"><?php echo htmlspecialchars($producto['nombre']); ?></span>
                        <span class="stock-info">
                            <strong class="stock-low"><?php echo $producto['stock']; ?></strong>
                            / <?php echo $producto['stock_minimo']; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-success">Todos los productos tienen stock suficiente</p>
                <?php endif; ?>
            </div>
        </div>

        <div class="alert-card danger">
            <div class="alert-header">
                <i class="fas fa-exclamation-circle"></i>
                <h3>Materias Primas con Stock Bajo</h3>
            </div>
            <div class="alert-content">
                <?php if (count($materias_bajo_stock) > 0): ?>
                    <?php foreach ($materias_bajo_stock as $materia): ?>
                    <div class="alert-item">
                        <span class="product-name"><?php echo htmlspecialchars($materia['nombre']); ?></span>
                        <span class="stock-info">
                            <strong class="stock-low"><?php echo $materia['stock']; ?></strong>
                            <?php echo htmlspecialchars($materia['unidad_medida']); ?> / <?php echo $materia['stock_minimo']; ?>
                        </span>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="text-success">Todas las materias primas tienen stock suficiente</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Movimientos recientes -->
    <div class="recent-activity">
        <div class="card">
            <div class="card-header">
                <h3>Movimientos Recientes</h3>
                <a href="../movimientos/index.php" class="btn btn-sm btn-outline">Ver Todos</a>
            </div>
            <div class="card-content">
                <?php if (count($movimientos_recientes) > 0): ?>
                    <div class="activity-list">
                        <?php foreach ($movimientos_recientes as $movimiento): ?>
                        <div class="activity-item">
                            <div class="activity-icon <?php echo $movimiento['tipo'] == 'entrada' ? 'success' : 'danger'; ?>">
                                <i class="fas fa-<?php echo $movimiento['tipo'] == 'entrada' ? 'plus' : 'minus'; ?>"></i>
                            </div>
                            <div class="activity-info">
                                <p>
                                    <strong><?php echo htmlspecialchars($movimiento['usuario_nombre']); ?></strong>
                                    <?php echo $movimiento['tipo'] == 'entrada' ? 'agregó' : 'retiró'; ?>
                                    <strong><?php echo $movimiento['cantidad']; ?></strong>
                                    <?php 
                                    if ($movimiento['producto_id']) {
                                        echo 'unidades de ' . htmlspecialchars($movimiento['producto_nombre']);
                                    } else {
                                        echo htmlspecialchars($movimiento['materia_nombre']);
                                    }
                                    ?>
                                </p>
                                <small><?php echo formato_fecha($movimiento['fecha_movimiento']); ?></small>
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted">No hay movimientos recientes</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>