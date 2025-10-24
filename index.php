<?php
session_start();
if (isset($_SESSION['usuario_id'])) {
    header("Location: modules/dashboard/index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fábrica de Fideos " EL PRINCIPE 👑 " - Sistema de Inventarios</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="logo">
                <i class="fas fa-pasta"></i>
                <span>Fábrica de Fideos " EL PRINCIPE  👑 "</span>
            </div>
            <nav class="main-nav">
                <a href="#inicio">Inicio</a>
                <a href="#nosotros">Nosotros</a>
                <a href="#productos">Productos</a>
                <a href="#contacto">Contacto</a>
                <a href="login.php" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i>
                    Acceder
                </a>
            </nav>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="inicio" class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Más de <span class="highlight">20 años</span> elaborando calidad</h1>
                <p class="hero-subtitle">Sistema de control de inventarios</p>
                
                <div class="features-grid">
                    <div class="feature">
                        <i class="fas fa-boxes"></i>
                        <h3>Control de Productos</h3>
                        <p>Administración completa de inventario de fideos terminados</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-seedling"></i>
                        <h3>Materias Primas</h3>
                        <p>Control de harinas, ingredientes y materiales</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-exchange-alt"></i>
                        <h3>Movimientos</h3>
                        <p>Registro de entradas y salidas del inventario</p>
                    </div>
                    <div class="feature">
                        <i class="fas fa-chart-bar"></i>
                        <h3>Reportes</h3>
                        <p>Estadísticas y análisis en tiempo real</p>
                    </div>
                </div>

                <div class="cta-buttons">
                    <a href="login.php" class="btn btn-primary btn-large">
                        <i class="fas fa-play-circle"></i>
                        Comenzar Ahora
                    </a>
                    <a href="#demo" class="btn btn-secondary btn-large">
                        <i class="fas fa-video"></i>
                        Ver Demo
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="nosotros" class="about">
        <div class="container">
            <h2>Nuestra Tradición</h2>
            <div class="about-content">
                <div class="about-text">
                    <p>Desde 1995, nos dedicamos a la elaboración artesanal de fideos de la más alta calidad, manteniendo las recetas tradicionales que nos han caracterizado por generaciones.</p>
                    
                    <div class="stats">
                        <div class="stat">
                            <span class="number">20+</span>
                            <span class="label">Años de Experiencia</span>
                        </div>
                        <div class="stat">
                            <span class="number">10+</span>
                            <span class="label">Tipos de Fideos</span>
                        </div>
                        <div class="stat">
                            <span class="number">Mil+</span>
                            <span class="label">Clientes Satisfechos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="productos" class="products">
        <div class="container">
            <h2>Nuestros Productos</h2>
            <div class="products-grid">
                <div class="product-card">
                    <div class="product-icon">
                        <i class="fas fa-pasta"></i>
                    </div>
                    <h3>Tallarín</h3>
                    <p>Fideos planos tradicionales</p>
                </div>
                <div class="product-card">
                    <div class="product-icon">
                        <i class="fas fa-pasta"></i>
                    </div>
                    <h3>Spaghetti</h3>
                    <p>Fideos largos y delgados</p>
                </div>
                <div class="product-card">
                    <div class="product-icon">
                        <i class="fas fa-pasta"></i>
                    </div>
                    <h3>Cabello de Ángel</h3>
                    <p>Fideos finos para sopas</p>
                </div>
                <div class="product-card">
                    <div class="product-icon">
                        <i class="fas fa-pasta"></i>
                    </div>
                    <h3>Corbata</h3>
                    <p>Fideos con forma de lazo o moño</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Demo Section -->
    <section id="demo" class="demo">
        <div class="container">
            <h2>Sistema de Control de Inventarios</h2>
            <div class="demo-content">
                <div class="demo-features">
                    <div class="demo-feature">
                        <i class="fas fa-shield-alt"></i>
                        <h4>Seguro</h4>
                        <p>Acceso controlado por usuarios</p>
                    </div>
                    <div class="demo-feature">
                        <i class="fas fa-bolt"></i>
                        <h4>Rápido</h4>
                        <p>Interfaz optimizada</p>
                    </div>
                    <div class="demo-feature">
                        <i class="fas fa-mobile-alt"></i>
                        <h4>Responsive</h4>
                        <p>Funciona en todos los dispositivos</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contacto" class="main-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Fideos " ELPRINCIPE 👑 "</h3>
                    <p>Elaborando calidad desde 1995</p>
                </div>
                <div class="footer-section">
                    <h3>Contacto</h3>
                    <p><i class="fas fa-map-marker-alt"></i> Av.23 de Marzo - El Alto</p>
                    <p><i class="fas fa-phone"></i> 76712258</p>
                    <p><i class="fas fa-envelope"></i> fideoselprincipe@gmail.com</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025</p>
            </div>
        </div>
    </footer>

    <script src="assets/js/script.js"></script>
</body>
</html>