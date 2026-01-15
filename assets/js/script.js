// =============================
// FUNCIONES JAVASCRIPT
// =============================

document.addEventListener('DOMContentLoaded', function() {
    // Animación de scroll suave para enlaces
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            
            if (href !== '#' && document.querySelector(href)) {
                e.preventDefault();
                const target = document.querySelector(href);
                const offsetTop = target.offsetTop - 80;
                
                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
});

// Validación de formularios
const formularioBusqueda = document.querySelector('form');
if (formularioBusqueda) {
    formularioBusqueda.addEventListener('submit', function(e) {
        // Puedes agregar validaciones aquí si lo necesitas
        const busqueda = document.getElementById('busqueda').value.trim();
        const categoria = document.getElementById('categoria').value;
        const orden = document.getElementById('orden').value;
        
        if (!busqueda && !categoria && !orden) {
            // Permite enviar sin filtros
            console.log('Búsqueda sin criterios específicos');
        }
    });
}

// Agregar efecto al cargar imágenes
const images = document.querySelectorAll('.plato-imagen');
images.forEach(img => {
    img.addEventListener('load', function() {
        this.style.animation = 'fadeIn 0.5s ease-in';
    });
    
    img.addEventListener('error', function() {
        this.style.backgroundColor = '#f0f0f0';
        this.alt = 'Imagen no disponible';
    });
});

// Feedback visual para botones de carrito
const botonesCarrito = document.querySelectorAll('.btn-success');
botonesCarrito.forEach(boton => {
    boton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Crear efecto de confirmación
        const texto = this.innerHTML;
        this.innerHTML = '<i class="fas fa-check"></i> ¡Agregado!';
        this.disabled = true;
        this.style.backgroundColor = '#4caf50';
        
        setTimeout(() => {
            this.innerHTML = texto;
            this.disabled = false;
            this.style.backgroundColor = '';
        }, 2000);
    });
});

// Función para animar números (si aplica)
function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        element.textContent = Math.floor(progress * (end - start) + start);
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// Función para copiar al portapapeles (para futuro carrito)
function copiarAlPortapapeles(texto) {
    navigator.clipboard.writeText(texto).then(() => {
        alert('Copiado al portapapeles');
    }).catch(() => {
        alert('Error al copiar');
    });
}

// Efecto de enfoque en inputs
const inputs = document.querySelectorAll('input, select, textarea');
inputs.forEach(input => {
    input.addEventListener('focus', function() {
        this.style.boxShadow = '0 0 0 3px rgba(211, 47, 47, 0.1)';
    });
    
    input.addEventListener('blur', function() {
        this.style.boxShadow = 'none';
    });
});

// Log para verificar que el script está cargado
console.log('✓ Scripts de Restaurante cargados correctamente');
