<?php
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

try {
    // Soft delete - marcar como inactivo
    $stmt = $pdo->prepare("UPDATE productos SET activo = FALSE WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php?success=Producto eliminado correctamente");
    exit();
} catch (PDOException $e) {
    header("Location: index.php?error=Error al eliminar producto");
    exit();
}
?>