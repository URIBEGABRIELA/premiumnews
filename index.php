<?php
/**
 * PremiumNews CMS - Front Controller (index.php)
 * Punto de entrada principal de la aplicación
 * Maneja el routing y carga controladores dinámicamente
 */

// =====================================================
// 1. CARGA DE DEPENDENCIAS (COMPOSER) - CRÍTICO
// =====================================================
if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
} else {
    // Solo para debug en caso de que falte el vendor
    error_log("ADVERTENCIA: No se encontró vendor/autoload.php. Asegúrate de ejecutar 'composer install'.");
}

// =====================================================
// 2. CONFIGURACIÓN GLOBAL
// =====================================================
require_once __DIR__ . '/config/constants.php';
require_once __DIR__ . '/config/database.php';

// Iniciar sesión con configuración personalizada
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_set_cookie_params(SESSION_LIFETIME);
    session_start();
}

// Manejo de errores personalizado según entorno
if (defined('APP_DEBUG') && APP_DEBUG) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// =====================================================
// 3. ROUTING - Sistema de enrutamiento
// =====================================================

// Obtener controlador y acción desde URL
$controlador = $_GET['controlador'] ?? 'news';
$accion = $_GET['accion'] ?? 'portada';

// Sanitizar inputs
$controlador = htmlspecialchars($controlador, ENT_QUOTES, 'UTF-8');
$accion = htmlspecialchars($accion, ENT_QUOTES, 'UTF-8');

// Mapeo de controladores válidos
$controladoresValidos = [
    'news' => 'NewsControl',
    'auth' => 'AuthControl',
    'plan' => 'PlanControl',
    'suscripcion' => 'SuscripcionControl', // Requiere autoload de Culqi
    'admin' => 'AdminControl',
    'noticia' => 'NoticiaControl',
    'pago' => 'SuscripcionControl' // Alias para pagos
];

// Validar controlador
if (!array_key_exists($controlador, $controladoresValidos)) {
    http_response_code(404);
    if (file_exists(__DIR__ . '/views/errors/404.php')) {
        include __DIR__ . '/views/errors/404.php';
    } else {
        echo "404 - Página no encontrada";
    }
    exit;
}

// Obtener nombre de la clase del controlador
$nombreClaseControlador = $controladoresValidos[$controlador];
$rutaControlador = __DIR__ . '/controllers/' . $nombreClaseControlador . '.php';

// Verificar si existe el archivo del controlador
if (!file_exists($rutaControlador)) {
    http_response_code(500);
    die("Error crítico: Controlador '{$nombreClaseControlador}' no encontrado en el sistema.");
}

// Cargar el controlador
require_once $rutaControlador;

// Instanciar y ejecutar
try {
    if (class_exists($nombreClaseControlador)) {
        $instanciaControlador = new $nombreClaseControlador();
        
        // Verificar si el método/acción existe
        if (method_exists($instanciaControlador, $accion)) {
            $instanciaControlador->$accion();
        } else {
            // Acción no encontrada
            http_response_code(404);
            if (file_exists(__DIR__ . '/views/errors/404.php')) {
                include __DIR__ . '/views/errors/404.php';
            } else {
                echo "404 - Acción no encontrada";
            }
        }
    } else {
        throw new Exception("La clase '$nombreClaseControlador' no está definida.");
    }

} catch (Exception $e) {
    // Manejo de errores global
    error_log("Error en index.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    
    if (defined('APP_DEBUG') && APP_DEBUG) {
        echo "<h1>Error del Sistema</h1>";
        echo "<p>" . htmlspecialchars($e->getMessage()) . "</p>";
        echo "<pre>" . htmlspecialchars($e->getTraceAsString()) . "</pre>";
    } else {
        http_response_code(500);
        if (file_exists(__DIR__ . '/views/errors/500.php')) {
            include __DIR__ . '/views/errors/500.php';
        } else {
            echo "Error 500 - Error Interno del Servidor";
        }
    }
}
?>