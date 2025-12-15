<?php
/**
 * PlanControl - Controlador de planes de suscripción
 * Listado de planes y checkout
 */

require_once __DIR__ . '/../models/PlanModel.php';
require_once __DIR__ . '/../models/SuscripcionModel.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class PlanControl {
    private $planModel;
    private $suscripcionModel;
    private $authMiddleware;

    public function __construct() {
        $this->planModel = new PlanModel();
        $this->suscripcionModel = new SuscripcionModel();
        $this->authMiddleware = new AuthMiddleware();
    }

    /**
     * Listar todos los planes disponibles
     */
    public function listarPlanes() {
        $planes = $this->planModel->listar();
        
        // Si el usuario está logueado, obtener su plan actual
        $planActual = null;
        if (isset($_SESSION['usuario_id'])) {
            $suscripcion = $this->suscripcionModel->obtenerSuscripcionActiva($_SESSION['usuario_id']);
            if ($suscripcion) {
                $planActual = $suscripcion['plan_id'];
            }
        }
        
        include __DIR__ . '/../views/suscripciones/planes.php';
    }

    /**
     * Formulario de checkout para un plan
     */
    public function checkout() {
        // Verificar que el usuario esté logueado
        $this->authMiddleware->verificarAuth();

        if (!isset($_GET['plan_id'])) {
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
            exit;
        }

        $plan_id = (int)$_GET['plan_id'];
        $plan = $this->planModel->obtenerPorId($plan_id);

        if (!$plan) {
            $_SESSION['mensaje'] = 'Plan no encontrado';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
            exit;
        }

        // Verificar si ya tiene suscripción activa
        $suscripcionActiva = $this->suscripcionModel->obtenerSuscripcionActiva($_SESSION['usuario_id']);
        if ($suscripcionActiva) {
            $_SESSION['mensaje'] = 'Ya tienes una suscripción activa. Cancela primero tu plan actual.';
            $_SESSION['tipo_mensaje'] = 'warning';
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=miSuscripcion');
            exit;
        }

        include __DIR__ . '/../views/suscripciones/checkout.php';
    }

    /**
     * Ver mi suscripción actual
     */
    public function miSuscripcion() {
        $this->authMiddleware->verificarAuth();

        $suscripcion = $this->suscripcionModel->obtenerSuscripcionActiva($_SESSION['usuario_id']);
        
        if (!$suscripcion) {
            $_SESSION['mensaje'] = 'No tienes una suscripción activa';
            $_SESSION['tipo_mensaje'] = 'info';
            header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
            exit;
        }

        include __DIR__ . '/../views/suscripciones/mi-suscripcion.php';
    }

    /**
     * Cancelar suscripción
     */
    public function cancelar() {
        $this->authMiddleware->verificarAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $suscripcion = $this->suscripcionModel->obtenerSuscripcionActiva($_SESSION['usuario_id']);

            if ($suscripcion) {
                if ($this->suscripcionModel->cancelar($suscripcion['id'])) {
                    $_SESSION['mensaje'] = 'Suscripción cancelada correctamente';
                    $_SESSION['tipo_mensaje'] = 'success';
                } else {
                    $_SESSION['mensaje'] = 'Error al cancelar la suscripción';
                    $_SESSION['tipo_mensaje'] = 'error';
                }
            }
        }

        header('Location: ' . BASE_URL . '/index.php?controlador=plan&accion=listarPlanes');
        exit;
    }

    /**
     * ADMIN: Crear nuevo plan
     */
    public function crearPlan() {
        $this->authMiddleware->verificarAuth();
        
        // Solo admin puede crear planes
        if ($_SESSION['rol'] !== 'admin') {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = htmlspecialchars($_POST['nombre'], ENT_QUOTES, 'UTF-8');
            $precio_mensual = (float)$_POST['precio_mensual'];
            $precio_anual = (float)$_POST['precio_anual'];
            $descripcion = htmlspecialchars($_POST['descripcion'], ENT_QUOTES, 'UTF-8');
            $limite_articulos = $_POST['limite_articulos'] === '' ? null : (int)$_POST['limite_articulos'];

            if ($this->planModel->crear($nombre, $precio_mensual, $precio_anual, $descripcion, $limite_articulos)) {
                $_SESSION['mensaje'] = 'Plan creado correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
                header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=dashboard');
                exit;
            } else {
                $_SESSION['mensaje'] = 'Error al crear el plan';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }

        include __DIR__ . '/../views/admin/crear-plan.php';
    }
}
?>
