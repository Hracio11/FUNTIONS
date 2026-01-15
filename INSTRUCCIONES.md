# 🍽️ INSTRUCCIONES DE INSTALACIÓN - RESTAURANTE GOURMET

## 📋 Requisitos Previos

✅ XAMPP instalado (Apache + MySQL + PHP)
✅ Navegador web moderno

---

## 🚀 PASOS DE INSTALACIÓN

### PASO 1: Importar la Base de Datos

1. **Abre phpMyAdmin**
   - Accede a: `http://localhost/phpmyadmin`
   - Usuario: `root`
   - Contraseña: (dejar en blanco)

2. **Crear/Importar base de datos**
   - Ve a la pestaña "SQL"
   - Abre el archivo: `database.sql` (que está en la carpeta del proyecto)
   - Copia todo el contenido y pégalo en phpMyAdmin
   - Haz clic en "Ejecutar"

   **O Alternativa:**
   - Abre PHP MyAdmin
   - Haz clic en "Nueva"
   - Nombre: `db_restaurant`
   - Haz clic en "Crear"
   - Luego importa el archivo `database.sql`

---

### PASO 2: Verificar Archivos del Proyecto

Tu carpeta debe verse así:

```
C:\xampp\htdocs\FUNTIONS\
├── index.php
├── config/
│   └── db.php
├── moduls/
│   └── functions.php
├── assets/
│   ├── css/
│   │   └── styles.css
│   ├── js/
│   │   └── script.js
│   └── img/          (carpeta para imágenes)
├── database.sql
├── README.md
└── INSTRUCCIONES.md  (este archivo)
```

---

### PASO 3: Configurar Conexión a Base de Datos

1. **Abre el archivo** `config/db.php`

2. **Verifica los datos:**
   ```php
   $servidor = "localhost";      // ✓ Correcto
   $usuario = "root";            // ✓ Correcto
   $password = "";               // ✓ Correcto (XAMPP usa vacío)
   $baseDatos = "db_restaurant"; // ✓ Correcto
   ```

3. **Guarda el archivo** (Ctrl+S)

---

### PASO 4: Agregar Imágenes (Opcional)

1. **Descarga o coloca imágenes en:**
   ```
   C:\xampp\htdocs\FUNTIONS\assets\img\
   ```

2. **Nombres sugeridos:**
   - ensalada-cesar.jpg
   - pizza-margarita.jpg
   - salmon.jpg
   - etc.

3. **Nota:** Sin imágenes, verá un rectángulo gris (es normal)

---

### PASO 5: Iniciar el Servidor

1. **Abre XAMPP Control Panel**
2. **Inicia:**
   - Apache (debe quedar en verde)
   - MySQL (debe quedar en verde)

---

### PASO 6: Acceder a la Aplicación

1. **Abre tu navegador**
2. **Escribe:** `http://localhost/FUNTIONS`
3. **¡Listo!** Deberías ver el menú del restaurante

---

## ✨ CARACTERÍSTICAS QUE VERÁS

✅ **Menú dinámico** - Todos los platos desde la BD
✅ **Búsqueda** - Busca platos por nombre
✅ **Filtros** - Por categoría y precio
✅ **Detalles** - Haz clic en "Ver más"
✅ **Responsivo** - Funciona en móvil y escritorio
✅ **Moderno** - Diseño atractivo con animaciones

---

## 🔧 SOLUCIÓN DE PROBLEMAS

### ❌ "Conexión fallida"
- Verifica que MySQL esté corriendo (XAMPP Panel)
- Verifica que los datos en `config/db.php` sean correctos
- Abre phpMyAdmin y confirma que `db_restaurant` existe

### ❌ "No se muestran los platos"
- Asegúrate de ejecutar el archivo `database.sql` en phpMyAdmin
- Verifica que la tabla `platos` tenga datos
- Abre phpMyAdmin → db_restaurant → platos → Ver datos

### ❌ "Las imágenes no se ven"
- Esto es **normal** si no has agregado imágenes
- Los datos y filtros funcionan igual
- Agrega imágenes en `assets/img/` cuando quieras

### ❌ "Errores en la página"
- Abre navegador → F12 → Consola
- Verifica que no haya errores de JavaScript
- Revisa el código del servidor en `index.php`

---

## 📝 AGREGAR PLATOS A LA BD

### Opción 1: phpMyAdmin (Recomendado)

1. Abre `http://localhost/phpmyadmin`
2. Ve a `db_restaurant` → `platos`
3. Haz clic en "Insertar"
4. Completa los campos:
   - **nombre:** Nombre del plato
   - **descripcion:** Descripción
   - **precio:** Ej: 12.99
   - **categoria:** Ej: Pizzas
   - **imagen:** Ej: pizza.jpg
5. Haz clic en "Ejecutar"

### Opción 2: SQL Direct

```sql
INSERT INTO platos (nombre, descripcion, precio, categoria, imagen) 
VALUES ('Mi Plato', 'Descripción aquí', 15.99, 'Mi Categoría', 'imagen.jpg');
```

---

## 🎨 PERSONALIZAR COLORES

1. **Abre:** `assets/css/styles.css`
2. **Busca las variables de color:**
   ```css
   --primary-color: #d32f2f;      /* Rojo principal */
   --secondary-color: #fbc02d;    /* Amarillo */
   ```
3. **Cambia los códigos HEX** por tus colores favoritos
4. **Guarda y recarga** la página

---

## 📱 DISPOSITIVOS SOPORTADOS

✅ Teléfonos (320px+)
✅ Tablets (768px+)
✅ Computadoras (1024px+)

---

## 🎯 SIGUIENTES PASOS

Una vez que funcione, puedes:

1. **Agregar carrito de compras**
2. **Sistema de pedidos**
3. **Panel de administración**
4. **Sistema de usuarios/login**
5. **Integración de pagos**

---

## 📞 CONTACTO Y SOPORTE

Si encuentras problemas:
1. Revisa que todos los archivos estén en su lugar
2. Verifica phpMyAdmin
3. Comprueba que Apache y MySQL estén activos
4. Lee los mensajes de error (F12)

---

## ✅ CHECKLIST FINAL

- [ ] XAMPP iniciado (Apache + MySQL en verde)
- [ ] Base de datos creada e importada
- [ ] Archivo `config/db.php` configurado
- [ ] Carpeta `assets/img/` existe
- [ ] Puedes acceder a `http://localhost/FUNTIONS`
- [ ] Ves al menos un plato en pantalla
- [ ] Los filtros funcionan

---

## 🎉 ¡LISTO!

¡Tu restaurante está en línea! 

Cualquier pregunta, revisa los comentarios en el código o la documentación en `README.md`

**Versión:** 1.0
**Última actualización:** 14 de Enero 2024
**Lenguaje:** PHP + HTML + CSS + JavaScript
