<?php
/**
 * AuthMiddleware - Verificación de autenticación de usuarios
 * Protege rutas que requieren login
 */

class AuthMiddleware {
    
    /**
     * Verificar que el usuario esté autenticado
     * Si no lo está, redirigir al login
     */
    public function verificarAuth(): void {
        // Asegurar que la sesión está iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Verificar si existe usuario_id en sesión
        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
            // Guardar URL actual para redirigir después del login
            $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'] ?? '/';
            
            // Mensaje informativo
            $_SESSION['mensaje'] = 'Debes iniciar sesión para acceder a esta página';
            $_SESSION['tipo_mensaje'] = 'warning';
            
            // Redirigir al login
            header('Location: ' . BASE_URL . '/index.php?controlador=auth&accion=login');
            exit;
        }
    }
    
    /**
     * Verificar que el usuario NO esté autenticado
     * Usado en páginas de login/registro para evitar acceso si ya está logueado
     */
    public function verificarNoAuth(): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Si está logueado, redirigir según su rol
        if (isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id'])) {
            $rol = $_SESSION['rol'] ?? 'lector';
            
            if ($rol === 'admin' || $rol === 'redactor') {
                header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=dashboard');
            } else {
                header('Location: ' . BASE_URL . '/index.php');
            }
            exit;
        }
    }
    
    /**
     * Obtener ID del usuario actual
     * @return int|null
     */
    public function getUsuarioId(): ?int {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : null;
    }
    
    /**
     * Obtener rol del usuario actual
     * @return string
     */
    public function getRol(): string {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return $_SESSION['rol'] ?? 'lector';
    }
    
    /**
     * Verificar si el usuario está autenticado (sin redirigir)
     * @return bool
     */
    public function estaAutenticado(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['usuario_id']) && !empty($_SESSION['usuario_id']);
    }
}
?>
