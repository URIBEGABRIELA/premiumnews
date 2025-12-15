<?php
/**
 * constants.php - Constantes globales
 * Compatible con Railway y desarrollo local
 */

// ============================================
// CONFIGURACIÓN DE LA APP
// ============================================
define('APP_NAME', getenv('APP_NAME') ?: 'PremiumNews');
define('APP_ENV', getenv('APP_ENV') ?: 'development');
define('APP_DEBUG', filter_var(getenv('APP_DEBUG') ?: true, FILTER_VALIDATE_BOOLEAN));

// URL BASE - Detectar automáticamente en Railway
if (getenv('RAILWAY_PUBLIC_DOMAIN')) {
    // Estamos en Railway
    define('BASE_URL', 'https://' . getenv('RAILWAY_PUBLIC_DOMAIN'));
} elseif (getenv('APP_URL')) {
    define('BASE_URL', rtrim(getenv('APP_URL'), '/'));
} else {
    // Desarrollo local
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    define('BASE_URL', $protocol . '://' . $host);
}

define('TIMEZONE', getenv('TIMEZONE') ?: 'America/Lima');
date_default_timezone_set(TIMEZONE);

// ============================================
// RUTAS
// ============================================
define('ROOT_PATH', dirname(__DIR__));
define('CONFIG_PATH', ROOT_PATH . '/config');
define('CONTROLLERS_PATH', ROOT_PATH . '/controllers');
define('MODELS_PATH', ROOT_PATH . '/models');
define('VIEWS_PATH', ROOT_PATH . '/views');
define('MIDDLEWARE_PATH', ROOT_PATH . '/middleware');
define('HELPERS_PATH', ROOT_PATH . '/helpers');
define('ASSETS_PATH', ROOT_PATH . '/assets');
define('UPLOADS_PATH', ROOT_PATH . '/uploads');

// ============================================
// SESIÓN
// ============================================
define('SESSION_NAME', getenv('SESSION_NAME') ?: 'premiumnews_session');
define('SESSION_LIFETIME', (int)(getenv('SESSION_LIFETIME') ?: 7200)); // 2 horas

// ============================================
// PAYWALL
// ============================================
define('FREE_ARTICLES_LIMIT', (int)(getenv('FREE_ARTICLES_LIMIT') ?: 3));
define('FREE_ARTICLES_PERIOD', (int)(getenv('FREE_ARTICLES_PERIOD') ?: 30)); // días
define('PAYWALL_COOKIE_NAME', 'pn_reader');
define('PAYWALL_COOKIE_LIFETIME', 60 * 60 * 24 * FREE_ARTICLES_PERIOD); // en segundos

// ============================================
// PAGINACIÓN
// ============================================
define('ITEMS_PER_PAGE', 12);
define('ADMIN_ITEMS_PER_PAGE', 20);

// ============================================
// ROLES
// ============================================
define('ROLE_ADMIN', 'admin');
define('ROLE_REDACTOR', 'redactor');
define('ROLE_SUSCRIPTOR', 'suscriptor');
define('ROLE_LECTOR', 'lector');

// ============================================
// TIPOS DE NOTICIAS
// ============================================
define('TIPO_GRATUITO', 'gratuito');
define('TIPO_PREMIUM', 'premium');

// ============================================
// ESTADOS
// ============================================
define('ESTADO_BORRADOR', 'borrador');
define('ESTADO_PUBLICADO', 'publicado');
define('ESTADO_ARCHIVADO', 'archivado');

define('SUSCRIPCION_ACTIVA', 'activo');
define('SUSCRIPCION_VENCIDA', 'vencido');
define('SUSCRIPCION_CANCELADA', 'cancelado');

define('PAGO_PENDIENTE', 'pendiente');
define('PAGO_EXITOSO', 'exitoso');
define('PAGO_RECHAZADO', 'rechazado');
define('PAGO_REEMBOLSADO', 'reembolsado');

// ============================================
// CULQI (PAGOS)
// ============================================
define('CULQI_PUBLIC_KEY', getenv('CULQI_PUBLIC_KEY') ?: '');
define('CULQI_SECRET_KEY', getenv('CULQI_SECRET_KEY') ?: '');
define('CULQI_WEBHOOK_SECRET', getenv('CULQI_WEBHOOK_SECRET') ?: '');
define('PAYMENT_MODE', getenv('PAYMENT_MODE') ?: 'test'); // test o live

// ============================================
// VALIDACIONES
// ============================================
define('MAX_UPLOAD_SIZE', (int)(getenv('MAX_UPLOAD_SIZE') ?: 5 * 1024 * 1024)); // 5 MB
define('ALLOWED_IMAGE_TYPES', serialize(['image/jpeg', 'image/png', 'image/gif', 'image/webp']));
define('MIN_PASSWORD_LENGTH', (int)(getenv('MIN_PASSWORD_LENGTH') ?: 8));
define('MAX_COMMENT_LENGTH', 1000);

// ============================================
// MENSAJES
// ============================================
define('MSG_SUCCESS', 'success');
define('MSG_ERROR', 'error');
define('MSG_WARNING', 'warning');
define('MSG_INFO', 'info');

// ============================================
// ERRORES
// ============================================
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', ROOT_PATH . '/logs/error.log');
}

// ============================================
// URLS AMIGABLES
// ============================================
define('URL_LOGIN', BASE_URL . '/index.php?controlador=auth&accion=login');
define('URL_REGISTER', BASE_URL . '/index.php?controlador=auth&accion=register');
define('URL_PORTADA', BASE_URL . '/index.php');
define('URL_ADMIN', BASE_URL . '/index.php?controlador=admin&accion=dashboard');
define('URL_PLANES', BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
?>
