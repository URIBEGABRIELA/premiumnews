<?php
/**
 * Conexion - Wrapper simplificado de Database
 * Todos los modelos usan esta clase para obtener PDO
 */

require_once __DIR__ . '/../config/database.php';

class Conexion {
    
    /**
     * Obtiene instancia PDO desde Database singleton
     * @return PDO
     */
    public static function getConexion(): PDO {
        try {
            return Database::getConnection();
        } catch (Exception $e) {
            error_log("Error en Conexion::getConexion() - " . $e->getMessage());
            throw new Exception("Error de conexión a base de datos");
        }
    }
    
    /**
     * Cierra la conexión (útil para tests)
     */
    public static function cerrar(): void {
        Database::closeConnection();
    }
}
?>
