<?php
session_start();

// Ruta absoluta al directorio raíz
$root_dir = dirname(__DIR__);

// Incluir archivos de configuración
require_once $root_dir . '/config/database.php';
require_once $root_dir . '/includes/functions.php';

// Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    header("Location: ../login.php");
    exit();
}
?>