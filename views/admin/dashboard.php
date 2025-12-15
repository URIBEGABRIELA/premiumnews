<?php
/**
 * Vista: Dashboard del administrador
 * Panel principal con estadísticas y accesos rápidos
 */

// Verificar que las variables existan
$totalUsuarios = $totalUsuarios ?? 0;
$totalNoticias = $totalNoticias ?? 0;
$totalSuscriptores = $totalSuscriptores ?? 0;
$ingresosMes = $ingresosMes ?? 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - PremiumNews</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --sidebar-bg: #2c3e50;
            --sidebar-hover: #34495e;
            --primary-color: #3498db;
            --success-color: #2ecc71;
            --warning-color: #f39c12;
            --danger-color: #e74c3c;
        }

        body {
            background: #ecf0f1;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: 250px;
            background: var(--sidebar-bg);
            color: white;
            padding: 0;
            overflow-y: auto;
            z-index: 1000;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 25px 20px;
            background: rgba(0,0,0,0.2);
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-header h3 {
            margin: 0;
            font-size: 1.3rem;
            font-weight: 700;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin: 5px 0;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: var(--sidebar-hover);
            border-left: 4px solid var(--primary-color);
            padding-left: 16px;
        }

        .sidebar-menu i {
            width: 25px;
            margin-right: 10px;
            text-align: center;
        }

        /* Main content */
        .main-content {
            margin-left: 250px;
            padding: 30px;
        }

        .top-bar {
            background: white;
            padding: 20px 30px;
            margin: -30px -30px 30px -30px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        /* Stats cards */
        .stats-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            border-left: 4px solid var(--primary-color);
        }

        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .stats-card.success { border-left-color: var(--success-color); }
        .stats-card.warning { border-left-color: var(--warning-color); }
        .stats-card.danger { border-left-color: var(--danger-color); }

        .stats-icon {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin-bottom: 15px;
        }

        .stats-icon.primary { background: rgba(52, 152, 219, 0.1); color: var(--primary-color); }
        .stats-icon.success { background: rgba(46, 204, 113, 0.1); color: var(--success-color); }
        .stats-icon.warning { background: rgba(243, 156, 18, 0.1); color: var(--warning-color); }
        .stats-icon.danger { background: rgba(231, 76, 60, 0.1); color: var(--danger-color); }

        .stats-value {
            font-size: 2rem;
            font-weight: 700;
            color: #2c3e50;
            margin: 10px 0 5px 0;
        }

        .stats-label {
            color: #7f8c8d;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Quick actions */
        .quick-action-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
        }

        .quick-action-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.12);
        }

        .quick-action-icon {
            font-size: 2.5rem;
            margin-bottom: 15px;
        }

        /* Recent activity */
        .activity-item {
            padding: 15px;
            border-left: 3px solid var(--primary-color);
            margin-bottom: 15px;
            background: white;
            border-radius: 5px;
        }

        .activity-time {
            font-size: 0.8rem;
            color: #95a5a6;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <h3><i class="fas fa-newspaper"></i> PremiumNews</h3>
            <small>Panel de Administración</small>
        </div>

        <ul class="sidebar-menu">
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=dashboard" class="active">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarNoticias">
                    <i class="fas fa-newspaper"></i>
                    <span>Noticias</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarUsuarios">
                    <i class="fas fa-users"></i>
                    <span>Usuarios</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarSuscripciones">
                    <i class="fas fa-crown"></i>
                    <span>Suscripciones</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=verPagos">
                    <i class="fas fa-credit-card"></i>
                    <span>Pagos</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=reportes">
                    <i class="fas fa-chart-line"></i>
                    <span>Reportes</span>
                </a>
            </li>
            <li style="margin-top: 20px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                <a href="<?php echo BASE_URL; ?>/index.php">
                    <i class="fas fa-home"></i>
                    <span>Ver sitio web</span>
                </a>
            </li>
            <li>
                <a href="<?php echo BASE_URL; ?>/index.php?controlador=auth&accion=logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Cerrar sesión</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        
        <!-- Top Bar -->
        <div class="top-bar">
            <div>
                <h2 class="mb-0">Dashboard</h2>
                <small class="text-muted">Bienvenido, <?php echo htmlspecialchars($_SESSION['nombre']); ?></small>
            </div>
            <div>
                <span class="badge bg-primary"><?php echo strtoupper($_SESSION['rol']); ?></span>
            </div>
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

        <!-- Stats Cards -->
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="stats-card">
                    <div class="stats-icon primary">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stats-value"><?php echo number_format($totalUsuarios); ?></div>
                    <div class="stats-label">Total Usuarios</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card success">
                    <div class="stats-icon success">
                        <i class="fas fa-crown"></i>
                    </div>
                    <div class="stats-value"><?php echo number_format($totalSuscriptores); ?></div>
                    <div class="stats-label">Suscriptores Activos</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card warning">
                    <div class="stats-icon warning">
                        <i class="fas fa-newspaper"></i>
                    </div>
                    <div class="stats-value"><?php echo number_format($totalNoticias); ?></div>
                    <div class="stats-label">Noticias Publicadas</div>
                </div>
            </div>

            <div class="col-md-3">
                <div class="stats-card danger">
                    <div class="stats-icon danger">
                        <i class="fas fa-dollar-sign"></i>
                    </div>
                    <div class="stats-value">S/. <?php echo number_format($ingresosMes, 2); ?></div>
                    <div class="stats-label">Ingresos del Mes</div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-4 mb-4">
            <div class="col-12">
                <h4 class="mb-3">Acciones Rápidas</h4>
            </div>

            <div class="col-md-3">
                <div class="quick-action-card">
                    <div class="quick-action-icon" style="color: #3498db;">
                        <i class="fas fa-plus-circle"></i>
                    </div>
                    <h5>Nueva Noticia</h5>
                    <p class="text-muted small">Crear artículo</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controlador=noticia&accion=crear" class="btn btn-primary btn-sm">
                        Crear <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="quick-action-card">
                    <div class="quick-action-icon" style="color: #2ecc71;">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h5>Nuevo Usuario</h5>
                    <p class="text-muted small">Añadir usuario</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarUsuarios" class="btn btn-success btn-sm">
                        Gestionar <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="quick-action-card">
                    <div class="quick-action-icon" style="color: #f39c12;">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <h5>Ver Reportes</h5>
                    <p class="text-muted small">Análisis completo</p>
                    <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=reportes" class="btn btn-warning btn-sm">
                        Ver <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-md-3">
                <div class="quick-action-card">
                    <div class="quick-action-icon" style="color: #e74c3c;">
                        <i class="fas fa-cog"></i>
                    </div>
                    <h5>Configuración</h5>
                    <p class="text-muted small">Ajustes del sistema</p>
                    <a href="#" class="btn btn-danger btn-sm">
                        Configurar <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Recent Activity & Charts -->
        <div class="row g-4">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-bell"></i> Actividad Reciente</h5>
                    </div>
                    <div class="card-body">
                        <div class="activity-item">
                            <strong>Nueva suscripción</strong>
                            <p class="mb-1 small">Usuario premium123@email.com se suscribió al plan Digital</p>
                            <span class="activity-time"><i class="fas fa-clock"></i> Hace 5 minutos</span>
                        </div>
                        <div class="activity-item">
                            <strong>Noticia publicada</strong>
                            <p class="mb-1 small">Se publicó "Nueva tecnología revoluciona el mercado"</p>
                            <span class="activity-time"><i class="fas fa-clock"></i> Hace 1 hora</span>
                        </div>
                        <div class="activity-item">
                            <strong>Pago recibido</strong>
                            <p class="mb-1 small">Pago de S/. 19.90 procesado correctamente</p>
                            <span class="activity-time"><i class="fas fa-clock"></i> Hace 2 horas</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-star"></i> Noticias Populares</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <strong>Elecciones 2025: Resultados preliminares</strong>
                                <br><small class="text-muted">1,250 visitas</small>
                            </div>
                            <span class="badge bg-success">Trending</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                            <div>
                                <strong>Nueva tecnología revoluciona el mercado</strong>
                                <br><small class="text-muted">980 visitas</small>
                            </div>
                            <span class="badge bg-info">Popular</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong>Selección nacional clasifica al mundial</strong>
                                <br><small class="text-muted">2,100 visitas</small>
                            </div>
                            <span class="badge bg-warning">Hot</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
