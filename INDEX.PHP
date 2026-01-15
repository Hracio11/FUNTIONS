<?php
require_once "config/db.php";
require_once "moduls/functions.php";

// Procesar filtros
$filtro = [];
if($_SERVER['REQUEST_METHOD'] === 'GET'){
    if(isset($_GET['busqueda'])){
        $filtro['busqueda'] = $_GET['busqueda'];
    }
    if(isset($_GET['categoria'])){
        $filtro['categoria'] = $_GET['categoria'];
    }
    if(isset($_GET['orden'])){
        $filtro['orden'] = $_GET['orden'];
    }
}

// Obtener datos
$listaPlatos = ObtenerPlato($conexion, $filtro);
$categorias = ObtenerCategorias($conexion);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restaurante - Menú Delicioso</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
    <!-- Navegación -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="index.php">
                <i class="fas fa-utensils"></i> Restaurante Gourmet
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#menu"><i class="fas fa-utensils"></i> Menú</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section bg-gradient text-white py-5">
        <div class="container text-center">
            <h1 class="display-4 fw-bold mb-3">¡Bienvenido a Nuestro Restaurante!</h1>
            <p class="lead mb-4">Disfruta de los mejores platos preparados con amor y los mejores ingredientes</p>
        </div>
    </section>

    <!-- Filtros -->
    <section class="filtros-section py-4 bg-light">
        <div class="container">
            <form method="GET" class="row g-3 align-items-end">
                <!-- Búsqueda -->
                <div class="col-md-5">
                    <label for="busqueda" class="form-label"><i class="fas fa-search"></i> Buscar plato</label>
                    <input type="text" class="form-control form-control-lg" id="busqueda" name="busqueda" 
                           placeholder="Ej: Ensalada, Pizza..." value="<?php echo isset($_GET['busqueda']) ? htmlspecialchars($_GET['busqueda']) : ''; ?>">
                </div>

                <!-- Categoría -->
                <div class="col-md-3">
                    <label for="categoria" class="form-label"><i class="fas fa-filter"></i> Categoría</label>
                    <select class="form-select form-select-lg" id="categoria" name="categoria">
                        <option value="">Todas las categorías</option>
                        <?php foreach($categorias as $cat): ?>
                            <option value="<?php echo htmlspecialchars($cat); ?>" 
                                <?php echo (isset($_GET['categoria']) && $_GET['categoria'] === $cat) ? 'selected' : ''; ?>>
                                <?php echo htmlspecialchars($cat); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Orden -->
                <div class="col-md-2">
                    <label for="orden" class="form-label"><i class="fas fa-sort"></i> Precio</label>
                    <select class="form-select form-select-lg" id="orden" name="orden">
                        <option value="">Sin ordenar</option>
                        <option value="asc" <?php echo (isset($_GET['orden']) && $_GET['orden'] === 'asc') ? 'selected' : ''; ?>>Menor a Mayor</option>
                        <option value="desc" <?php echo (isset($_GET['orden']) && $_GET['orden'] === 'desc') ? 'selected' : ''; ?>>Mayor a Menor</option>
                    </select>
                </div>

                <!-- Botón Buscar -->
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-lg w-100">
                        <i class="fas fa-search"></i> Buscar
                    </button>
                </div>

                <?php if(isset($_GET['busqueda']) || isset($_GET['categoria']) || isset($_GET['orden'])): ?>
                    <div class="col-12">
                        <a href="index.php" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Limpiar filtros
                        </a>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </section>

    <!-- Menú Principal -->
    <main class="menu-section py-5" id="menu">
        <div class="container">
            <h2 class="text-center mb-5 display-5 fw-bold">
                <i class="fas fa-leaf text-success"></i> Nuestro Menú
            </h2>

            <?php if(is_array($listaPlatos) && count($listaPlatos) > 0): ?>
                <div class="row g-4">
                    <?php foreach($listaPlatos as $plato): ?>
                        <div class="col-lg-4 col-md-6 col-sm-12">
                            <div class="card plato-card h-100 shadow-sm transition-all">
                                <div class="card-img-wrapper position-relative overflow-hidden">
                                    <img src="assets/img/<?php echo htmlspecialchars($plato['imagen']); ?>" 
                                         class="card-img-top plato-imagen" 
                                         alt="<?php echo htmlspecialchars($plato['nombre']); ?>">
                                    <span class="badge bg-danger position-absolute top-0 end-0 m-2">
                                        <?php echo htmlspecialchars($plato['categoria']); ?>
                                    </span>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold"><?php echo htmlspecialchars($plato['nombre']); ?></h5>
                                    <p class="card-text text-muted flex-grow-1">
                                        <?php echo htmlspecialchars(substr($plato['descripcion'], 0, 80)) . '...'; ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-3">
                                        <span class="h5 text-success fw-bold mb-0">
                                            $<?php echo FormatearPrecio($plato['precio']); ?>
                                        </span>
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#detalleModal<?php echo $plato['id']; ?>">
                                            <i class="fas fa-eye"></i> Ver más
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Detalle -->
                        <div class="modal fade" id="detalleModal<?php echo $plato['id']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <div class="modal-content">
                                    <div class="modal-header bg-primary text-white">
                                        <h5 class="modal-title"><?php echo htmlspecialchars($plato['nombre']); ?></h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <img src="assets/img/<?php echo htmlspecialchars($plato['imagen']); ?>" 
                                             class="img-fluid rounded mb-3" alt="<?php echo htmlspecialchars($plato['nombre']); ?>">
                                        <p class="lead"><?php echo htmlspecialchars($plato['descripcion']); ?></p>
                                        <div class="alert alert-info">
                                            <strong>Precio:</strong> $<?php echo FormatearPrecio($plato['precio']); ?>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                                        <button type="button" class="btn btn-success btn-lg">
                                            <i class="fas fa-cart-plus"></i> Agregar al carrito
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-warning text-center py-5" role="alert">
                    <h4><i class="fas fa-search"></i> No se encontraron platos</h4>
                    <p>Intenta con otros filtros de búsqueda</p>
                    <a href="index.php" class="btn btn-primary mt-3">Volver al menú completo</a>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5><i class="fas fa-utensils"></i> Restaurante Gourmet</h5>
                    <p class="text-muted">Los mejores sabores en un solo lugar</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Horario</h5>
                    <p class="text-muted">
                        Lunes - Viernes: 11:00 - 22:00<br>
                        Sábado - Domingo: 12:00 - 23:00
                    </p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5>Contacto</h5>
                    <p class="text-muted">
                        <i class="fas fa-phone"></i> +34 123 456 789<br>
                        <i class="fas fa-envelope"></i> info@restaurante.com
                    </p>
                </div>
            </div>
            <hr class="bg-secondary">
            <p class="text-center text-muted mb-0">&copy; 2024 Restaurante Gourmet. Todos los derechos reservados.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/script.js"></script>
</body>
</html>
