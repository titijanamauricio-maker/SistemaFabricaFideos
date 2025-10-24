<?php
require_once 'auth.php';
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo_pagina) ? $titulo_pagina . ' - ' : ''; ?>Fábrica de Fideos</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="logo">
                <i class="fas fa-pasta"></i>
                <span>Fábrica Fideos</span>
            </div>
        </div>
        
        <nav class="sidebar-nav">
            <a href="../../modules/dashboard/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
            
            <div class="nav-section">Productos</div>
            <a href="../../modules/productos/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'productos' ? 'active' : ''; ?>">
                <i class="fas fa-boxes"></i>
                <span>Productos Terminados</span>
            </a>
            
            <a href="../../modules/materias-primas/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'materias-primas' ? 'active' : ''; ?>">
                <i class="fas fa-seedling"></i>
                <span>Materias Primas</span>
            </a>
            
            <div class="nav-section">Movimientos</div>
            <a href="../../modules/movimientos/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'movimientos' ? 'active' : ''; ?>">
                <i class="fas fa-exchange-alt"></i>
                <span>Movimientos</span>
            </a>
            
            <a href="../../modules/proveedores/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'proveedores' ? 'active' : ''; ?>">
                <i class="fas fa-truck"></i>
                <span>Proveedores</span>
            </a>
            
            <?php if (es_admin()): ?>
            <div class="nav-section">Administración</div>
            <a href="../../modules/usuarios/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'usuarios' ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Usuarios</span>
            </a>
            <a href="../../modules/reportes/index.php" class="nav-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' && basename(dirname($_SERVER['PHP_SELF'])) == 'reportes' ? 'active' : ''; ?>">
                <i class="fas fa-chart-bar"></i>
                <span>Reportes</span>
            </a>
            <?php endif; ?>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="top-bar-left">
                <button class="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1><?php echo isset($titulo_pagina) ? $titulo_pagina : 'Dashboard'; ?></h1>
            </div>
            <div class="top-bar-right">
                <div class="user-menu">
                    <span class="user-name"><?php echo $_SESSION['usuario_nombre']; ?></span>
                    <div class="user-dropdown">
                        <a href="../../modules/auth/logout.php" class="dropdown-item">
                            <i class="fas fa-sign-out-alt"></i>
                            Cerrar Sesión
                        </a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <main class="content">
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <?php echo $_GET['success']; ?>
                </div>
            <?php endif; ?>
            
            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $_GET['error']; ?>
                </div>
            <?php endif; ?>