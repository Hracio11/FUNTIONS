# Restaurante Gourmet - Sistema de Menú Moderno

## 📋 Descripción

Aplicación web moderna y funcional para un restaurante que permite visualizar un menú dinámico con búsqueda, filtrado por categoría y ordenamiento de precios.

## 🚀 Características

### **Funcionalidades**
- ✅ Búsqueda de platos por nombre o descripción
- ✅ Filtrado por categoría de platos
- ✅ Ordenamiento de precios (ascendente/descendente)
- ✅ Visualización de detalles en modales
- ✅ Interfaz responsiva (mobile-friendly)
- ✅ Diseño moderno con animaciones
- ✅ Carga dinámica de datos desde base de datos

### **Diseño**
- 🎨 Interfaz moderna con Bootstrap 5
- 📱 Totalmente responsiva
- ✨ Animaciones suaves
- 🎯 Colores profesionales
- 📊 Tarjetas de platos con información clara

## 📁 Estructura del Proyecto

```
FUNTIONS/
├── index.php                  # Página principal
├── config/
│   └── db.php                # Configuración de base de datos
├── moduls/
│   └── functions.php         # Funciones PHP del sistema
├── assets/
│   ├── css/
│   │   └── styles.css        # Estilos personalizados
│   ├── js/
│   │   └── script.js         # JavaScript del cliente
│   └── img/                  # Imágenes de los platos
└── README.md                 # Este archivo
```

## 🛠️ Requisitos

- PHP 7.4+
- MySQL 5.7+
- XAMPP (o servidor compatible)
- Navegador moderno

## 📦 Instalación

### 1. Clonar/Descargar el proyecto

```bash
# Copiar a la carpeta htdocs de XAMPP
cp -r FUNTIONS C:\xampp\htdocs\
```

### 2. Crear la base de datos

```sql
CREATE DATABASE db_restaurant;

USE db_restaurant;

CREATE TABLE platos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT NOT NULL,
    precio DECIMAL(10, 2) NOT NULL,
    categoria VARCHAR(50) NOT NULL,
    imagen VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos de ejemplo
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) VALUES
('Ensalada César', 'Ensalada fresca con lechuga romana, crutones y aderezo César', 8.99, 'Ensaladas', 'ensalada.jpg'),
('Pizza Margarita', 'Pizza tradicional con tomate, mozzarella y albahaca', 12.99, 'Pizzas', 'pizza.jpg'),
('Filete de Salmón', 'Salmón a la parrilla con limón y hierbas aromáticas', 18.99, 'Pescados', 'salmon.jpg'),
('Pasta Alfredo', 'Pasta fresca con salsa de crema y queso parmesano', 11.99, 'Pastas', 'pasta.jpg');
```

### 3. Configurar conexión a BD

Editar `config/db.php` con tus credenciales:

```php
$servidor = "localhost";
$usuario = "root";
$password = "";
$baseDatos = "db_restaurant";
```

### 4. Agregar imágenes

- Colocar las imágenes de los platos en la carpeta `assets/img/`
- Los nombres deben coincidir con el campo `imagen` de la base de datos

## 🎯 Uso

1. Abre tu navegador y ve a `http://localhost/FUNTIONS`
2. Visualiza todos los platos disponibles
3. Usa los filtros para buscar:
   - **Búsqueda**: Por nombre o descripción
   - **Categoría**: Filtra por tipo de plato
   - **Precio**: Ordena de menor a mayor o viceversa
4. Haz clic en "Ver más" para ver detalles del plato

## 🔧 Funciones PHP

### `ObtenerPlato($conexion, $filtro = null)`
Obtiene lista de platos con filtros opcionales.

**Parámetros de filtro:**
- `busqueda`: Busca en nombre y descripción
- `categoria`: Filtra por categoría específica
- `orden`: Ordena por precio ('asc' o 'desc')

```php
$filtro = ['busqueda' => 'pizza', 'orden' => 'asc'];
$platos = ObtenerPlato($conexion, $filtro);
```

### `ObtenerCategorias($conexion)`
Devuelve un array con todas las categorías disponibles.

### `FormatearPrecio($precio)`
Formatea el precio a 2 decimales con separador de miles.

### `ObtenerPlatoPorId($conexion, $id)`
Obtiene un plato específico por su ID.

## 🎨 Personalización

### Colores
Editar variables en `assets/css/styles.css`:

```css
:root {
    --primary-color: #d32f2f;      /* Rojo */
    --secondary-color: #fbc02d;    /* Amarillo */
    --dark-color: #1a1a1a;
    --light-color: #f5f5f5;
}
```

### Fuentes
Modificar la familia de fuentes en `assets/css/styles.css`:

```css
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
```

## 📱 Responsividad

La aplicación se adapta a:
- 📱 Móviles (480px+)
- 📱 Tablets (768px+)
- 🖥️ Escritorio (1024px+)

## 🔒 Seguridad

- ✅ Validación de entrada con `htmlspecialchars()`
- ✅ Prevención de inyección SQL con `mysqli_real_escape_string()`
- ✅ Manejo seguro de sesiones

## 🐛 Troubleshooting

### Las imágenes no cargan
- Verificar que existan en `assets/img/`
- Confirmar que los nombres en BD coincidan

### Los filtros no funcionan
- Revisar que la BD tenga datos
- Verificar conexión en `config/db.php`

### Errores de conexión
- Asegurar que MySQL esté corriendo
- Verificar credenciales en `config/db.php`

## 📚 Librerías Utilizadas

- **Bootstrap 5.3.0**: Framework CSS
- **Font Awesome 6.4.0**: Iconos
- **mysqli**: Conexión a BD

## 📝 Notas

- Las imágenes deben tener extensión: .jpg, .png, .webp
- El precio debe ser decimal (ej: 12.99)
- Las categorías se generan automáticamente de la BD

## 👨‍💻 Autor

Sistema de Menú para Restaurante Gourmet - Enero 2024

## 📄 Licencia

Uso libre para proyectos personales y educativos.

---

**¿Preguntas o problemas?** Revisa la estructura de la BD y la configuración de conexión.
