<?php
/**
 * Template: Sidebar de administración
 * Menú lateral para panel de admin
 */
?>
<aside class="sidebar">
    <div class="sidebar-header">
        <h3><i class="fas fa-newspaper"></i> PremiumNews</h3>
        <small>Panel de Administración</small>
    </div>

    <ul class="sidebar-menu">
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=dashboard" 
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'dashboard') ? 'active' : ''; ?>">
                <i class="fas fa-tachometer-alt"></i>
                <span>Dashboard</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarNoticias"
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'gestionarNoticias') ? 'active' : ''; ?>">
                <i class="fas fa-newspaper"></i>
                <span>Noticias</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarUsuarios"
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'gestionarUsuarios') ? 'active' : ''; ?>">
                <i class="fas fa-users"></i>
                <span>Usuarios</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=gestionarSuscripciones"
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'gestionarSuscripciones') ? 'active' : ''; ?>">
                <i class="fas fa-crown"></i>
                <span>Suscripciones</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=verPagos"
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'verPagos') ? 'active' : ''; ?>">
                <i class="fas fa-credit-card"></i>
                <span>Pagos</span>
            </a>
        </li>
        
        <li>
            <a href="<?php echo BASE_URL; ?>/index.php?controlador=admin&accion=reportes"
               class="<?php echo (isset($_GET['accion']) && $_GET['accion'] === 'reportes') ? 'active' : ''; ?>">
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
