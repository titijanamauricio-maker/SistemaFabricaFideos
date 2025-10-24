<?php
$titulo_pagina = "Reportes y Estadísticas";
require_once '../../includes/header.php';

// Obtener estadísticas para reportes
try {
    // Productos más vendidos (basado en salidas)
    $stmt = $pdo->query("SELECT p.nombre, p.codigo, SUM(m.cantidad) as total_vendido 
                         FROM movimientos m 
                         JOIN productos p ON m.producto_id = p.id 
                         WHERE m.tipo = 'salida' 
                         GROUP BY p.id 
                         ORDER BY total_vendido DESC 
                         LIMIT 10");
    $productos_vendidos = $stmt->fetchAll();

    // Materias primas más utilizadas
    $stmt = $pdo->query("SELECT mp.nombre, mp.codigo, mp.unidad_medida, SUM(m.cantidad) as total_utilizado 
                         FROM movimientos m 
                         JOIN materias_primas mp ON m.materia_prima_id = mp.id 
                         WHERE m.tipo = 'salida' 
                         GROUP BY mp.id 
                         ORDER BY total_utilizado DESC 
                         LIMIT 10");
    $materias_utilizadas = $stmt->fetchAll();

    // Movimientos por mes (últimos 6 meses)
    $stmt = $pdo->query("SELECT 
                         DATE_FORMAT(fecha_movimiento, '%Y-%m') as mes,
                         COUNT(*) as total_movimientos,
                         SUM(CASE WHEN tipo = 'entrada' THEN 1 ELSE 0 END) as entradas,
                         SUM(CASE WHEN tipo = 'salida' THEN 1 ELSE 0 END) as salidas
                         FROM movimientos 
                         WHERE fecha_movimiento >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                         GROUP BY mes 
                         ORDER BY mes DESC");
    $movimientos_mensuales = $stmt->fetchAll();

    // Valor total del inventario
    $stmt = $pdo->query("SELECT 
                         SUM(p.stock * p.precio) as valor_productos,
                         SUM(mp.stock * mp.precio) as valor_materias,
                         (SUM(p.stock * p.precio) + SUM(mp.stock * mp.precio)) as valor_total
                         FROM productos p, materias_primas mp 
                         WHERE p.activo = TRUE AND mp.activo = TRUE");
    $valor_inventario = $stmt->fetch();

} catch (PDOException $e) {
    $error_bd = "Error al generar reportes: " . $e->getMessage();
}
?>

<div class="page-header">
    <div class="header-actions">
        <a href="inventario.php" class="btn btn-primary">
            <i class="fas fa-file-pdf"></i>
            Reporte de Inventario
        </a>
    </div>
</div>

<div class="reports-grid">
    <!-- Resumen del Inventario -->
    <div class="card">
        <div class="card-header">
            <h3>Resumen del Inventario</h3>
        </div>
        <div class="card-content">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon primary">
                        <i class="fas fa-boxes"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formato_moneda($valor_inventario['valor_productos'] ?? 0); ?></h3>
                        <p>Valor Productos</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon success">
                        <i class="fas fa-seedling"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formato_moneda($valor_inventario['valor_materias'] ?? 0); ?></h3>
                        <p>Valor Materias Primas</p>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon warning">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?php echo formato_moneda($valor_inventario['valor_total'] ?? 0); ?></h3>
                        <p>Valor Total</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Productos Más Vendidos -->
    <div class="card">
        <div class="card-header">
            <h3>Productos Más Vendidos</h3>
        </div>
        <div class="card-content">
            <?php if (count($productos_vendidos) > 0): ?>
                <div class="ranking-list">
                    <?php foreach ($productos_vendidos as $index => $producto): ?>
                    <div class="ranking-item">
                        <div class="rank">#<?php echo $index + 1; ?></div>
                        <div class="product-info">
                            <strong><?php echo $producto['nombre']; ?></strong>
                            <small><?php echo $producto['codigo']; ?></small>
                        </div>
                        <div class="amount">
                            <span class="badge badge-primary"><?php echo intval($producto['total_vendido']); ?> unidades</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No hay datos de ventas disponibles</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Materias Primas Más Utilizadas -->
    <div class="card">
        <div class="card-header">
            <h3>Materias Primas Más Utilizadas</h3>
        </div>
        <div class="card-content">
            <?php if (count($materias_utilizadas) > 0): ?>
                <div class="ranking-list">
                    <?php foreach ($materias_utilizadas as $index => $materia): ?>
                    <div class="ranking-item">
                        <div class="rank">#<?php echo $index + 1; ?></div>
                        <div class="product-info">
                            <strong><?php echo $materia['nombre']; ?></strong>
                            <small><?php echo $materia['codigo']; ?></small>
                        </div>
                        <div class="amount">
                            <span class="badge badge-success"><?php echo $materia['total_utilizado']; ?> <?php echo $materia['unidad_medida']; ?></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No hay datos de consumo disponibles</p>
            <?php endif; ?>
        </div>
    </div>

    <!-- Movimientos Mensuales -->
    <div class="card">
        <div class="card-header">
            <h3>Movimientos por Mes (Últimos 6 meses)</h3>
        </div>
        <div class="card-content">
            <?php if (count($movimientos_mensuales) > 0): ?>
                <div class="movements-chart">
                    <?php foreach ($movimientos_mensuales as $mes): ?>
                    <div class="month-stats">
                        <div class="month-name">
                            <?php echo date('M Y', strtotime($mes['mes'] . '-01')); ?>
                        </div>
                        <div class="stats-bars">
                            <div class="stat-bar">
                                <span class="label">Entradas:</span>
                                <span class="value success"><?php echo $mes['entradas']; ?></span>
                            </div>
                            <div class="stat-bar">
                                <span class="label">Salidas:</span>
                                <span class="value danger"><?php echo $mes['salidas']; ?></span>
                            </div>
                            <div class="stat-bar">
                                <span class="label">Total:</span>
                                <span class="value primary"><?php echo $mes['total_movimientos']; ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-muted">No hay movimientos registrados en los últimos meses</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../../includes/footer.php'; ?>