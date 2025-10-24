<?php
require_once '../../includes/auth.php';

// Solo administradores pueden acceder
if (!es_admin()) {
    header("Location: ../dashboard/index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = $_GET['id'];

// No permitir eliminarse a sí mismo
if ($id == $_SESSION['usuario_id']) {
    header("Location: index.php?error=No puede eliminar su propio usuario");
    exit();
}

try {
    // Soft delete - marcar como inactivo
    $stmt = $pdo->prepare("UPDATE usuarios SET activo = FALSE WHERE id = ?");
    $stmt->execute([$id]);
    
    header("Location: index.php?success=Usuario eliminado correctamente");
    exit();
} catch (PDOException $e) {
    header("Location: index.php?error=Error al eliminar usuario");
    exit();
}
?>