<?php
/**
 * SuscripcionControl - Procesa pagos y suscripciones
 * Integración completa con Culqi
 */

require_once __DIR__ . '/../models/SuscripcionModel.php';
require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../models/PlanModel.php';
require_once __DIR__ . '/../models/PaymentGateway.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class SuscripcionControl {
    private $suscripcionModel;
    private $pagoModel;
    private $planModel;
    private $paymentGateway;
    private $authMiddleware;

    public function __construct() {
        $this->suscripcionModel = new SuscripcionModel();
        $this->pagoModel = new PagoModel();
        $this->planModel = new PlanModel();
        $this->paymentGateway = new PaymentGateway();
        $this->authMiddleware = new AuthMiddleware();
    }

    /**
     * Procesar pago con Culqi
     */
    public function procesarPago() {
        $this->authMiddleware->verificarAuth();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
            exit;
        }

        try {
            // Obtener datos del formulario
            $plan_id = (int)$_POST['plan_id'];
            $periodicidad = $_POST['periodicidad']; // 'mensual' o 'anual'
            $token = $_POST['token']; // Token de Culqi generado en frontend

            // Validar plan
            $plan = $this->planModel->obtenerPorId($plan_id);
            if (!$plan) {
                throw new Exception("Plan no encontrado");
            }

            // Calcular monto según periodicidad
            $monto = ($periodicidad === 'anual') ? $plan['precio_anual'] : $plan['precio_mensual'];
            $montoCentimos = (int)($monto * 100); // Culqi requiere monto en céntimos

            // Calcular fecha de vencimiento
            $fecha_vencimiento = ($periodicidad === 'anual') 
                ? date('Y-m-d', strtotime('+1 year'))
                : date('Y-m-d', strtotime('+1 month'));

            // Crear cargo en Culqi
            $descripcion = "Suscripción {$plan['nombre']} - {$periodicidad}";
            $cargo = $this->paymentGateway->crearCargo(
                $token,
                $montoCentimos,
                $_SESSION['email'],
                $descripcion
            );

            if (!$cargo || !isset($cargo->id)) {
                throw new Exception("Error al procesar el pago con Culqi");
            }

            // Crear suscripción
            $suscripcion_id = $this->suscripcionModel->crear(
                $_SESSION['usuario_id'],
                $plan_id,
                $fecha_vencimiento,
                $periodicidad
            );

            if (!$suscripcion_id) {
                throw new Exception("Error al crear la suscripción");
            }

            // Registrar pago
            $pago_registrado = $this->pagoModel->crear(
                $suscripcion_id,
                $_SESSION['usuario_id'],
                $monto,
                'culqi',
                $cargo->id,
                'exitoso',
                json_encode($cargo)
            );

            if (!$pago_registrado) {
                throw new Exception("Error al registrar el pago");
            }

            // Actualizar rol del usuario a suscriptor
            $this->actualizarRolUsuario($_SESSION['usuario_id'], 'suscriptor');
            $_SESSION['rol'] = 'suscriptor';

            // Redirigir a confirmación
            $_SESSION['mensaje'] = '¡Pago exitoso! Tu suscripción está activa';
            $_SESSION['tipo_mensaje'] = 'success';
            header('Location: ' . BASE_URL . '/index.php?controlador=suscripcion&accion=confirmacion&pago_id=' . $cargo->id);
            exit;

        } catch (Exception $e) {
            error_log("Error en procesarPago: " . $e->getMessage());
            $_SESSION['mensaje'] = 'Error al procesar el pago: ' . $e->getMessage();
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
            exit;
        }
    }

    /**
     * Página de confirmación de pago
     */
    public function confirmacion() {
        $this->authMiddleware->verificarAuth();

        if (!isset($_GET['pago_id'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $pago_id = htmlspecialchars($_GET['pago_id'], ENT_QUOTES, 'UTF-8');
        
        // Verificar el pago con Culqi
        $pago = $this->paymentGateway->verificarPago($pago_id);
        
        $suscripcion = $this->suscripcionModel->obtenerSuscripcionActiva($_SESSION['usuario_id']);

        include __DIR__ . '/../views/suscripciones/confirmacion.php';
    }

    /**
     * Webhook de Culqi para recibir notificaciones
     */
    public function webhook() {
        // Obtener payload y firma
        $payload = file_get_contents('php://input');
        $firma = $_SERVER['HTTP_X_CULQI_SIGNATURE'] ?? '';

        // Procesar webhook
        if ($this->paymentGateway->procesarWebhook($payload, $firma)) {
            $data = json_decode($payload, true);
            
            // Actualizar estado del pago según evento
            if ($data['type'] === 'charge.succeeded') {
                $this->pagoModel->actualizarEstado($data['id'], 'exitoso');
            } elseif ($data['type'] === 'charge.failed') {
                $this->pagoModel->actualizarEstado($data['id'], 'rechazado');
            }

            http_response_code(200);
            echo json_encode(['status' => 'ok']);
        } else {
            http_response_code(400);
            echo json_encode(['status' => 'error', 'message' => 'Invalid signature']);
        }
        exit;
    }

    /**
     * Obtener clave pública de Culqi (para frontend)
     */
    public function getCulqiPublicKey() {
        header('Content-Type: application/json');
        echo json_encode([
            'publicKey' => $this->paymentGateway->getPublicKey()
        ]);
        exit;
    }

    /**
     * Actualizar rol del usuario
     */
    private function actualizarRolUsuario($usuario_id, $nuevo_rol) {
        try {
            require_once __DIR__ . '/../models/UsuarioModel.php';
            $usuarioModel = new UsuarioModel();
            $usuarioModel->cambiarRol($usuario_id, $nuevo_rol);
        } catch (Exception $e) {
            error_log("Error al actualizar rol: " . $e->getMessage());
        }
    }
}
?>
