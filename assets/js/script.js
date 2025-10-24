// Funciones globales del sistema
document.addEventListener('DOMContentLoaded', function() {
    initializeSystem();
});

function initializeSystem() {
    // Inicializar tooltips
    initializeTooltips();
    
    // Inicializar búsquedas en tiempo real
    initializeSearch();
    
    // Inicializar sidebar toggle para móviles
    initializeSidebar();
    
    // Inicializar validaciones de formularios
    initializeFormValidations();
}

function initializeTooltips() {
    // Tooltips simples para elementos con title
    const elementsWithTitle = document.querySelectorAll('[title]');
    elementsWithTitle.forEach(element => {
        element.addEventListener('mouseenter', showTooltip);
        element.addEventListener('mouseleave', hideTooltip);
    });
}

function showTooltip(e) {
    const tooltip = document.createElement('div');
    tooltip.className = 'tooltip';
    tooltip.textContent = this.getAttribute('title');
    document.body.appendChild(tooltip);
    
    const rect = this.getBoundingClientRect();
    tooltip.style.left = rect.left + 'px';
    tooltip.style.top = (rect.top - tooltip.offsetHeight - 5) + 'px';
    
    this._tooltip = tooltip;
}

function hideTooltip() {
    if (this._tooltip) {
        this._tooltip.remove();
        this._tooltip = null;
    }
}

function initializeSearch() {
    // La búsqueda en tiempo real ya está implementada en cada página
    // Esta función es para inicializaciones adicionales si son necesarias
}

function initializeSidebar() {
    const sidebarToggle = document.querySelector('.sidebar-toggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
        });
    }
}

function initializeFormValidations() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });
    });
}

function validateForm(form) {
    let isValid = true;
    const requiredFields = form.querySelectorAll('[required]');
    
    requiredFields.forEach(field => {
        if (!field.value.trim()) {
            markFieldAsInvalid(field, 'Este campo es obligatorio');
            isValid = false;
        } else {
            markFieldAsValid(field);
        }
    });
    
    // Validación de email
    const emailFields = form.querySelectorAll('input[type="email"]');
    emailFields.forEach(field => {
        if (field.value && !isValidEmail(field.value)) {
            markFieldAsInvalid(field, 'Ingrese un email válido');
            isValid = false;
        }
    });
    
    // Validación de contraseñas coincidentes
    const passwordFields = form.querySelectorAll('input[type="password"]');
    if (passwordFields.length >= 2) {
        const password = passwordFields[0].value;
        const confirmPassword = passwordFields[1].value;
        
        if (password !== confirmPassword) {
            markFieldAsInvalid(passwordFields[1], 'Las contraseñas no coinciden');
            isValid = false;
        }
    }
    
    return isValid;
}

function markFieldAsInvalid(field, message) {
    field.style.borderColor = '#e74c3c';
    
    // Remover mensaje anterior si existe
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
    
    // Agregar nuevo mensaje de error
    const errorElement = document.createElement('div');
    errorElement.className = 'field-error';
    errorElement.style.color = '#e74c3c';
    errorElement.style.fontSize = '0.8rem';
    errorElement.style.marginTop = '0.25rem';
    errorElement.textContent = message;
    
    field.parentNode.appendChild(errorElement);
}

function markFieldAsValid(field) {
    field.style.borderColor = '#27ae60';
    
    // Remover mensaje de error si existe
    const existingError = field.parentNode.querySelector('.field-error');
    if (existingError) {
        existingError.remove();
    }
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Funciones para el dashboard
function updateDashboardStats() {
    // Esta función podría actualizar estadísticas en tiempo real
    // mediante AJAX en una implementación más avanzada
    console.log('Actualizando estadísticas del dashboard...');
}

// Funciones para manejo de inventario
function calculateStockValue(stock, price) {
    return stock * price;
}

function checkLowStock(stock, minStock) {
    return stock <= minStock;
}

// Funciones de utilidad
function formatCurrency(amount) {
    return new Intl.NumberFormat('es-PE', {
        style: 'currency',
        currency: 'PEN'
    }).format(amount);
}

function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: '2-digit', 
        day: '2-digit',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('es-PE', options);
}

// Funciones para exportación de datos
function exportToCSV(data, filename) {
    const csvContent = convertToCSV(data);
    downloadFile(csvContent, filename, 'text/csv');
}

function exportToPDF(data, filename) {
    // En una implementación real, esto usaría una librería como jsPDF
    console.log('Exportando a PDF:', data);
    alert('Funcionalidad de exportación PDF en desarrollo');
}

function convertToCSV(data) {
    if (!data || data.length === 0) return '';
    
    const headers = Object.keys(data[0]);
    const csvRows = [];
    
    // Headers
    csvRows.push(headers.join(','));
    
    // Rows
    data.forEach(row => {
        const values = headers.map(header => {
            const value = row[header];
            return `"${value}"`;
        });
        csvRows.push(values.join(','));
    });
    
    return csvRows.join('\n');
}

function downloadFile(content, filename, contentType) {
    const blob = new Blob([content], { type: contentType });
    const url = URL.createObjectURL(blob);
    const link = document.createElement('a');
    
    link.href = url;
    link.download = filename;
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

// Funciones para gráficos (placeholder para implementación futura)
function initializeCharts() {
    // Esta función inicializaría gráficos usando Chart.js u otra librería
    console.log('Inicializando gráficos...');
}

// Manejo de notificaciones
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    
    // Estilos básicos para la notificación
    notification.style.position = 'fixed';
    notification.style.top = '20px';
    notification.style.right = '20px';
    notification.style.padding = '1rem';
    notification.style.borderRadius = '5px';
    notification.style.color = 'white';
    notification.style.zIndex = '10000';
    notification.style.boxShadow = '0 5px 15px rgba(0,0,0,0.2)';
    
    switch (type) {
        case 'success':
            notification.style.background = '#27ae60';
            break;
        case 'error':
            notification.style.background = '#e74c3c';
            break;
        case 'warning':
            notification.style.background = '#f39c12';
            break;
        default:
            notification.style.background = '#3498db';
    }
    
    document.body.appendChild(notification);
    
    // Auto-remover después de 5 segundos
    setTimeout(() => {
        notification.remove();
    }, 5000);
}

// Funciones para el sistema de inventario
class InventoryManager {
    static async checkProductAvailability(productId, quantity) {
        // Simular verificación de stock
        return new Promise((resolve) => {
            setTimeout(() => {
                // En una implementación real, esto haría una consulta a la base de datos
                const available = Math.random() > 0.1; // 90% de disponibilidad
                resolve(available);
            }, 500);
        });
    }
    
    static async getLowStockItems() {
        // Simular obtención de items con stock bajo
        return new Promise((resolve) => {
            setTimeout(() => {
                resolve([
                    { id: 1, name: 'Harina de Trigo', stock: 5, minStock: 10 },
                    { id: 2, name: 'Huevos', stock: 20, minStock: 30 }
                ]);
            }, 1000);
        });
    }
}

// Event listeners globales
document.addEventListener('keydown', function(e) {
    // Atajos de teclado
    if (e.ctrlKey || e.metaKey) {
        switch (e.key) {
            case 'k':
                e.preventDefault();
                focusSearch();
                break;
            case 'n':
                e.preventDefault();
                createNewItem();
                break;
        }
    }
});

function focusSearch() {
    const searchInput = document.querySelector('.search-box input');
    if (searchInput) {
        searchInput.focus();
    }
}

function createNewItem() {
    // Esta función detectaría en qué página está el usuario
    // y redirigiría a la página de creación correspondiente
    const currentPath = window.location.pathname;
    
    if (currentPath.includes('productos')) {
        window.location.href = 'crear.php';
    } else if (currentPath.includes('materias-primas')) {
        window.location.href = 'crear.php';
    } else if (currentPath.includes('proveedores')) {
        window.location.href = 'crear.php';
    } else if (currentPath.includes('usuarios')) {
        window.location.href = 'crear.php';
    }
}

// Funciones para animaciones
function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        const value = Math.floor(progress * (end - start) + start);
        element.textContent = value;
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Inicializar animaciones cuando sean necesarias
function initializeAnimations() {
    const animatedElements = document.querySelectorAll('[data-animate]');
    
    animatedElements.forEach(element => {
        const animationType = element.getAttribute('data-animate');
        
        switch (animationType) {
            case 'counter':
                const target = parseInt(element.getAttribute('data-target'));
                if (!isNaN(target)) {
                    animateValue(element, 0, target, 2000);
                }
                break;
        }
    });
}

// Exportar funciones globales para uso en otros scripts
window.InventorySystem = {
    showNotification,
    formatCurrency,
    formatDate,
    exportToCSV,
    exportToPDF,
    InventoryManager
};