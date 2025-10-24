-- Database: fabricafideos
CREATE DATABASE IF NOT EXISTS fabricafideos;
USE fabricafideos;

-- Tabla de usuarios
CREATE TABLE usuarios (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    nombre_completo VARCHAR(100) NOT NULL,
    rol ENUM('admin', 'supervisor', 'operador') DEFAULT 'operador',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ultimo_login TIMESTAMP NULL
);

-- Tabla de categorías de productos
CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de proveedores
CREATE TABLE proveedores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(20) UNIQUE NOT NULL,
    nombre VARCHAR(200) NOT NULL,
    ruc VARCHAR(20),
    telefono VARCHAR(20),
    email VARCHAR(100),
    direccion TEXT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de materias primas
CREATE TABLE materias_primas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    categoria ENUM('harina', 'huevo', 'aditivo', 'empaque', 'otro') DEFAULT 'harina',
    unidad_medida VARCHAR(20) NOT NULL,
    stock_actual DECIMAL(12,3) DEFAULT 0,
    stock_minimo DECIMAL(12,3) DEFAULT 0,
    stock_maximo DECIMAL(12,3) DEFAULT 0,
    precio_promedio DECIMAL(12,2) DEFAULT 0,
    proveedor_id INT,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);

-- Tabla de productos terminados
CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    codigo VARCHAR(50) UNIQUE NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    categoria_id INT,
    tipo_fideo ENUM('Spaghetti', 'Macarron', 'Tallarin', 'Fusilli', 'Penne', 'Lasaña', 'Otro'),
    peso_paquete DECIMAL(8,3) NOT NULL,
    unidad_medida VARCHAR(20) DEFAULT 'gramos',
    unidades_por_caja INT DEFAULT 1,
    stock_actual INT DEFAULT 0,
    stock_minimo INT DEFAULT 0,
    stock_maximo INT DEFAULT 0,
    precio_costo DECIMAL(12,2) DEFAULT 0,
    precio_venta DECIMAL(12,2) DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

-- Tabla de tipos de movimiento
CREATE TABLE tipos_movimiento (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    tipo ENUM('entrada', 'salida') NOT NULL,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla de movimientos de inventario
CREATE TABLE movimientos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    tipo_movimiento_id INT NOT NULL,
    producto_id INT,
    materia_prima_id INT,
    cantidad DECIMAL(12,3) NOT NULL,
    precio_unitario DECIMAL(12,2) DEFAULT 0,
    total DECIMAL(12,2) DEFAULT 0,
    fecha_movimiento DATETIME NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT NOT NULL,
    motivo TEXT,
    referencia VARCHAR(100),
    observaciones TEXT,
    FOREIGN KEY (tipo_movimiento_id) REFERENCES tipos_movimiento(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (materia_prima_id) REFERENCES materias_primas(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Tabla de recetas
CREATE TABLE recetas (
    id INT PRIMARY KEY AUTO_INCREMENT,
    producto_id INT NOT NULL,
    materia_prima_id INT NOT NULL,
    cantidad DECIMAL(10,3) NOT NULL,
    unidad_medida VARCHAR(20) NOT NULL,
    costo_parcial DECIMAL(10,2) DEFAULT 0,
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (materia_prima_id) REFERENCES materias_primas(id)
);

-- Insertar datos iniciales
INSERT INTO usuarios (username, email, password_hash, nombre_completo, rol) VALUES
('admin', 'admin@fabricafideos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Administrador Principal', 'admin'),
('supervisor', 'supervisor@fabricafideos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Supervisor de Producción', 'supervisor'),
('operador', 'operador@fabricafideos.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Operador de Planta', 'operador');

INSERT INTO categorias (nombre, descripcion) VALUES
('Fideos Largos', 'Spaghetti, tallarines largos, fettuccine'),
('Fideos Cortos', 'Macarrones, fusilli, penne, farfalle'),
('Fideos Planos', 'Lasaña, canelones'),
('Fideos con Huevo', 'Productos premium con huevo'),
('Fideos Integrales', 'Productos con harina integral');

INSERT INTO tipos_movimiento (nombre, tipo, descripcion) VALUES
('Compra Materia Prima', 'entrada', 'Entrada por compra de materias primas'),
('Ajuste Inventario', 'entrada', 'Ajuste positivo de inventario'),
('Producción', 'entrada', 'Entrada de productos terminados'),
('Venta', 'salida', 'Salida por venta de productos'),
('Consumo Producción', 'salida', 'Salida para proceso de producción'),
('Merma', 'salida', 'Pérdida por merma o daño'),
('Ajuste Negativo', 'salida', 'Ajuste negativo de inventario');

INSERT INTO proveedores (codigo, nombre, ruc, telefono, email) VALUES
('PROV001', 'Molinos Modernos S.A.', '20100055551', '01-444-5555', 'ventas@molinosmodernos.com'),
('PROV002', 'Distribuidora de Huevos S.A.', '20100055552', '01-444-5556', 'pedidos@huevossa.com'),
('PROV003', 'Plásticos Industriales Ltda.', '20100055553', '01-444-5557', 'ventas@plasticos.com'),
('PROV004', 'Aditivos Alimenticios S.A.', '20100055554', '01-444-5558', 'info@aditivos.com');

-- Crear índices
CREATE INDEX idx_movimientos_fecha ON movimientos(fecha_movimiento);
CREATE INDEX idx_productos_codigo ON productos(codigo);
CREATE INDEX idx_materias_codigo ON materias_primas(codigo);