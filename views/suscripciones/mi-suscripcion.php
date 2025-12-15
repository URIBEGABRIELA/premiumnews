<?php
/**
 * Vista: Panel de Mi Suscripción
 * Muestra detalles de la suscripción actual del usuario
 */

$suscripcion = $suscripcion ?? null;
$usuario = $usuario ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Suscripción - PremiumNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --premium-color: #f39c12;
        }

        body {
            background: #f8f9fa;
        }

        .subscription-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #34495e 100%);
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }

        .subscription-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .status-badge {
            font-size: 1rem;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
        }

        .status-activo {
            background: #d4edda;
            color: #155724;
        }

        .status-vencido {
            background: #f8d7da;
            color: #721c24;
        }

        .plan-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: var(--premium-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            margin: 0 auto 20px;
        }

        .info-row {
            padding: 15px 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .progress-bar-custom {
            height: 30px;
            border-radius: 15px;
            background: #e0e0e0;
            overflow: hidden;
            position: relative;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--premium-color) 0%, #e67e22 100%);
            transition: width 0.5s;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="subscription-header">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h1><i class="fas fa-crown"></i> Mi Suscripción</h1>
                    <p class="mb-0">Gestiona tu plan y accede a tu contenido exclusivo</p>
                </div>
                <div class="col-md-4 text-end">
                    <a href="<?php echo BASE_URL; ?>/index.php" class="btn btn-outline-light">
                        <i class="fas fa-arrow-left"></i> Volver al inicio
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="container">

        <?php if (isset($_SESSION['mensaje'])): ?>
            <div class="alert alert-<?php echo $_SESSION['tipo_mensaje'] ?? 'info'; ?> alert-dismissible fade show">
                <?php 
                echo htmlspecialchars($_SESSION['mensaje']); 
                unset($_SESSION['mensaje'], $_SESSION['tipo_mensaje']);
                ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($suscripcion): ?>
            
            <div class="row">
                <!-- Información del plan -->
                <div class="col-md-8">
                    <div class="subscription-card">
                        <div class="text-center mb-4">
                            <div class="plan-icon">
                                <i class="fas fa-crown"></i>
                            </div>
                            <h2>Plan <?php echo htmlspecialchars($suscripcion['plan_nombre']); ?></h2>
                            <span class="status-badge status-<?php echo $suscripcion['estado']; ?>">
                                <i class="fas fa-circle"></i> <?php echo ucfirst($suscripcion['estado']); ?>
                            </span>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-6">
                                    <i class="fas fa-calendar-alt text-primary"></i>
                                    <strong> Fecha de inicio:</strong>
                                </div>
                                <div class="col-6 text-end">
                                    <?php echo date('d/m/Y', strtotime($suscripcion['fecha_inicio'])); ?>
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-6">
                                    <i class="fas fa-calendar-check text-success"></i>
                                    <strong> Fecha de vencimiento:</strong>
                                </div>
                                <div class="col-6 text-end">
                                    <?php echo date('d/m/Y', strtotime($suscripcion['fecha_vencimiento'])); ?>
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-6">
                                    <i class="fas fa-sync-alt text-info"></i>
                                    <strong> Periodicidad:</strong>
                                </div>
                                <div class="col-6 text-end">
                                    <?php echo ucfirst($suscripcion['periodicidad']); ?>
                                </div>
                            </div>
                        </div>

                        <div class="info-row">
                            <div class="row">
                                <div class="col-6">
                                    <i class="fas fa-redo text-warning"></i>
                                    <strong> Auto-renovación:</strong>
                                </div>
                                <div class="col-6 text-end">
                                    <?php echo $suscripcion['autorenovacion'] ? 'Activada' : 'Desactivada'; ?>
                                </div>
                            </div>
                        </div>

                        <?php 
                        // Calcular días restantes
                        $dias_restantes = floor((strtotime($suscripcion['fecha_vencimiento']) - time()) / 86400);
                        $dias_totales = floor((strtotime($suscripcion['fecha_vencimiento']) - strtotime($suscripcion['fecha_inicio'])) / 86400);
                        $porcentaje = max(0, min(100, ($dias_restantes / $dias_totales) * 100));
                        ?>

                        <?php if ($suscripcion['estado'] === 'activo'): ?>
                            <div class="mt-4">
                                <h6>Tiempo restante:</h6>
                                <div class="progress-bar-custom">
                                    <div class="progress-fill" style="width: <?php echo $porcentaje; ?>%">
                                        <?php echo $dias_restantes; ?> días restantes
                                    </div>
                                </div>
                                <small class="text-muted">Tu suscripción vence el <?php echo date('d/m/Y', strtotime($suscripcion['fecha_vencimiento'])); ?></small>
                            </div>
                        <?php endif; ?>

                        <div class="mt-4 d-grid gap-2">
                            <?php if ($suscripcion['autorenovacion']): ?>
                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=suscripcion&accion=cancelarRenovacion&id=<?php echo $suscripcion['id']; ?>" 
                                   class="btn btn-warning"
                                   onclick="return confirm('¿Deseas desactivar la auto-renovación?')">
                                    <i class="fas fa-ban"></i> Desactivar auto-renovación
                                </a>
                            <?php else: ?>
                                <a href="<?php echo BASE_URL; ?>/index.php?controlador=suscripcion&accion=activarRenovacion&id=<?php echo $suscripcion['id']; ?>" 
                                   class="btn btn-success"
                                   onclick="return confirm('¿Deseas activar la auto-renovación?')">
                                    <i class="fas fa-check"></i> Activar auto-renovación
                                </a>
                            <?php endif; ?>

                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
                               class="btn btn-outline-primary">
                                <i class="fas fa-exchange-alt"></i> Cambiar de plan
                            </a>

                            <a href="<?php echo BASE_URL; ?>/index.php?controlador=suscripcion&accion=cancelar&id=<?php echo $suscripcion['id']; ?>" 
                               class="btn btn-outline-danger"
                               onclick="return confirm('¿Estás seguro de cancelar tu suscripción?')">
                                <i class="fas fa-times-circle"></i> Cancelar suscripción
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Beneficios y estadísticas -->
                <div class="col-md-4">
                    <div class="subscription-card">
                        <h5><i class="fas fa-star"></i> Beneficios del Plan</h5>
                        <hr>
                        <ul class="list-unstyled">
                            <?php if ($suscripcion['limite_articulos']): ?>
                                <li class="mb-2">
                                    <i class="fas fa-check text-success"></i> 
                                    <?php echo $suscripcion['limite_articulos']; ?> artículos premium/mes
                                </li>
                            <?php else: ?>
                                <li class="mb-2">
                                    <i class="fas fa-infinity text-success"></i> 
                                    Artículos ilimitados
                                </li>
                            <?php endif; ?>
                            <li class="mb-2">
                                <i class="fas fa-ad text-success"></i> 
                                Sin publicidad
                            </li>
                            <li class="mb-2">
                                <i class="fas fa-envelope text-success"></i> 
                                Newsletters exclusivos
                            </li>
                            <?php if ($suscripcion['acceso_archivo']): ?>
                                <li class="mb-2">
                                    <i class="fas fa-archive text-success"></i> 
                                    Acceso al archivo histórico
                                </li>
                            <?php endif; ?>
                            <?php if ($suscripcion['acceso_club']): ?>
                                <li class="mb-2">
                                    <i class="fas fa-users text-success"></i> 
                                    Club de suscriptores
                                </li>
                            <?php endif; ?>
                        </ul>
                    </div>

                    <div class="subscription-card">
                        <h5><i class="fas fa-chart-line"></i> Tu Actividad</h5>
                        <hr>
                        <div class="text-center">
                            <h2 class="text-primary">
                                <?php echo isset($suscripcion['articulos_leidos']) ? $suscripcion['articulos_leidos'] : '0'; ?>
                            </h2>
                            <p class="text-muted">Artículos leídos este mes</p>
                        </div>
                        <?php if ($suscripcion['limite_articulos']): ?>
                            <div class="progress" style="height: 20px;">
                                <?php 
                                $articulos_leidos = isset($suscripcion['articulos_leidos']) ? $suscripcion['articulos_leidos'] : 0;
                                $progreso = min(100, ($articulos_leidos / $suscripcion['limite_articulos']) * 100);
                                ?>
                                <div class="progress-bar" role="progressbar" style="width: <?php echo $progreso; ?>%">
                                    <?php echo $articulos_leidos; ?> / <?php echo $suscripcion['limite_articulos']; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="subscription-card">
                        <h5><i class="fas fa-headset"></i> Soporte</h5>
                        <hr>
                        <p class="small text-muted">
                            ¿Tienes alguna pregunta o necesitas ayuda?
                        </p>
                        <a href="mailto:soporte@premiumnews.com" class="btn btn-outline-primary btn-sm w-100">
                            <i class="fas fa-envelope"></i> Contactar Soporte
                        </a>
                    </div>
                </div>
            </div>

        <?php else: ?>
            
            <!-- No tiene suscripción activa -->
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="subscription-card text-center">
                        <div class="plan-icon" style="background: #95a5a6;">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <h3>No tienes una suscripción activa</h3>
                        <p class="text-muted">Suscríbete a uno de nuestros planes para acceder a contenido premium exclusivo</p>
                        <a href="<?php echo BASE_URL; ?>/index.php?controlador=plan&accion=listarPlanes" 
                           class="btn btn-primary btn-lg">
                            <i class="fas fa-crown"></i> Ver Planes de Suscripción
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
