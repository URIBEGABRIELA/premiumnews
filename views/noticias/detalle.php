<?php
/**
 * Vista: Detalle de noticia
 * Muestra el contenido completo con control de paywall para premium
 */

// Verificar que las variables existan
$noticia = $noticia ?? null;
$mostrarPaywall = $mostrarPaywall ?? false;
$tieneAcceso = $tieneAcceso ?? true;

if (!$noticia) {
    header('Location: ' . BASE_URL . '/index.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($noticia['titulo']); ?> - PremiumNews</title>
    <meta name="description" content="<?php echo htmlspecialchars(substr($noticia['bajada'], 0, 160)); ?>">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e74c3c;
            --premium-color: #f39c12;
        }

        body {
            font-family: 'Georgia', serif;
            background-color: #f8f9fa;
            line-height: 1.8;
        }

        /* Header */
        .main-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 15px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .main-header h1 {
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
        }

        .back-link {
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .back-link:hover {
            color: var(--secondary-color);
        }

        /* Article container */
        .article-container {
            background: white;
            border-radius: 10px;
            padding: 40px;
            margin-top: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .article-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .article-category {
            display: inline-block;
            background: var(--secondary-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            margin-bottom: 15px;
        }

        .premium-badge {
            display: inline-block;
            background: var(--premium-color);
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-left: 10px;
        }

        .article-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 20px 0;
            line-height: 1.3;
        }

        .article-bajada {
            font-size: 1.2rem;
            color: #555;
            font-weight: 400;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .article-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #777;
            font-size: 0.9rem;
            margin-top: 15px;
        }

        .article-meta i {
            margin-right: 5px;
        }

        .article-image {
            width: 100%;
            height: auto;
            max-height: 500px;
            object-fit: cover;
            border-radius: 10px;
            margin: 30px 0;
        }

        .article-content {
            font-size: 1.1rem;
            color: #333;
            margin-top: 30px;
            position: relative;
        }

        .article-content p {
            margin-bottom: 20px;
        }

        .article-content h2,
        .article-content h3 {
            margin-top: 30px;
            margin-bottom: 15px;
            color: var(--primary-color);
        }

        /* Paywall overlay */
        .paywall-overlay {
            position: relative;
        }

        .paywall-blur {
            filter: blur(5px);
            user-select: none;
            pointer-events: none;
        }

        .paywall-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
            z-index: 10;
        }

        .paywall-message h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        .paywall-message p {
            color: #666;
            margin-bottom: 25px;
        }

        .paywall-icon {
            font-size: 3rem;
            color: var(--premium-color);
            margin-bottom: 20px;
        }

        /* Share buttons */
        .share-section {
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid #e0e0e0;
        }

        .share-btn {
            display: inline-block;
            padding: 10px 20px;
            margin-right: 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s;
        }

        .share-btn:hover {
            transform: translateY(-2px);
            color: white;
        }

        .share-facebook { background: #3b5998; }
        .share-twitter { background: #1da1f2; }
        .share-whatsapp { background: #25d366; }
        .share-linkedin { background: #0077b5; }

        /* Related news */
        .related-news {
            margin-top: 50px;
            padding-top: 30px;
            border-top: 2px solid #e0e0e0;
        }

        .related-news h3 {
            color: var(--primary-color);
            margin-bottom: 20px;
        }

        /* Buttons */
        .btn-subscribe {
            background: var(--premium-color);
            color: white;
            padding: 15px 40px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1.1rem;
            display: inline-block;
            transition: all 0.3s;
        }

        .btn-subscribe:hover {
            background: #e67e22;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(243, 156, 18, 0.3);
        }

        .btn-login {
            background: var(--primary-color);
            color: white;
            padding: 12px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: 500;
            display: inline-block;
            margin-left: 10px;
        }

        .btn-login:hover {
            background: #1a252f;
            color: white;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .article-container {
                padding: 20px;
            }

            .article-title {
                font-size: 1.8rem;
            }

            .article-bajada {
                font-size: 1rem;
            }

            .article-content {
                font-size: 1rem;
            }

            .article-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }

            .paywall-message {
                padding: 25px;
            }
        }

        /* Animation */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .article-container {
            animation: fadeIn 0.5s ease-out;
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
                </div>
                <div class="col-md-6 text-end">
                    <a href="<?php echo BASE_URL; ?>/index.php" class="back-link">
                        <i class="fas fa-arrow-left"></i> Volver a noticias
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Contenido del artículo -->
    <main class="container">
        <div class="article-container">
            
            <!-- Cabecera del artículo -->
            <div class="article-header">
                <div>
                    <span class="article-category">
                        <?php echo htmlspecialchars($noticia['categoria_nombre'] ?? 'General'); ?>
                    </span>
                    <?php if ($noticia['tipo'] === 'premium'): ?>
                        <span class="premium-badge">
                            <i class="fas fa-crown"></i> PREMIUM
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="article-title">
                    <?php echo htmlspecialchars($noticia['titulo']); ?>
                </h1>

                <p class="article-bajada">
                    <?php echo htmlspecialchars($noticia['bajada']); ?>
                </p>

                <div class="article-meta">
                    <div>
                        <i class="fas fa-user"></i>
                        <strong><?php echo htmlspecialchars($noticia['redactor_nombre'] ?? 'Redacción'); ?></strong>
                    </div>
                    <div>
                        <i class="fas fa-calendar"></i>
                        <?php 
                        $fecha = $noticia['fecha_publicacion'] ?? $noticia['created_at'];
                        echo date('d/m/Y H:i', strtotime($fecha)); 
                        ?>
                    </div>
                    <div>
                        <i class="fas fa-eye"></i>
                        <?php echo number_format($noticia['visitas']); ?> visitas
                    </div>
                </div>
            </div>

            <!-- Imagen principal -->
            <?php if (!empty($noticia['imagen_principal'])): ?>
                <img src="<?php echo htmlspecialchars($noticia['imagen_principal']); ?>" 
                     alt="<?php echo htmlspecialchars($noticia['titulo']); ?>"
                     class="article-image">
            <?php endif; ?>

            <!-- Contenido del artículo -->
            <div class="article-content <?php echo $mostrarPaywall ? 'paywall-overlay' : ''; ?>">
                
                <?php if ($mostrarPaywall): ?>
                    <!-- Mostrar solo primeros párrafos -->
                    <div class="paywall-blur">
                        <?php 
                        // Extraer primeros 300 caracteres del contenido
                        $preview = substr(strip_tags($noticia['contenido']), 0, 300);
                        echo '<p>' . nl2br(htmlspecialchars($preview)) . '...</p>';
                        ?>
                        <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit...</p>
                        <p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua...</p>
                    </div>

                    <!-- Mensaje de paywall -->
                    <div class="paywall-message">
                        <div class="paywall-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <h3>Contenido Premium</h3>
                        <p>Este artículo es exclusivo para suscriptores. Suscríbete para acceder a todo nuestro contenido premium.</p>
                        
                        <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
                           class="btn-subscribe">
                            <i class="fas fa-crown"></i> Ver planes de suscripción
                        </a>

                        <?php if (!isset($_SESSION['usuario_id'])): ?>
                            <br><br>
                            <p class="mb-0">¿Ya eres suscriptor?</p>
                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=login" 
                               class="btn-login">
                                Iniciar sesión
                            </a>
                        <?php endif; ?>
                    </div>

                <?php else: ?>
                    <!-- Mostrar contenido completo -->
                    <div>
                        <?php echo nl2br(htmlspecialchars($noticia['contenido'])); ?>
                    </div>
                <?php endif; ?>

            </div>

            <?php if (!$mostrarPaywall): ?>
                <!-- Compartir en redes sociales -->
                <div class="share-section">
                    <h4>Compartir artículo:</h4>
                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo urlencode(BASE_URL . '/index.php?controlador=news&accion=detalle&id=' . $noticia['id']); ?>" 
                       target="_blank" 
                       class="share-btn share-facebook">
                        <i class="fab fa-facebook-f"></i> Facebook
                    </a>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(BASE_URL . '/index.php?controlador=news&accion=detalle&id=' . $noticia['id']); ?>&text=<?php echo urlencode($noticia['titulo']); ?>" 
                       target="_blank" 
                       class="share-btn share-twitter">
                        <i class="fab fa-twitter"></i> Twitter
                    </a>
                    <a href="https://api.whatsapp.com/send?text=<?php echo urlencode($noticia['titulo'] . ' - ' . BASE_URL . '/index.php?controlador=news&accion=detalle&id=' . $noticia['id']); ?>" 
                       target="_blank" 
                       class="share-btn share-whatsapp">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                    <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo urlencode(BASE_URL . '/index.php?controlador=news&accion=detalle&id=' . $noticia['id']); ?>" 
                       target="_blank" 
                       class="share-btn share-linkedin">
                        <i class="fab fa-linkedin-in"></i> LinkedIn
                    </a>
                </div>
            <?php endif; ?>

        </div>

        <!-- Banner de suscripción (si no es suscriptor) -->
        <?php if (!isset($_SESSION['usuario_id']) || $_SESSION['rol'] === 'lector'): ?>
            <div class="alert alert-warning text-center" style="border-radius: 10px; padding: 30px;">
                <h4><i class="fas fa-star"></i> ¿Te gustó este artículo?</h4>
                <p>Suscríbete y accede a contenido premium ilimitado</p>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
                   class="btn btn-warning btn-lg">
                    Ver planes desde S/. 9.90/mes
                </a>
            </div>
        <?php endif; ?>

    </main>

    <!-- Footer simple -->
    <footer class="text-center py-4 mt-5" style="background: var(--primary-color); color: white;">
        <div class="container">
            <p class="mb-0">&copy; <?php echo date('Y'); ?> PremiumNews. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
