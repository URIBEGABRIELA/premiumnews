<?php
/**
 * Database - Singleton para conexión PDO MySQL
 * Compatible con Railway (Variables de entorno) y Desarrollo Local (.env)
 */

class Database {
    private static ?PDO $instance = null;

    private function __construct() {
        // Constructor privado para patrón Singleton
    }

    public static function getConnection(): PDO {
        if (self::$instance === null) {
            try {
                // 1. Cargar variables de entorno desde archivo .env (SOLO DESARROLLO LOCAL)
                // En producción (Railway), el archivo .env NO debe existir.
                if (file_exists(__DIR__ . '/../.env')) {
                    $lines = file(__DIR__ . '/../.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
                    foreach ($lines as $line) {
                        if (strpos(trim($line), '#') === 0) continue;
                        if (strpos($line, '=') !== false) {
                            list($name, $value) = explode('=', $line, 2);
                            $name = trim($name);
                            $value = trim($value);
                            // Establecer variables de entorno y superglobales
                            putenv("$name=$value");
                            $_ENV[$name] = $value;
                            $_SERVER[$name] = $value;
                        }
                    }
                }

                // 2. Obtener configuración (Prioridad: Variables de Railway)
                // Railway inyecta: MYSQLHOST, MYSQLPORT, MYSQLDATABASE, MYSQLUSER, MYSQLPASSWORD
                $host = getenv('MYSQLHOST') ?: getenv('DB_HOST') ?: 'localhost';
                $port = getenv('MYSQLPORT') ?: getenv('DB_PORT') ?: '3306';
                $dbname = getenv('MYSQLDATABASE') ?: getenv('DB_NAME') ?: 'premiumnews_cms';
                $user = getenv('MYSQLUSER') ?: getenv('DB_USER') ?: 'root';
                $pass = getenv('MYSQLPASSWORD') ?: getenv('DB_PASSWORD') ?: '';
                $charset = getenv('DB_CHARSET') ?: 'utf8mb4';

                // 3. Construir DSN (Data Source Name)
                $dsn = "mysql:host=$host;port=$port;dbname=$dbname;charset=$charset";
                
                // 4. Crear conexión PDO con opciones optimizadas
                self::$instance = new PDO($dsn, $user, $pass, [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false,
                    PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES $charset COLLATE utf8mb4_unicode_ci"
                ]);

            } catch (PDOException $e) {
                // Loguear el error internamente
                error_log("Database Connection Error: " . $e->getMessage());
                
                // Mostrar mensaje amigable al usuario (o error detallado si es debug)
                if (getenv('APP_DEBUG') === 'true' || (defined('APP_DEBUG') && APP_DEBUG)) {
                    die("Error de conexión SQL: " . $e->getMessage());
                } else {
                    http_response_code(500);
                    die("Error de conexión a la base de datos. Por favor, intente más tarde.");
                }
            }
        }
        
        return self::$instance;
    }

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