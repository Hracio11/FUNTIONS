-- ============================================
-- BASE DE DATOS RESTAURANTE
-- ============================================

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS db_restaurant;
USE db_restaurant;

-- ============================================
-- TABLA DE PLATOS
-- ============================================
CREATE TABLE platos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    activo BOOLEAN DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- DATOS DE EJEMPLO
-- ============================================

-- Ensaladas
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Ensalada César', 'Lechuga romana fresca, crutones caseros, queso parmesano y aderezo César clásico', 8.99, 'Ensaladas', 'ensalada-cesar.jpg'),
('Ensalada Griega', 'Tomate, pepino, cebolla roja, olivas negras, queso feta y vinagreta casera', 9.99, 'Ensaladas', 'ensalada-griega.jpg'),
('Ensalada de Remolacha', 'Remolacha, queso de cabra, nueces y vinagreta de miel', 10.99, 'Ensaladas', 'ensalada-remolacha.jpg');

-- Pizzas
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Pizza Margarita', 'Salsa de tomate, mozzarella fresca, tomate y albahaca', 12.99, 'Pizzas', 'pizza-margarita.jpg'),
('Pizza Pepperoni', 'Base de pizza con pepperoni crujiente y mozzarella derretida', 14.99, 'Pizzas', 'pizza-pepperoni.jpg'),
('Pizza Cuatro Quesos', 'Mezcla de quesos: mozzarella, gorgonzola, queso de cabra y parmesano', 15.99, 'Pizzas', 'pizza-cuatro-quesos.jpg');

-- Pastas
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Pasta Alfredo', 'Fettuccine con salsa de crema, mantequilla y queso parmesano', 11.99, 'Pastas', 'pasta-alfredo.jpg'),
('Spaghetti a la Boloñesa', 'Espaguetis con salsa de carne molida, tomate y especias', 12.99, 'Pastas', 'pasta-bolonesa.jpg'),
('Ravioles de Ricotta', 'Ravioles rellenos de ricotta y espinaca con salsa de tomate', 13.99, 'Pastas', 'ravioles.jpg');

-- Pescados
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Filete de Salmón', 'Salmón a la parrilla con limón, ajo y hierbas aromáticas', 18.99, 'Pescados', 'salmon.jpg'),
('Trucha a la Mantequilla Negra', 'Trucha fresca con salsa de mantequilla negra y alcaparras', 17.99, 'Pescados', 'trucha.jpg'),
('Dorado a la Sal', 'Dorado entero horneado en costra de sal con limón', 19.99, 'Pescados', 'dorado.jpg');

-- Carnes
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Carne a la Parrilla', 'Filete de res premium a la parrilla con papas y vegetales', 22.99, 'Carnes', 'carne-parrilla.jpg'),
('Costillas BBQ', 'Costillas tiernas con salsa BBQ casera y acompañamientos', 20.99, 'Carnes', 'costillas-bbq.jpg'),
('Pechuga de Pollo Rellena', 'Pechuga de pollo rellena de jamón y queso con salsa de champiñones', 15.99, 'Carnes', 'pollo-relleno.jpg');

-- Postres
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Tiramisú Clásico', 'Postre italiano con capas de bizcochos, crema de mascarpone y cacao', 7.99, 'Postres', 'tiramisu.jpg'),
('Chocolate Derretido', 'Mousse de chocolate belga con helado de vainilla', 8.99, 'Postres', 'chocolate-derretido.jpg'),
('Fresas con Crema', 'Fresas frescas con crema batida y salsa de frutos rojos', 6.99, 'Postres', 'fresas-crema.jpg');

-- Bebidas
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Vino Tinto Reserva', 'Vino tinto seleccionado de la bodega local', 12.99, 'Bebidas', 'vino-tinto.jpg'),
('Cerveza Artesanal', 'Cerveza rubia elaborada artesanalmente', 5.99, 'Bebidas', 'cerveza.jpg'),
('Agua Mineral con Limón', 'Agua mineral fría con limón fresco', 2.99, 'Bebidas', 'agua-limon.jpg');

-- ============================================
-- ÍNDICES PARA OPTIMIZACIÓN
-- ============================================
ALTER TABLE platos ADD INDEX idx_categoria (categoria);
ALTER TABLE platos ADD INDEX idx_nombre (nombre);

-- ============================================
-- VERIFICAR DATOS INSERIDOS
-- ============================================
SELECT * FROM platos;
SELECT DISTINCT categoria FROM platos ORDER BY categoria;
