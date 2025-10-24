<?php
function limpiar_datos($data) {
    if (!isset($data)) return '';
    return trim(htmlspecialchars(stripslashes($data)));
}

function requiere_autenticacion() {
    if (!isset($_SESSION['usuario_id'])) {
        header("Location: ../../login.php");
        exit();
    }
}

function es_admin() {
    return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
}

function obtener_nombre_usuario($pdo, $usuario_id) {
    try {
        $stmt = $pdo->prepare("SELECT nombre FROM usuarios WHERE id = ?");
        $stmt->execute([$usuario_id]);
        $usuario = $stmt->fetch();
        return $usuario ? $usuario['nombre'] : 'Usuario Desconocido';
    } catch (PDOException $e) {
        return 'Usuario Desconocido';
    }
}

function registrar_movimiento($pdo, $tipo, $producto_id, $materia_prima_id, $cantidad, $motivo) {
    try {
        $stmt = $pdo->prepare("INSERT INTO movimientos (tipo, producto_id, materia_prima_id, cantidad, motivo, usuario_id) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$tipo, $producto_id, $materia_prima_id, $cantidad, $motivo, $_SESSION['usuario_id']]);
        return true;
    } catch (PDOException $e) {
        error_log("Error registrando movimiento: " . $e->getMessage());
        return false;
    }
}

function obtener_producto($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM productos WHERE id = ? AND activo = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function obtener_materia_prima($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT mp.*, p.nombre as proveedor_nombre 
                              FROM materias_primas mp 
                              LEFT JOIN proveedores p ON mp.proveedor_id = p.id 
                              WHERE mp.id = ? AND mp.activo = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function obtener_proveedor($pdo, $id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM proveedores WHERE id = ? AND activo = TRUE");
        $stmt->execute([$id]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        return null;
    }
}

function formato_fecha($fecha) {
    return date('d/m/Y H:i', strtotime($fecha));
}

function formato_moneda($monto) {
    return '$ ' . number_format($monto, 2);
}
?>