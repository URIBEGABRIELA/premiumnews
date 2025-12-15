<?php
/**
 * Conexion.php - Singleton para conexión PDO MySQL
 * Compatible con Railway y entorno local
 */

class Conexion {
    private static ?PDO $instance = null;

    private function __construct() {
        // Constructor privado para patrón Singleton
    }

    /**
     * Obtener instancia de conexión PDO
     * @return PDO
     */
    public static function getConexion(): PDO {
        if (self::$instance === null) {
            try {
                // Obtener variables de entorno (Railway o local)
                $host = getenv('DB_HOST') ?: getenv('MYSQLHOST') ?: 'localhost';
                $port = getenv('DB_PORT') ?: getenv('MYSQLPORT') ?: '3306';
                $dbname = getenv('DB_NAME') ?: getenv('MYSQLDATABASE') ?: 'premiumnews_cms';
                $user = getenv('DB_USER') ?: getenv('MYSQLUSER') ?: 'root';
                $pass = getenv('DB_PASSWORD') ?: getenv('MYSQLPASSWORD') ?: '';
                $charset = 'utf8mb4';

                // DSN
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";

                // Crear conexión PDO
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $charset COLLATE utf8mb4_unicode_ci"
                ]);

                error_log("✅ Conexión exitosa a MySQL: $host:$port/$dbname");

            } catch (PDOException $e) {
                error_log("❌ Error de conexión MySQL: " . $e->getMessage());
                die("Error de conexión a la base de datos. Contacte al administrador.");
            }
        }

        return self::$instance;
    }

    /**
     * Cerrar conexión
     */
    public static function closeConnection(): void {
        self::$instance = null;
    }

    // Prevenir clonación y deserialización
    private function __clone() {}
    public function __wakeup() {
        throw new Exception("Cannot unserialize singleton");
    }
}
?>
