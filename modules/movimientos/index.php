<?php
$titulo_pagina = "Movimientos de Inventario";
require_once '../../includes/header.php';

// Construir consulta con filtros
$where = "1=1";
$params = [];

if (isset($_GET['tipo']) && $_GET['tipo'] != '') {
    $where .= " AND m.tipo = ?";
    $params[] = $_GET['tipo'];
}

if (isset($_GET['fecha_desde']) && $_GET['fecha_desde'] != '') {
    $where .= " AND DATE(m.fecha_movimiento) >= ?";
    $params[] = $_GET['fecha_desde'];
}

if (isset($_GET['fecha_hasta']) && $_GET['fecha_hasta'] != '') {
    $where .= " AND DATE(m.fecha_movimiento) <= ?";
    $params[] = $_GET['fecha_hasta'];
}

$sql = "SELECT m.*, 
               p.nombre as producto_nombre,
               p.codigo as producto_codigo,
               mp.nombre as materia_prima_nombre,
               mp.codigo as materia_prima_codigo,
               mp.unidad_medida,
               u.nombre as usuario_nombre
        FROM movimientos m
        LEFT JOIN productos p ON m.producto_id = p.id
        LEFT JOIN materias_primas mp ON m.materia_prima_id = mp.id
        LEFT JOIN usuarios u ON m.usuario_id = u.id
        WHERE $where
        ORDER BY m.fecha_movimiento DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$movimientos = $stmt->fetchAll();
?>

<div class="page-header">
    <div class="header-actions">
        <a href="entrada.php" class="btn btn-success">
            <i class="fas fa-plus-circle"></i>
            Entrada de Stock
        </a>
        <a href="salida.php" class="btn btn-danger">
            <i class="fas fa-minus-circle"></i>
            Salida de Stock
        </a>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Historial de Movimientos</h3>
        <div class="card-actions">
            <button class="btn btn-outline" onclick="exportarMovimientos()">
                <i class="fas fa-download"></i>
                Exportar
            </button>
        </div>
    </div>
    
    <div class="card-content">
        <!-- Filtros -->
        <div class="filters">
            <form method="GET" class="filter-form">
                <div class="form-grid">
                    <div class="form-group">
                        <label for="tipo">Tipo de Movimiento</label>
                        <select id="tipo" name="tipo">
                            <option value="">Todos los tipos</option>
                            <option value="entrada" <?php echo (isset($_GET['tipo']) && $_GET['tipo'] == 'entrada') ? 'selected' : ''; ?>>Entrada</option>
                            <option value="salida" <?php echo (isset($_GET['tipo']) && $_GET['tipo'] == 'salida') ? 'selected' : ''; ?>>Salida</option>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha_desde">Fecha Desde</label>
                        <input type="date" id="fecha_desde" name="fecha_desde" 
                               value="<?php echo $_GET['fecha_desde'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="fecha_hasta">Fecha Hasta</label>
                        <input type="date" id="fecha_hasta" name="fecha_hasta" 
                               value="<?php echo $_GET['fecha_hasta'] ?? ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-filter"></i>
                            Filtrar
                        </button>
                        <a href="index.php" class="btn btn-outline">Limpiar</a>
                    </div>
                </div>
            </form>
        </div>

        <?php if (count($movimientos) > 0): ?>
            <div class="table-responsive">
                <table class="data-table" id="movementsTable">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Tipo</th>
                            <th>Producto/Materia Prima</th>
                            <th>Cantidad</th>
                            <th>Motivo</th>
                            <th>Usuario</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($movimientos as $mov): ?>
                        <tr>
                            <td>
                                <small><?php echo formato_fecha($mov['fecha_movimiento']); ?></small>
                            </td>
                            <td>
                                <span class="badge <?php echo $mov['tipo'] == 'entrada' ? 'badge-success' : 'badge-danger'; ?>">
                                    <i class="fas fa-<?php echo $mov['tipo'] == 'entrada' ? 'plus' : 'minus'; ?>"></i>
                                    <?php echo $mov['tipo'] == 'entrada' ? 'Entrada' : 'Salida'; ?>
                                </span>
                            </td>
                            <td>
                                <div class="product-info">
                                    <i class="fas fa-<?php echo $mov['producto_id'] ? 'pasta' : 'seedling'; ?>"></i>
                                    <div>
                                        <strong>
                                            <?php 
                                            if ($mov['producto_id']) {
                                                echo $mov['producto_nombre'];
                                            } else {
                                                echo $mov['materia_prima_nombre'];
                                            }
                                            ?>
                                        </strong>
                                        <br>
                                        <small class="text-muted">
                                            <?php echo $mov['producto_id'] ? $mov['producto_codigo'] : $mov['materia_prima_codigo']; ?>
                                        </small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <strong><?php echo $mov['cantidad']; ?></strong>
                                <?php if ($mov['materia_prima_id']): ?>
                                    <small class="text-muted"><?php echo $mov['unidad_medida']; ?></small>
                                <?php else: ?>
                                    <small class="text-muted">unidades</small>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $mov['motivo']; ?></td>
                            <td><?php echo $mov['usuario_nombre']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-exchange-alt"></i>
                <h3>No hay movimientos registrados</h3>
                <p>Realiza el primer movimiento de inventario</p>
                <div class="empty-actions">
                    <a href="entrada.php" class="btn btn-success">
                        <i class="fas fa-plus-circle"></i>
                        Entrada de Stock
                    </a>
                    <a href="salida.php" class="btn btn-danger">
                        <i class="fas fa-minus-circle"></i>
                        Salida de Stock
                    </a>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<script>
function exportarMovimientos() {
    // Simular exportación (en un sistema real, esto generaría un archivo)
    alert('Funcionalidad de exportación - En desarrollo');
}
</script>

<?php require_once '../../includes/footer.php'; ?>