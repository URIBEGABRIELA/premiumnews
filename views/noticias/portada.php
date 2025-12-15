<?php
/**
 * Vista: Portada de noticias
 * Muestra todas las noticias publicadas con filtros por categoría
 */

// Verificar que las variables existan
$noticias = $noticias ?? [];
$categorias = $categorias ?? [];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PremiumNews - Noticias de actualidad</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --premium-color: #f39c12;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
        }

        /* Header */
        .main-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .main-header h1 {
            font-weight: 700;
            margin: 0;
            font-size: 2rem;
        }

        .main-header .tagline {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-top: 5px;
        }

        /* Navbar */
        .navbar-custom {
            background-color: white;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
        }

        .navbar-custom .nav-link {
            color: var(--primary-color);
            font-weight: 500;
            padding: 10px 15px;
            transition: all 0.3s;
        }

        .navbar-custom .nav-link:hover {
            color: var(--secondary-color);
        }

        /* Categorías */
        .categories-bar {
            background: white;
            padding: 15px 0;
            margin-bottom: 30px;
            border-bottom: 1px solid #e0e0e0;
        }

        .category-btn {
            display: inline-block;
            padding: 8px 20px;
            margin: 5px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 25px;
            text-decoration: none;
            color: var(--primary-color);
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .category-btn:hover,
        .category-btn.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }

        /* Cards de noticias */
        .news-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .news-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .news-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .news-card-body {
            padding: 20px;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .news-category {
            display: inline-block;
            background: var(--secondary-color);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 10px;
        }

        .news-premium-badge {
            display: inline-block;
            background: var(--premium-color);
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
            margin-left: 5px;
        }

        .news-title {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 10px 0;
            line-height: 1.4;
        }

        .news-bajada {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 15px;
            line-height: 1.5;
            flex-grow: 1;
        }

        .news-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 0.85rem;
            color: #999;
            padding-top: 15px;
            border-top: 1px solid #f0f0f0;
        }

        .btn-read-more {
            background: var(--primary-color);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-block;
        }

        .btn-read-more:hover {
            background: var(--secondary-color);
            color: white;
        }

        /* Featured article */
        .featured-article {
            position: relative;
            height: 400px;
            border-radius: 10px;
            overflow: hidden;
            margin-bottom: 40px;
        }

        .featured-article img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .featured-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(to top, rgba(0,0,0,0.8), transparent);
            padding: 40px 30px;
            color: white;
        }

        .featured-overlay h2 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }

        /* Footer */
        .main-footer {
            background: var(--primary-color);
            color: white;
            padding: 40px 0 20px;
            margin-top: 60px;
        }

        .main-footer a {
            color: white;
            text-decoration: none;
        }

        .main-footer a:hover {
            color: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .news-card img {
                height: 150px;
            }

            .featured-article {
                height: 300px;
            }

            .featured-overlay h2 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <header class="main-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h1><i class="fas fa-newspaper"></i> PremiumNews</h1>
                    <p class="tagline">Noticias verificadas y análisis de calidad</p>
                </div>
                <div class="col-md-6 text-end">
                    <?php if (isset($_SESSION['usuario_id'])): ?>
                        <span class="me-3">Hola, <strong><?php echo htmlspecialchars($_SESSION['nombre']); ?></strong></span>
                        <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=logout" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Cerrar sesión
                        </a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=login" class="btn btn-outline-light btn-sm me-2">
                            <i class="fas fa-sign-in-alt"></i> Ingresar
                        </a>
                        <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=register" class="btn btn-light btn-sm">
                            <i class="fas fa-user-plus"></i> Registrarse
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container">
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarMain">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?php echo BASE_URL; ?>/index.php">
                            <i class="fas fa-home"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes">
                            <i class="fas fa-star"></i> Suscripción
                        </a>
                    </li>
                    <?php if (isset($_SESSION['rol']) && ($_SESSION['rol'] === 'admin' || $_SESSION['rol'] === 'redactor')): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=dashboard">
                                <i class="fas fa-tachometer-alt"></i> Panel Admin
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
                <form class="d-flex" action="<?php echo BASE_URL; ?>/index.php" method="GET">
                    <input type="hidden" name="controlador" value="news">
                    <input type="hidden" name="accion" value="buscar">
                    <input class="form-control me-2" type="search" name="q" placeholder="Buscar noticias..." required>
                    <button class="btn btn-outline-primary" type="submit">
                        <i class="fas fa-search"></i>
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Categorías -->
    <div class="categories-bar">
        <div class="container text-center">
            <a href="<?php echo BASE_URL; ?>/index.php" class="category-btn active">
                <i class="fas fa-th"></i> Todas
            </a>
            <?php foreach ($categorias as $cat): ?>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=news&accion=categoria&id=<?php echo $cat['id']; ?>" 
                   class="category-btn">
                    <i class="<?php echo htmlspecialchars($cat['icono']); ?>"></i>
                    <?php echo htmlspecialchars($cat['nombre']); ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- Contenido principal -->
    <main class="container mb-5">
        
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show" role="alert">
                <?php 
                echo htmlspecialchars($_SESSION['mensaje']); 
                unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Artículo destacado -->
        <?php if (!empty($noticias)): 
            $destacada = $noticias[0]; ?>
            <div class="featured-article">
                <img src="<?php echo htmlspecialchars($destacada['imagen_principal'] ?? BASE_URL . '/assets/images/default-news.jpg'); ?>" 
                     alt="<?php echo htmlspecialchars($destacada['titulo']); ?>">
                <div class="featured-overlay">
                    <span class="news-category">DESTACADA</span>
                    <?php if ($destacada['tipo'] === 'premium'): ?>
                        <span class="news-premium-badge"><i class="fas fa-crown"></i> PREMIUM</span>
                    <?php endif; ?>
                    <h2><?php echo htmlspecialchars($destacada['titulo']); ?></h2>
                    <p><?php echo htmlspecialchars(substr($destacada['bajada'], 0, 150)) . '...'; ?></p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controlador=news&accion=detalle&id=<?php echo $destacada['id']; ?>" 
                       class="btn-read-more">
                        Leer más <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        <?php endif; ?>

        <!-- Grid de noticias -->
        <div class="row g-4">
            <?php if (empty($noticias)): ?>
                <div class="col-12 text-center py-5">
                    <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                    <h3>No hay noticias disponibles</h3>
                    <p class="text-muted">Vuelve pronto para ver las últimas actualizaciones</p>
                </div>
            <?php else: ?>
                <?php 
                // Omitir la primera (ya mostrada como destacada)
                $noticiasGrid = array_slice($noticias, 1);
                foreach ($noticiasGrid as $noticia): 
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="news-card">
                            <img src="<?php echo htmlspecialchars($noticia['imagen_principal'] ?? BASE_URL . '/assets/images/default-news.jpg'); ?>" 
                                 alt="<?php echo htmlspecialchars($noticia['titulo']); ?>">
                            <div class="news-card-body">
                                <div>
                                    <span class="news-category">
                                        <?php echo htmlspecialchars($noticia['categoria_nombre'] ?? 'General'); ?>
                                    </span>
                                    <?php if ($noticia['tipo'] === 'premium'): ?>
                                        <span class="news-premium-badge">
                                            <i class="fas fa-crown"></i> PREMIUM
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="news-title">
                                    <a href="<?php echo BASE_URL; ?>/index.php?controlador=news&accion=detalle&id=<?php echo $noticia['id']; ?>" 
                                       style="text-decoration: none; color: inherit;">
                                        <?php echo htmlspecialchars($noticia['titulo']); ?>
                                    </a>
                                </h3>
                                <p class="news-bajada">
                                    <?php echo htmlspecialchars(substr($noticia['bajada'], 0, 120)) . '...'; ?>
                                </p>
                                <div class="news-meta">
                                    <span>
                                        <i class="fas fa-eye"></i> <?php echo number_format($noticia['visitas']); ?> vistas
                                    </span>
                                    <span>
                                        <i class="fas fa-clock"></i> 
                                        <?php echo date('d/m/Y', strtotime($noticia['fecha_publicacion'] ?? $noticia['created_at'])); ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

    </main>

    <!-- Footer -->
    <footer class="main-footer">
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>PremiumNews</h5>
                    <p>Tu fuente confiable de noticias verificadas y análisis de calidad.</p>
                </div>
                <div class="col-md-4">
                    <h5>Enlaces</h5>
                    <ul class="list-unstyled">
                        <li><a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes">Planes de suscripción</a></li>
                        <li><a href="#">Acerca de nosotros</a></li>
                        <li><a href="#">Contacto</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h5>Síguenos</h5>
                    <div class="social-links">
                        <a href="#" class="me-3"><i class="fab fa-facebook fa-2x"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-twitter fa-2x"></i></a>
                        <a href="#" class="me-3"><i class="fab fa-instagram fa-2x"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4" style="border-color: rgba(255,255,255,0.2);">
            <div class="text-center">
                <p>&copy; <?php echo date('Y'); ?> PremiumNews. Todos los derechos reservados.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
