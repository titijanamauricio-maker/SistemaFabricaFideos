</div> <!-- Cierre del contenedor principal -->
    
    <footer class="main-footer">
        <div class="footer-content">
            <div class="footer-left">
                <p>&copy; <?php echo date('Y'); ?> Sistema de Inventario - Fábrica de Fideos</p>
            </div>
            <div class="footer-right">
                <p>Versión 1.0 | Desarrollado por Tu Empresa</p>
            </div>
        </div>
    </footer>

    <!-- Scripts JavaScript -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Función para mostrar alertas con SweetAlert2
        function mostrarAlerta(tipo, titulo, mensaje) {
            Swal.fire({
                icon: tipo,
                title: titulo,
                text: mensaje,
                confirmButtonColor: '#3085d6'
            });
        }

        // Función para confirmar eliminación
        function confirmarEliminacion(url, mensaje = '¿Estás seguro de eliminar este registro?') {
            Swal.fire({
                title: '¿Estás seguro?',
                text: mensaje,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = url;
                }
            });
        }

        // Auto-cerrar mensajes de alerta después de 5 segundos
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);

        // Toggle del sidebar en móviles
        document.addEventListener('DOMContentLoaded', function() {
            const toggleBtn = document.querySelector('.sidebar-toggle');
            const sidebar = document.querySelector('.sidebar');
            
            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function() {
                    sidebar.classList.toggle('active');
                });
            }
        });
    </script>

    <?php
    // Mostrar alertas de sesión si existen
    if (isset($_SESSION['success'])) {
        echo "<script>mostrarAlerta('success', 'Éxito', '" . addslashes($_SESSION['success']) . "');</script>";
        unset($_SESSION['success']);
    }
    
    if (isset($_SESSION['error'])) {
        echo "<script>mostrarAlerta('error', 'Error', '" . addslashes($_SESSION['error']) . "');</script>";
        unset($_SESSION['error']);
    }
    
    if (isset($_SESSION['warning'])) {
        echo "<script>mostrarAlerta('warning', 'Advertencia', '" . addslashes($_SESSION['warning']) . "');</script>";
        unset($_SESSION['warning']);
    }
    
    if (isset($_SESSION['info'])) {
        echo "<script>mostrarAlerta('info', 'Información', '" . addslashes($_SESSION['info']) . "');</script>";
        unset($_SESSION['info']);
    }
    ?>
</body>
</html>