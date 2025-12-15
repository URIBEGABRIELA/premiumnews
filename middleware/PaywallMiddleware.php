<?php
require_once '../models/SuscripcionModel.php';

class PaywallMiddleware {
    private $suscripcionModel;

    public function __construct() {
        $this->suscripcionModel = new SuscripcionModel();
    }

    public function verificarAcceso($noticia_id, $usuario_id) {
        $acceso = $this->suscripcionModel->verificarAcceso($usuario_id, $noticia_id);
        if ($acceso) {
            return true;
        }

        return false; // Si no tiene acceso, devolver false
    }
}
?>
