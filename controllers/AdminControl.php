<?php
/**
 * AdminControl - Controlador del panel de administración
 * Gestión de usuarios, noticias, suscripciones y reportes
 */

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../models/NoticiaModel.php';
require_once __DIR__ . '/../models/SuscripcionModel.php';
require_once __DIR__ . '/../models/PagoModel.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../middleware/RoleMiddleware.php';

class AdminControl {
    private $usuarioModel;
    private $noticiaModel;
    private $suscripcionModel;
    private $pagoModel;
    private $authMiddleware;
    private $roleMiddleware;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
        $this->noticiaModel = new NoticiaModel();
        $this->suscripcionModel = new SuscripcionModel();
        $this->pagoModel = new PagoModel();
        $this->authMiddleware = new AuthMiddleware();
        $this->roleMiddleware = new RoleMiddleware();
    }

    /**
     * Dashboard principal del admin
     */
    public function dashboard() {
        // Verificar autenticación y rol admin
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        // Obtener estadísticas
        $totalUsuarios = $this->usuarioModel->contarPorRol();
        $totalNoticias = count($this->noticiaModel->listar());
        $totalSuscriptores = $this->usuarioModel->contarPorRol('suscriptor');
        $ingresosMes = $this->calcularIngresosMensuales();

        // Cargar vista
        $datos = [
            'totalUsuarios' => $totalUsuarios,
            'totalNoticias' => $totalNoticias,
            'totalSuscriptores' => $totalSuscriptores,
            'ingresosMes' => $ingresosMes
        ];

        extract($datos);
        include __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * Gestionar usuarios
     */
    public function gestionarUsuarios() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        $usuarios = $this->usuarioModel->listar();
        include __DIR__ . '/../views/admin/usuarios.php';
    }

    /**
     * Cambiar rol de usuario
     */
    public function cambiarRol() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = (int)$_POST['id'];
            $nuevoRol = htmlspecialchars($_POST['rol'], ENT_QUOTES, 'UTF-8');

            if ($this->usuarioModel->cambiarRol($id, $nuevoRol)) {
                $_SESSION['mensaje'] = 'Rol actualizado correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al actualizar rol';
                $_SESSION['tipo_mensaje'] = 'error';
            }

            header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=gestionarUsuarios');
            exit;
        }
    }

    /**
     * Bloquear/desbloquear usuario
     */
    public function bloquear() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        if (isset($_GET['id'])) {
            $id = (int)$_GET['id'];
            $nuevoEstado = $_GET['estado'] ?? 'bloqueado';

            if ($this->usuarioModel->cambiarEstado($id, $nuevoEstado)) {
                $_SESSION['mensaje'] = 'Estado actualizado correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
            } else {
                $_SESSION['mensaje'] = 'Error al actualizar estado';
                $_SESSION['tipo_mensaje'] = 'error';
            }

            header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=gestionarUsuarios');
            exit;
        }
    }

    /**
     * Gestionar noticias (todas las noticias del sistema)
     */
    public function gestionarNoticias() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        $noticias = $this->noticiaModel->listar();
        include __DIR__ . '/../views/admin/noticias-admin.php';
    }

    /**
     * Gestionar suscripciones
     */
    public function gestionarSuscripciones() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        $suscripciones = $this->suscripcionModel->listarTodas();
        include __DIR__ . '/../views/admin/suscripciones.php';
    }

    /**
     * Ver historial de pagos
     */
    public function verPagos() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        $pagos = $this->pagoModel->listar();
        include __DIR__ . '/../views/admin/pagos.php';
    }

    /**
     * Generar reportes
     */
    public function reportes() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRol('admin');

        $ingresosMensuales = $this->calcularIngresosMensuales();
        $suscripcionesActivas = $this->contarSuscripcionesActivas();
        $noticiasPopulares = $this->noticiaModel->listar();

        $datos = [
            'ingresosMensuales' => $ingresosMensuales,
            'suscripcionesActivas' => $suscripcionesActivas,
            'noticiasPopulares' => $noticiasPopulares
        ];

        extract($datos);
        include __DIR__ . '/../views/admin/reportes.php';
    }

    /**
     * Calcular ingresos mensuales
     * @return float
     */
    private function calcularIngresosMensuales(): float {
        $pagos = $this->pagoModel->listar();
        $total = 0;
        $mesActual = date('Y-m');

        foreach ($pagos as $pago) {
            if (strpos($pago['fecha_pago'], $mesActual) === 0 && $pago['estado'] === 'exitoso') {
                $total += (float)$pago['monto'];
            }
        }

        return $total;
    }

    /**
     * Contar suscripciones activas
     * @return int
     */
    private function contarSuscripcionesActivas(): int {
        $suscripciones = $this->suscripcionModel->listarTodas();
        $activas = 0;

        foreach ($suscripciones as $suscripcion) {
            if ($suscripcion['estado'] === 'activo') {
                $activas++;
            }
        }

        return $activas;
    }
}
?>
