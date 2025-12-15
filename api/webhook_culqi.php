<?php
/**
 * Webhook de Culqi - Endpoint público
 * Recibe notificaciones de eventos de pago desde Culqi
 * URL pública: https://tu-dominio.com/api/webhook_culqi.php
 */

// Cargar configuración
require_once __DIR__ . '/../config/constants.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../models/SuscripcionModel.php';
require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/PaymentGateway.php';

// Configurar headers
header('Content-Type: application/json');

// Log de webhooks
$logFile = __DIR__ . '/../logs/webhook_culqi.log';
$logDir = dirname($logFile);

if (!file_exists($logDir)) {
    mkdir($logDir, 0755, true);
}

function writeLog($mensaje) {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    $log = "[$timestamp] $mensaje" . PHP_EOL;
    file_put_contents($logFile, $log, FILE_APPEND);
}

try {
    writeLog("===== WEBHOOK RECIBIDO =====");
    
    // Obtener payload del webhook
    $payload = file_get_contents('php://input');
    writeLog("Payload recibido: " . substr($payload, 0, 200) . "..."); // Solo primeros 200 chars
    
    // Obtener firma HMAC del header
    $firma = $_SERVER['HTTP_X_CULQI_SIGNATURE'] ?? '';
    writeLog("Firma recibida: " . $firma);
    
    // Validar firma HMAC
    $secretWebhook = CULQI_WEBHOOK_SECRET;
    
    if (empty($secretWebhook)) {
        writeLog("ERROR: CULQI_WEBHOOK_SECRET no configurado");
        http_response_code(500);
        echo json_encode([
            'status' => 'error',
            'message' => 'Webhook secret not configured'
        ]);
        exit;
    }
    
    $hashCalculado = hash_hmac('sha256', $payload, $secretWebhook);
    
    if (!hash_equals($hashCalculado, $firma)) {
        writeLog("ERROR: Firma HMAC inválida");
        writeLog("Hash calculado: $hashCalculado");
        writeLog("Firma recibida: $firma");
        http_response_code(401);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid signature'
        ]);
        exit;
    }
    
    writeLog("✓ Firma HMAC válida");
    
    // Decodificar payload
    $data = json_decode($payload, true);
    
    if (!$data) {
        writeLog("ERROR: Payload JSON inválido");
        http_response_code(400);
        echo json_encode([
            'status' => 'error',
            'message' => 'Invalid JSON'
        ]);
        exit;
    }
    
    $eventType = $data['type'] ?? 'unknown';
    $eventData = $data['data'] ?? [];
    $chargeId = $eventData['id'] ?? null;
    
    writeLog("Tipo de evento: $eventType");
    writeLog("Charge ID: $chargeId");
    
    // Inicializar modelos
    $pagoModel = new PagoModel();
    $suscripcionModel = new SuscripcionModel();
    $usuarioModel = new UsuarioModel();
    
    // Procesar según tipo de evento
    switch ($eventType) {
        case 'charge.succeeded':
            writeLog(">>> Procesando: Pago exitoso");
            
            if (!$chargeId) {
                writeLog("ERROR: No se recibió charge_id");
                break;
            }
            
            // Obtener pago de la base de datos
            $pago = $pagoModel->obtenerPorCulqiChargeId($chargeId);
            
            if ($pago) {
                // Actualizar estado del pago
                $pagoModel->actualizarEstado($chargeId, 'exitoso');
                writeLog("✓ Pago ID {$pago['id']} marcado como exitoso");
                
                // Verificar que la suscripción esté activa
                $suscripcion = $suscripcionModel->obtenerPorId($pago['suscripcion_id']);
                
                if ($suscripcion) {
                    writeLog("✓ Suscripción ID {$suscripcion['id']} confirmada");
                    
                    // Cambiar rol del usuario a suscriptor
                    $usuarioModel->cambiarRol($pago['usuario_id'], 'suscriptor');
                    writeLog("✓ Usuario ID {$pago['usuario_id']} actualizado a rol 'suscriptor'");
                    
                    // TODO: Enviar email de confirmación
                    // sendEmailConfirmacion($pago['usuario_id']);
                } else {
                    writeLog("ADVERTENCIA: Suscripción no encontrada para pago ID {$pago['id']}");
                }
            } else {
                writeLog("ADVERTENCIA: Pago no encontrado en BD para Charge ID: $chargeId");
            }
            
            break;
            
        case 'charge.failed':
            writeLog(">>> Procesando: Pago fallido");
            
            if (!$chargeId) {
                writeLog("ERROR: No se recibió charge_id");
                break;
            }
            
            $pago = $pagoModel->obtenerPorCulqiChargeId($chargeId);
            
            if ($pago) {
                // Marcar pago como rechazado
                $pagoModel->actualizarEstado($chargeId, 'rechazado');
                writeLog("✓ Pago ID {$pago['id']} marcado como rechazado");
                
                // Cancelar suscripción si existe
                if ($pago['suscripcion_id']) {
                    $suscripcionModel->cancelar($pago['suscripcion_id']);
                    writeLog("✓ Suscripción ID {$pago['suscripcion_id']} cancelada");
                }
                
                // TODO: Enviar email notificando el fallo
                // sendEmailPagoFallido($pago['usuario_id'], $eventData);
            } else {
                writeLog("ADVERTENCIA: Pago no encontrado para Charge ID: $chargeId");
            }
            
            break;
            
        case 'charge.creation':
            writeLog(">>> Procesando: Cargo creado");
            // El pago ya debería estar en BD, solo registrar el evento
            writeLog("Evento registrado (no requiere acción)");
            break;
            
        case 'refund.creation':
            writeLog(">>> Procesando: Reembolso iniciado");
            
            $originalChargeId = $eventData['charge_id'] ?? null;
            
            if ($originalChargeId) {
                $pago = $pagoModel->obtenerPorCulqiChargeId($originalChargeId);
                
                if ($pago) {
                    // Marcar pago como reembolsado
                    $pagoModel->actualizarEstado($originalChargeId, 'reembolsado');
                    writeLog("✓ Pago ID {$pago['id']} marcado como reembolsado");
                    
                    // Cancelar suscripción
                    if ($pago['suscripcion_id']) {
                        $suscripcionModel->cancelar($pago['suscripcion_id']);
                        writeLog("✓ Suscripción ID {$pago['suscripcion_id']} cancelada por reembolso");
                    }
                    
                    // Cambiar rol del usuario a lector
                    $usuarioModel->cambiarRol($pago['usuario_id'], 'lector');
                    writeLog("✓ Usuario ID {$pago['usuario_id']} cambiado a rol 'lector'");
                    
                    // TODO: Enviar email de reembolso
                }
            }
            
            break;
            
        case 'charge.dispute.created':
            writeLog(">>> Procesando: Disputa creada");
            
            if ($chargeId) {
                $pago = $pagoModel->obtenerPorCulqiChargeId($chargeId);
                
                if ($pago) {
                    writeLog("⚠️ ALERTA: Disputa creada para Pago ID {$pago['id']}");
                    // TODO: Notificar al equipo de soporte
                    // sendEmailAlertaDisputa($pago);
                }
            }
            
            break;
            
        case 'charge.capture':
            writeLog(">>> Procesando: Cargo capturado (pre-autorizado)");
            // Para pagos que fueron pre-autorizados y luego capturados
            break;
            
        default:
            writeLog("⚠️ Evento no manejado: $eventType");
            writeLog("Datos del evento: " . json_encode($eventData));
            break;
    }
    
    // Guardar payload completo en metadata del pago
    if ($chargeId) {
        $pago = $pagoModel->obtenerPorCulqiChargeId($chargeId);
        if ($pago) {
            $pagoModel->actualizarMetadata($pago['id'], $payload);
            writeLog("✓ Metadata actualizada para Pago ID {$pago['id']}");
        }
    }
    
    writeLog("===== WEBHOOK PROCESADO CORRECTAMENTE =====\n");
    
    // Responder 200 OK a Culqi
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'message' => 'Webhook processed',
        'event_type' => $eventType,
        'charge_id' => $chargeId
    ]);
    
} catch (Exception $e) {
    writeLog("❌ ERROR CRÍTICO: " . $e->getMessage());
    writeLog("Stack trace: " . $e->getTraceAsString());
    writeLog("===== WEBHOOK ERROR =====\n");
    
    // Responder 500 para que Culqi reintente
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Internal server error'
    ]);
}

/**
 * Función auxiliar para enviar email de confirmación
 */
function sendEmailConfirmacion($usuario_id) {
    // TODO: Implementar con PHPMailer
    writeLog("Email de confirmación pendiente para usuario ID: $usuario_id");
}

/**
 * Función auxiliar para enviar email de pago fallido
 */
function sendEmailPagoFallido($usuario_id, $eventData) {
    // TODO: Implementar con PHPMailer
    $razon = $eventData['failure_message'] ?? 'Desconocida';
    writeLog("Email de pago fallido pendiente para usuario ID: $usuario_id (Razón: $razon)");
}

/**
 * Función auxiliar para enviar alerta de disputa
 */
function sendEmailAlertaDisputa($pago) {
    // TODO: Enviar email al equipo de soporte
    writeLog("Alerta de disputa enviada al equipo de soporte para pago ID: {$pago['id']}");
}
?>
