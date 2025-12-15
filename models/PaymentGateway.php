<?php
/**
 * PaymentGateway - Integración completa con Culqi API
 * Maneja cargos, verificación de pagos y webhooks
 */

require_once __DIR__ . '/../config/constants.php';

class PaymentGateway {
    private $secretKey;
    private $publicKey;
    private $apiUrl;

    public function __construct() {
        $this->secretKey = CULQI_SECRET_KEY;
        $this->publicKey = CULQI_PUBLIC_KEY;
        $this->apiUrl = (PAYMENT_MODE === 'live') 
            ? 'https://api.culqi.com/v2' 
            : 'https://api.culqi.com/v2'; // Mismo endpoint para test/live
    }

    /**
     * Crear cargo en Culqi
     * @param string $tokenId - Token generado en frontend
     * @param int $amount - Monto en céntimos (ej: 990 = S/.9.90)
     * @param string $email - Email del cliente
     * @param string $description - Descripción del cargo
     * @return object|false - Objeto de respuesta de Culqi o false
     */
    public function crearCargo($tokenId, $amount, $email, $description) {
        try {
            $data = [
                'amount' => $amount,
                'currency_code' => 'PEN',
                'email' => $email,
                'source_id' => $tokenId,
                'description' => $description,
                'metadata' => [
                    'order_id' => uniqid('ORD-'),
                    'timestamp' => date('Y-m-d H:i:s')
                ]
            ];

            $response = $this->makeRequest('POST', '/charges', $data);
            
            if ($response && isset($response->id)) {
                return $response;
            }
            
            error_log("Culqi crear cargo error: " . json_encode($response));
            return false;

        } catch (Exception $e) {
            error_log("PaymentGateway::crearCargo() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar estado de un pago
     * @param string $chargeId - ID del cargo en Culqi
     * @return object|false
     */
    public function verificarPago($chargeId) {
        try {
            $response = $this->makeRequest('GET', '/charges/' . $chargeId);
            return $response ?: false;
        } catch (Exception $e) {
            error_log("PaymentGateway::verificarPago() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear reembolso
     * @param string $chargeId - ID del cargo a reembolsar
     * @param int $amount - Monto en céntimos (null = total)
     * @param string $reason - Motivo del reembolso
     * @return object|false
     */
    public function crearReembolso($chargeId, $amount = null, $reason = 'solicitud del cliente') {
        try {
            $data = [
                'charge_id' => $chargeId,
                'amount' => $amount,
                'reason' => $reason
            ];

            $response = $this->makeRequest('POST', '/refunds', $data);
            return $response ?: false;

        } catch (Exception $e) {
            error_log("PaymentGateway::crearReembolso() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Procesar webhook de Culqi
     * @param string $payload - JSON payload del webhook
     * @param string $signature - Firma HMAC del header
     * @return bool
     */
    public function procesarWebhook($payload, $signature) {
        try {
            // Verificar firma HMAC
            $expectedSignature = hash_hmac('sha256', $payload, CULQI_WEBHOOK_SECRET);
            
            if (!hash_equals($expectedSignature, $signature)) {
                error_log("Webhook: Firma inválida");
                return false;
            }

            $data = json_decode($payload, true);
            
            if (!$data || !isset($data['type'])) {
                error_log("Webhook: Payload inválido");
                return false;
            }

            // Log del evento
            $this->logWebhook($data);
            
            return true;

        } catch (Exception $e) {
            error_log("PaymentGateway::procesarWebhook() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener clave pública
     * @return string
     */
    public function getPublicKey() {
        return $this->publicKey;
    }

    /**
     * Hacer petición HTTP a Culqi API
     * @param string $method - GET, POST, DELETE
     * @param string $endpoint - Ruta del endpoint
     * @param array $data - Datos a enviar (para POST)
     * @return object|false
     */
    private function makeRequest($method, $endpoint, $data = null) {
        $url = $this->apiUrl . $endpoint;
        
        $headers = [
            'Authorization: Bearer ' . $this->secretKey,
            'Content-Type: application/json'
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            error_log("CURL Error: $error");
            return false;
        }

        if ($httpCode < 200 || $httpCode >= 300) {
            error_log("Culqi API Error - HTTP $httpCode: $response");
            return false;
        }

        return json_decode($response);
    }

    /**
     * Registrar webhook en logs
     * @param array $data
     */
    private function logWebhook($data) {
        $logFile = ROOT_PATH . '/logs/webhooks.log';
        $logDir = dirname($logFile);

        if (!file_exists($logDir)) {
            mkdir($logDir, 0755, true);
        }

        $timestamp = date('Y-m-d H:i:s');
        $eventType = $data['type'] ?? 'unknown';
        $chargeId = $data['id'] ?? 'N/A';
        
        $logEntry = "[$timestamp] Event: $eventType | Charge: $chargeId" . PHP_EOL;
        file_put_contents($logFile, $logEntry, FILE_APPEND);
    }

    /**
     * Obtener lista de cargos con filtros
     * @param array $filters - Filtros opcionales (limit, date_from, date_to)
     * @return array|false
     */
    public function listarCargos($filters = []) {
        try {
            $query = http_build_query($filters);
            $endpoint = '/charges' . ($query ? '?' . $query : '');
            
            $response = $this->makeRequest('GET', $endpoint);
            return $response ? $response->data : false;

        } catch (Exception $e) {
            error_log("PaymentGateway::listarCargos() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Validar credenciales de Culqi
     * @return bool
     */
    public function validarCredenciales() {
        if (empty($this->secretKey) || empty($this->publicKey)) {
            return false;
        }

        // Intentar hacer una petición simple para validar
        $response = $this->makeRequest('GET', '/charges?limit=1');
        return $response !== false;
    }
}
?>
