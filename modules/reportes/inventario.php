<?php
$titulo_pagina = "Reporte de Inventario";
require_once '../../includes/header.php';

// Obtener datos para el reporte
try {
    // Productos
    $stmt_productos = $pdo->query("SELECT * FROM productos WHERE activo = TRUE ORDER BY nombre");
    $productos = $stmt_productos->fetchAll();

    // Materias primas
    $stmt_materias = $pdo->query("SELECT mp.*, p.nombre as proveedor_nombre 
                                 FROM materias_primas mp 
                                 LEFT JOIN proveedores p ON mp.proveedor_id = p.id 
                                 WHERE mp.activo = TRUE 
                                 ORDER BY mp.nombre");
    $materias_primas = $stmt_materias->fetchAll();

    // Totales
    $stmt_totales = $pdo->query("SELECT 
                                COUNT(*) as total_productos,
                                COUNT(*) as total_materias,
                                SUM(p.stock) as stock_productos,
                                SUM(mp.stock) as stock_materias,
                                SUM(p.stock * p.precio) as valor_productos,
                                SUM(mp.stock * mp.precio) as valor_materias
                                FROM productos p, materias_primas mp 
                                WHERE p.activo = TRUE AND mp.activo = TRUE");
    $totales = $stmt_totales->fetch();

} catch (PDOException $e) {
    $error_bd = "Error al generar reporte: " . $e->getMessage();
}
?>

<div class="page-header">
    <div class="header-actions">
        <button onclick="window.print()" class="btn btn-primary">
            <i class="fas fa-print"></i>
            Imprimir Reporte
        </button>
        <a href="index.php" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i>
            Volver a Reportes
        </a>
    </div>
</div>

<div class="card report-card">
    <div class="card-header">
        <h3>Reporte de Inventario Completo</h3>
        <p class="report-date">Generado el: <?php echo date('d/m/Y H:i'); ?></p>
    </div>
    
    <div class="card-content">
        <!-- Resumen General -->
        <div class="report-section">
            <h4>Resumen General</h4>
            <div class="summary-grid">
                <div class="summary-item">
                    <span class="label">Total Productos:</span>
                    <span class="value"><?php echo $totales['total_productos']; ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Total Materias Primas:</span>
                    <span class="value"><?php echo $totales['total_materias']; ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Stock Productos:</span>
                    <span class="value"><?php echo $totales['stock_productos']; ?> unidades</span>
                </div>
                <div class="summary-item">
                    <span class="label">Stock Materias Primas:</span>
                    <span class="value"><?php echo $totales['stock_materias']; ?> unidades</span>
                </div>
                <div class="summary-item">
                    <span class="label">Valor Productos:</span>
                    <span class="value"><?php echo formato_moneda($totales['valor_productos']); ?></span>
                </div>
                <div class="summary-item">
                    <span class="label">Valor Materias Primas:</span>
                    <span class="value"><?php echo formato_moneda($totales['valor_materias']); ?></span>
                </div>
            </div>
        </div>

        <!-- Productos Terminados -->
        <div class="report-section">
            <h4>Productos Terminados</h4>
            <?php if (count($productos) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table report-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Stock</th>
                                <th>Stock Mínimo</th>
                                <th>Precio</th>
                                <th>Valor Total</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($productos as $producto): ?>
                            <tr>
                                <td><?php echo $producto['codigo']; ?></td>
                                <td><?php echo $producto['nombre']; ?></td>
                                <td><?php echo $producto['stock']; ?></td>
                                <td><?php echo $producto['stock_minimo']; ?></td>
                                <td><?php echo formato_moneda($producto['precio']); ?></td>
                                <td><?php echo formato_moneda($producto['stock'] * $producto['precio']); ?></td>
                                <td>
                                    <?php if ($producto['stock'] <= $producto['stock_minimo']): ?>
                                        <span class="badge badge-danger">Stock Bajo</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Normal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No hay productos registrados</p>
            <?php endif; ?>
        </div>

        <!-- Materias Primas -->
        <div class="report-section">
            <h4>Materias Primas</h4>
            <?php if (count($materias_primas) > 0): ?>
                <div class="table-responsive">
                    <table class="data-table report-table">
                        <thead>
                            <tr>
                                <th>Código</th>
                                <th>Nombre</th>
                                <th>Unidad</th>
                                <th>Stock</th>
                                <th>Stock Mínimo</th>
                                <th>Precio</th>
                                <th>Valor Total</th>
                                <th>Proveedor</th>
                                <th>Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($materias_primas as $materia): ?>
                            <tr>
                                <td><?php echo $materia['codigo']; ?></td>
                                <td><?php echo $materia['nombre']; ?></td>
                                <td><?php echo $materia['unidad_medida']; ?></td>
                                <td><?php echo $materia['stock']; ?></td>
                                <td><?php echo $materia['stock_minimo']; ?></td>
                                <td><?php echo formato_moneda($materia['precio']); ?></td>
                                <td><?php echo formato_moneda($materia['stock'] * $materia['precio']); ?></td>
                                <td><?php echo $materia['proveedor_nombre'] ?: 'No asignado'; ?></td>
                                <td>
                                    <?php if ($materia['stock'] <= $materia['stock_minimo']): ?>
                                        <span class="badge badge-danger">Stock Bajo</span>
                                    <?php else: ?>
                                        <span class="badge badge-success">Normal</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted">No hay materias primas registradas</p>
            <?php endif; ?>
        </div>

        <!-- Alertas de Stock Bajo -->
        <div class="report-section">
            <h4>Alertas de Stock Bajo</h4>
            <?php
            $productos_bajo_stock = array_filter($productos, function($p) { return $p['stock'] <= $p['stock_minimo']; });
            $materias_bajo_stock = array_filter($materias_primas, function($m) { return $m['stock'] <= $m['stock_minimo']; });
            ?>
            
            <?php if (count($productos_bajo_stock) > 0 || count($materias_bajo_stock) > 0): ?>
                <?php if (count($productos_bajo_stock) > 0): ?>
                <div class="alert alert-warning">
                    <h5>Productos con Stock Bajo</h5>
                    <ul>
                        <?php foreach ($productos_bajo_stock as $producto): ?>
                        <li><?php echo $producto['nombre']; ?> - Stock: <?php echo $producto['stock']; ?> (Mínimo: <?php echo $producto['stock_minimo']; ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
                
                <?php if (count($materias_bajo_stock) > 0): ?>
                <div class="alert alert-danger">
                    <h5>Materias Primas con Stock Bajo</h5>
                    <ul>
                        <?php foreach ($materias_bajo_stock as $materia): ?>
                        <li><?php echo $materia['nombre']; ?> - Stock: <?php echo $materia['stock']; ?> <?php echo $materia['unidad_medida']; ?> (Mínimo: <?php echo $materia['stock_minimo']; ?>)</li>
                        <?php endforeach; ?>
                    </ul>
                </div>
                <?php endif; ?>
            <?php else: ?>
                <p class="text-success">No hay alertas de stock bajo</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
@media print {
    .page-header, .btn, .sidebar, .top-bar {
        display: none !important;
    }
    
    .main-content {
        margin: 0 !important;
        padding: 0 !important;
    }
    
    .report-card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
    
    .report-section {
        page-break-inside: avoid;
    }
}
</style>

<?php require_once '../../includes/footer.php'; ?>