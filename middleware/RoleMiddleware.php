<?php
/**
 * RoleMiddleware - Verificación de roles de usuario
 * Restringe acceso según el rol del usuario
 */

class RoleMiddleware {
    
    /**
     * Verificar si el usuario tiene el rol requerido
     * @param string $rol_requerido
     */
    public function verificarRol(string $rol_requerido): void {
        // Asegurar que la sesión está iniciada
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Verificar si está autenticado
        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . '/index.php?controlador=auth&accion=login');
            exit;
        }
        
        // Verificar si tiene el rol
        $rol_usuario = $_SESSION['rol'] ?? 'lector';
        
        if ($rol_usuario !== $rol_requerido) {
            // No tiene permiso, redirigir según su rol
            $_SESSION['mensaje'] = 'No tienes permisos para acceder a esta sección';
            $_SESSION['tipo_mensaje'] = 'error';
            
            $this->redirigirSegunRol($rol_usuario);
        }
    }
    
    /**
     * Verificar si el usuario tiene UNO de los roles permitidos
     * @param array $roles_permitidos
     */
    public function verificarRoles(array $roles_permitidos): void {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        if (!isset($_SESSION['usuario_id']) || empty($_SESSION['usuario_id'])) {
            header('Location: ' . BASE_URL . '/index.php?controlador=auth&accion=login');
            exit;
        }
        
        $rol_usuario = $_SESSION['rol'] ?? 'lector';
        
        if (!in_array($rol_usuario, $roles_permitidos)) {
            $_SESSION['mensaje'] = 'No tienes permisos para acceder a esta sección';
            $_SESSION['tipo_mensaje'] = 'error';
            
            $this->redirigirSegunRol($rol_usuario);
        }
    }
    
    /**
     * Redirigir al usuario según su rol
     * @param string $rol
     */
    private function redirigirSegunRol(string $rol): void {
        switch ($rol) {
            case 'admin':
            case 'redactor':
                header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=dashboard');
                break;
                
            case 'suscriptor':
            case 'lector':
            default:
                header('Location: ' . BASE_URL . '/index.php');
                break;
        }
        exit;
    }
    
    /**
     * Verificar si el usuario es admin
     * @return bool
     */
    public function esAdmin(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        return isset($_SESSION['rol']) && $_SESSION['rol'] === 'admin';
    }
    
    /**
     * Verificar si el usuario es redactor o admin
     * @return bool
     */
    public function puedeEditarNoticias(): bool {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        $rol = $_SESSION['rol'] ?? '';
        return $rol === 'admin' || $rol === 'redactor';
    }
}
?>
