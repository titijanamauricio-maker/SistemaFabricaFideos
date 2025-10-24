<?php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    // Verificar si el proveedor tiene materias primas asociadas
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM materias_primas WHERE proveedor_id = ? AND activo = TRUE");
    $stmt->execute([$id]);
    $materias_asociadas = $stmt->fetchColumn();
    
    if ($materias_asociadas > 0) {
        header("Location: index.php?error=No se puede eliminar el proveedor porque tiene materias primas asociadas");
        exit();
    }
    
    // Soft delete - marcar como inactivo
    $stmt = $pdo->prepare("UPDATE proveedores SET activo = FALSE WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php?success=Proveedor eliminado correctamente");
    exit();
} catch (PDOException $e) {
    header("Location: index.php?error=Error al eliminar proveedor");
    exit();
}
?>