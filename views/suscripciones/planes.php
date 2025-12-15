<?php
/**
 * Vista: Planes de suscripción
 * Muestra todos los planes disponibles con precios
 */

$planes = $planes ?? [];
$planActual = $planActual ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Planes de Suscripción - PremiumNews</title>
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 50px 0;
        }

        .pricing-header {
            text-align: center;
            color: white;
            margin-bottom: 50px;
        }

        .pricing-header h1 {
            font-size: 3rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .pricing-header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        .pricing-card {
            background: white;
            border-radius: 15px;
            padding: 40px 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transition: all 0.3s;
            height: 100%;
            position: relative;
        }

        .pricing-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 50px rgba(0,0,0,0.3);
        }

        .pricing-card.featured {
            border: 3px solid var(--premium-color);
            transform: scale(1.05);
        }

        .pricing-card.featured::before {
            content: "MÁS POPULAR";
            position: absolute;
            top: -15px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--premium-color);
            color: white;
            padding: 5px 20px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 0.8rem;
        }

        .plan-name {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 20px;
            text-align: center;
        }

        .plan-price {
            text-align: center;
            margin-bottom: 30px;
        }

        .plan-price .currency {
            font-size: 1.5rem;
            color: #666;
        }

        .plan-price .amount {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }

        .plan-price .period {
            font-size: 1rem;
            color: #999;
        }

        .plan-description {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            min-height: 60px;
        }

        .plan-features {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
        }

        .plan-features li {
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
        }

        .plan-features li:last-child {
            border-bottom: none;
        }

        .plan-features i {
            color: var(--premium-color);
            margin-right: 10px;
            width: 20px;
        }

        .btn-subscribe {
            width: 100%;
            padding: 15px;
            font-size: 1.1rem;
            font-weight: 600;
            border-radius: 30px;
            transition: all 0.3s;
        }

        .btn-subscribe:hover {
            transform: scale(1.05);
        }

        .plan-gratuito .btn-subscribe {
            background: #95a5a6;
            color: white;
        }

        .plan-digital .btn-subscribe {
            background: #3498db;
            color: white;
        }

        .plan-premium .btn-subscribe {
            background: var(--premium-color);
            color: white;
        }

        .current-plan-badge {
            position: absolute;
            top: 20px;
            right: 20px;
            background: #2ecc71;
            color: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .toggle-period {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .toggle-period button {
            padding: 10px 30px;
            border-radius: 25px;
            border: 2px solid white;
            background: transparent;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }

        .toggle-period button.active {
            background: white;
            color: var(--primary-color);
        }

        @media (max-width: 768px) {
            .pricing-card.featured {
                transform: scale(1);
            }
        }
    </style>
</head>
<body>

    <div class="container">
        
        <!-- Header -->
        <div class="pricing-header">
            <h1><i class="fas fa-crown"></i> Planes de Suscripción</h1>
            <p>Elige el plan que mejor se adapte a tus necesidades</p>
            <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-outline-light mt-3">
                <i class="fas fa-arrow-left"></i> Volver al inicio
            </a>
        </div>

        <!-- Toggle periodicidad -->
        <div class="toggle-period">
            <button class="active" id="btnMensual">
                <i class="fas fa-calendar-alt"></i> Mensual
            </button>
            <button id="btnAnual">
                <i class="fas fa-calendar-check"></i> Anual <span class="badge bg-success ms-2">-20%</span>
            </button>
        </div>

        <!-- Mensajes -->
        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show">
                <?php 
                echo htmlspecialchars($_SESSION['mensaje']); 
                unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Tarjetas de planes -->
        <div class="row g-4">
            <?php 
            $featuredIndex = 1; // Plan Digital es el destacado
            foreach ($planes as $index => $plan): 
                $esPlanActual = ($planActual && $planActual == $plan['id']);
                $esFeatured = ($index === $featuredIndex);
            ?>
                <div class="col-md-4">
                    <div class="pricing-card plan-<?php echo strtolower($plan['nombre']); ?> <?php echo $esFeatured ? 'featured' : ''; ?>">
                        
                        <?php if ($esPlanActual): ?>
                            <span class="current-plan-badge">
                                <i class="fas fa-check-circle"></i> Plan Actual
                            </span>
                        <?php endif; ?>

                        <h3 class="plan-name">
                            <?php 
                            $iconos = ['Gratuito' => 'fa-book', 'Digital' => 'fa-laptop', 'Premium' => 'fa-crown'];
                            echo '<i class="fas ' . ($iconos[$plan['nombre']] ?? 'fa-star') . '"></i> ';
                            echo htmlspecialchars($plan['nombre']); 
                            ?>
                        </h3>

                        <div class="plan-price">
                            <span class="currency">S/.</span>
                            <span class="amount precio-mensual"><?php echo number_format($plan['precio_mensual'], 2); ?></span>
                            <span class="amount precio-anual" style="display: none;"><?php echo number_format($plan['precio_anual'], 2); ?></span>
                            <div class="period">
                                <span class="periodo-texto-mensual">por mes</span>
                                <span class="periodo-texto-anual" style="display: none;">por año</span>
                            </div>
                        </div>

                        <p class="plan-description">
                            <?php echo htmlspecialchars($plan['descripcion']); ?>
                        </p>

                        <ul class="plan-features">
                            <?php if ($plan['limite_articulos']): ?>
                                <li><i class="fas fa-check"></i> <?php echo $plan['limite_articulos']; ?> artículos premium/mes</li>
                            <?php else: ?>
                                <li><i class="fas fa-infinity"></i> Artículos ilimitados</li>
                            <?php endif; ?>
                            
                            <li><i class="fas fa-<?php echo $plan['acceso_archivo'] ? 'check' : 'times'; ?>"></i> Acceso al archivo histórico</li>
                            <li><i class="fas fa-<?php echo $plan['acceso_club'] ? 'check' : 'times'; ?>"></i> Club de suscriptores</li>
                            <li><i class="fas fa-check"></i> Newsletters exclusivos</li>
                            <li><i class="fas fa-check"></i> Sin publicidad</li>
                        </ul>

                        <?php if ($esPlanActual): ?>
                            <button class="btn btn-subscribe" disabled>
                                <i class="fas fa-check-circle"></i> Plan Activo
                            </button>
                        <?php elseif ($plan['precio_mensual'] == 0): ?>
                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=register" 
                               class="btn btn-subscribe">
                                <i class="fas fa-user-plus"></i> Registrarse Gratis
                            </a>
                        <?php else: ?>
                            <?php if (isset($_SESSION['usuario_id'])): ?>
                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=checkout&plan_id=<?php echo $plan['id']; ?>" 
                                   class="btn btn-subscribe">
                                    <i class="fas fa-shopping-cart"></i> Suscribirse Ahora
                                </a>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=login" 
                                   class="btn btn-subscribe">
                                    <i class="fas fa-sign-in-alt"></i> Inicia sesión para suscribirte
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- FAQ / Info adicional -->
        <div class="text-center mt-5">
            <div class="bg-white rounded p-4 shadow" style="max-width: 800px; margin: 0 auto;">
                <h4 class="mb-3">¿Necesitas ayuda?</h4>
                <p>Todos los planes incluyen garantía de devolución de 30 días. Cancela cuando quieras sin compromiso.</p>
                <p><strong>¿Tienes preguntas?</strong> Contáctanos a <a href="mailto:soporte@premiumnews.com">soporte@premiumnews.com</a></p>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle entre precios mensuales y anuales
        const btnMensual = document.getElementById('btnMensual');
        const btnAnual = document.getElementById('btnAnual');
        const preciosMensuales = document.querySelectorAll('.precio-mensual');
        const preciosAnuales = document.querySelectorAll('.precio-anual');
        const periodoTextoMensual = document.querySelectorAll('.periodo-texto-mensual');
        const periodoTextoAnual = document.querySelectorAll('.periodo-texto-anual');

        btnMensual.addEventListener('click', function() {
            btnMensual.classList.add('active');
            btnAnual.classList.remove('active');
            
            preciosMensuales.forEach(el => el.style.display = 'inline');
            preciosAnuales.forEach(el => el.style.display = 'none');
            periodoTextoMensual.forEach(el => el.style.display = 'inline');
            periodoTextoAnual.forEach(el => el.style.display = 'none');
        });

        btnAnual.addEventListener('click', function() {
            btnAnual.classList.add('active');
            btnMensual.classList.remove('active');
            
            preciosMensuales.forEach(el => el.style.display = 'none');
            preciosAnuales.forEach(el => el.style.display = 'inline');
            periodoTextoMensual.forEach(el => el.style.display = 'none');
            periodoTextoAnual.forEach(el => el.style.display = 'inline');
        });
    </script>
</body>
</html>
