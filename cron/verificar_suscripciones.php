<?php
/**
 * Cron Job - Verificar y marcar suscripciones vencidas
 * Ejecutar diariamente: 0 2 * * * php /path/to/cron/verificar_suscripciones.php
 */

// Configuración para ejecución desde CLI
define('CLI_MODE', php_sapi_name() === 'cli');

if (!CLI_MODE) {
    die("Este script solo puede ejecutarse desde la línea de comandos");
}

// Cargar configuración
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/SuscripcionModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';

// Log de ejecución
$logFile = __DIR__ . '/../logs/cron_suscripciones.log';
$logDir = dirname($logFile);

if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

function writeLog($mensaje) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $log = "[$timestamp] $mensaje" . PHP_EOL;
    file_put_contents($logFile, $log, FILE_APPEND);
    echo $log; // También mostrar en consola
}

writeLog("===== INICIO VERIFICACIÓN SUSCRIPCIONES =====");

try {
    $suscripcionModel = new SuscripcionModel();
    $usuarioModel = new UsuarioModel();
    
    // Marcar suscripciones vencidas
    $suscripcionesVencidas = $suscripcionModel->marcarVencidas();
    writeLog("Suscripciones marcadas como vencidas: $suscripcionesVencidas");
    
    // Obtener suscripciones que vencieron hoy
    $pdo = Database::getConnection();
    $sql = "SELECT s.*, u.email, u.nombre 
            FROM suscripciones s
            INNER JOIN usuarios u ON s.usuario_id = u.id
            WHERE s.estado = 'vencido' 
            AND DATE(s.fecha_vencimiento) = CURDATE()";
    
    $stmt = $pdo->query($sql);
    $suscripcionesHoy = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    writeLog("Suscripciones vencidas hoy: " . count($suscripcionesHoy));
    
    // Cambiar rol de usuarios a 'lector' si su suscripción venció
    foreach ($suscripcionesHoy as $suscripcion) {
        $usuarioModel->cambiarRol($suscripcion['usuario_id'], 'lector');
        writeLog("Usuario ID {$suscripcion['usuario_id']} ({$suscripcion['email']}) cambiado a rol 'lector'");
        
        // Aquí podrías enviar email de notificación
        // sendEmailVencimiento($suscripcion['email'], $suscripcion['nombre']);
    }
    
    // Verificar suscripciones que vencen en 3 días (alerta previa)
    $sql = "SELECT s.*, u.email, u.nombre, pl.nombre as plan_nombre
            FROM suscripciones s
            INNER JOIN usuarios u ON s.usuario_id = u.id
            INNER JOIN planes pl ON s.plan_id = pl.id
            WHERE s.estado = 'activo' 
            AND s.fecha_vencimiento = DATE_ADD(CURDATE(), INTERVAL 3 DAY)";
    
    $stmt = $pdo->query($sql);
    $proximasVencer = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    writeLog("Suscripciones que vencen en 3 días: " . count($proximasVencer));
    
    foreach ($proximasVencer as $suscripcion) {
        writeLog("ALERTA: Usuario {$suscripcion['email']} - Plan {$suscripcion['plan_nombre']} vence en 3 días");
        // Aquí enviar email de recordatorio
        // sendEmailRecordatorio($suscripcion['email'], $suscripcion['nombre'], $suscripcion['fecha_vencimiento']);
    }
    
    // Estadísticas
    $sqlStats = "SELECT 
                    COUNT(CASE WHEN estado = 'activo' THEN 1 END) as activas,
                    COUNT(CASE WHEN estado = 'vencido' THEN 1 END) as vencidas,
                    COUNT(CASE WHEN estado = 'cancelado' THEN 1 END) as canceladas
                 FROM suscripciones";
    
    $stmt = $pdo->query($sqlStats);
    $stats = $stmt->fetch(PDO::FETCH_ASSOC);
    
    writeLog("ESTADÍSTICAS:");
    writeLog("  - Activas: {$stats['activas']}");
    writeLog("  - Vencidas: {$stats['vencidas']}");
    writeLog("  - Canceladas: {$stats['canceladas']}");
    
    writeLog("===== FIN VERIFICACIÓN SUSCRIPCIONES - ÉXITO =====");
    
    exit(0); // Código de salida exitoso
    
} catch (Exception $e) {
    writeLog("ERROR: " . $e->getMessage());
    writeLog("Stack trace: " . $e->getTraceAsString());
    writeLog("===== FIN VERIFICACIÓN SUSCRIPCIONES - ERROR =====");
    
    exit(1); // Código de salida con error
}

/**
 * Función auxiliar para enviar email de vencimiento (implementar con PHPMailer o similar)
 */
function sendEmailVencimiento($email, $nombre) {
    // TODO: Implementar envío de email
    // Ejemplo con PHPMailer:
    /*
    $mail = new PHPMailer(true);
    $mail->setFrom('noreply@premiumnews.com', 'PremiumNews');
    $mail->addAddress($email, $nombre);
    $mail->Subject = 'Tu suscripción ha vencido';
    $mail->Body = "Hola $nombre, tu suscripción ha vencido...";
    $mail->send();
    */
}

/**
 * Función auxiliar para enviar email de recordatorio
 */
function sendEmailRecordatorio($email, $nombre, $fechaVencimiento) {
    // TODO: Implementar envío de email
}
?>
