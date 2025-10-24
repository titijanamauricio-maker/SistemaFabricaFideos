<?php
// Configuración de la base de datos
$host = 'localhost';
$dbname = 'fabrica_fideos';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Si la base de datos no existe, intentar crearla
    try {
        $pdo = new PDO("mysql:host=$host;charset=utf8", $username, $password);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS $dbname");
        $pdo->exec("USE $dbname");
    } catch (PDOException $e2) {
        die("Error de conexión: " . $e2->getMessage());
    }
}

// Crear tablas si no existen
$sql_usuarios = "CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'usuario') DEFAULT 'usuario',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_proveedores = "CREATE TABLE IF NOT EXISTS proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_materias_primas = "CREATE TABLE IF NOT EXISTS materias_primas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    unidad_medida VARCHAR(20) NOT NULL,
    stock DECIMAL(10,2) DEFAULT 0,
    stock_minimo DECIMAL(10,2) DEFAULT 10,
    precio DECIMAL(10,2) NOT NULL,
    proveedor_id INT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
)";

$sql_productos = "CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    stock INT DEFAULT 0,
    stock_minimo INT DEFAULT 10,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

$sql_movimientos = "CREATE TABLE IF NOT EXISTS movimientos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo ENUM('entrada', 'salida') NOT NULL,
    producto_id INT NULL,
    materia_prima_id INT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    motivo VARCHAR(200) NOT NULL,
    usuario_id INT NOT NULL,
    fecha_movimiento TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (materia_prima_id) REFERENCES materias_primas(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
)";

try {
    $pdo->exec($sql_usuarios);
    $pdo->exec($sql_proveedores);
    $pdo->exec($sql_materias_primas);
    $pdo->exec($sql_productos);
    $pdo->exec($sql_movimientos);
    
    // Crear usuario admin por defecto si no existe
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM usuarios WHERE rol = 'admin'");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO usuarios (nombre, usuario, email, password, rol) VALUES (?, ?, ?, ?, ?)")
            ->execute(['Administrador', 'admin', 'admin@fabrica.com', $password_hash, 'admin']);
    }
    
    // Insertar datos de ejemplo
    $stmt = $pdo->query("SELECT COUNT(*) FROM productos");
    if ($stmt->fetchColumn() == 0) {
        $productos_ejemplo = [
            ['FIDE-001', 'Tallarín Tradicional', 'Fideos tallarín de corte tradicional', 2.50, 100, 20],
            ['FIDE-002', 'Spaghetti No. 5', 'Spaghetti delgado tradicional', 2.30, 80, 15],
            ['FIDE-003', 'Cabello de Ángel', 'Fideos finos para sopa', 3.00, 50, 10],
            ['FIDE-004', 'Fideos Integrales', 'Fideos de harina integral', 3.50, 60, 12]
        ];
        
        foreach ($productos_ejemplo as $producto) {
            $pdo->prepare("INSERT INTO productos (codigo, nombre, descripcion, precio, stock, stock_minimo) VALUES (?, ?, ?, ?, ?, ?)")
                ->execute($producto);
        }
    }
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM proveedores");
    if ($stmt->fetchColumn() == 0) {
        $proveedores_ejemplo = [
            ['Molinos Nacionales', 'Juan Pérez', '987654321', 'ventas@molinos.com', 'Av. Industrial 123'],
            ['Harinas del Norte', 'María García', '987654322', 'contacto@harinasnorte.com', 'Calle Comercio 456']
        ];
        
        foreach ($proveedores_ejemplo as $proveedor) {
            $pdo->prepare("INSERT INTO proveedores (nombre, contacto, telefono, email, direccion) VALUES (?, ?, ?, ?, ?)")
                ->execute($proveedor);
        }
    }
    
    $stmt = $pdo->query("SELECT COUNT(*) FROM materias_primas");
    if ($stmt->fetchColumn() == 0) {
        $materias_ejemplo = [
            ['MP-001', 'Harina de Trigo 000', 'Harina de trigo para fideos', 'kg', 500.00, 50.00, 1.20, 1],
            ['MP-002', 'Huevos Tipo A', 'Huevos frescos para pasta', 'unidad', 200.00, 30.00, 0.25, 1],
            ['MP-003', 'Sal Refinada', 'Sal para elaboración', 'kg', 100.00, 10.00, 0.80, 2]
        ];
        
        foreach ($materias_ejemplo as $materia) {
            $pdo->prepare("INSERT INTO materias_primas (codigo, nombre, descripcion, unidad_medida, stock, stock_minimo, precio, proveedor_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)")
                ->execute($materia);
        }
    }
    
} catch (PDOException $e) {
    error_log("Error en base de datos: " . $e->getMessage());
}
?>