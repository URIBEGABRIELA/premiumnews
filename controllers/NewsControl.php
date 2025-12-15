<?php
/**
 * NewsControl - Controlador de noticias
 * Portada, detalle, categorías
 */

require_once __DIR__ . '/../models/NoticiaModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../models/SuscripcionModel.php';

class NewsControl {
    private $noticiaModel;
    private $categoriaModel;
    private $suscripcionModel;

    public function __construct() {
        $this->noticiaModel = new NoticiaModel();
        $this->categoriaModel = new CategoriaModel();
        $this->suscripcionModel = new SuscripcionModel();
    }

    /**
     * Portada - Listado de noticias
     */
    public function portada() {
        $noticias = $this->noticiaModel->listar();
        $categorias = $this->categoriaModel->listar();
        
        include __DIR__ . '/../views/noticias/portada.php';
    }

    /**
     * Detalle de una noticia con control de paywall
     */
    public function detalle() {
        if (!isset($_GET['id'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $id = (int)$_GET['id'];
        $noticia = $this->noticiaModel->obtenerPorId($id);

        if (!$noticia) {
            http_response_code(404);
            include __DIR__ . '/../views/errors/404.php';
            exit;
        }

        // Verificar acceso si es noticia premium
        $tieneAcceso = true;
        if ($noticia['tipo'] === 'premium') {
            $usuario_id = $_SESSION['usuario_id'] ?? null;
            $tieneAcceso = $this->suscripcionModel->verificarAcceso($usuario_id, $id);

            if (!$tieneAcceso) {
                // Mostrar paywall
                $mostrarPaywall = true;
                include __DIR__ . '/../views/noticias/detalle.php';
                return;
            }
        }

        // Incrementar contador de visitas
        $this->noticiaModel->incrementarVisitas($id);

        // Registrar lectura para usuarios logueados
        if (isset($_SESSION['usuario_id'])) {
            $this->registrarLectura($id, $_SESSION['usuario_id']);
        }

        $mostrarPaywall = false;
        include __DIR__ . '/../views/noticias/detalle.php';
    }

    /**
     * Noticias por categoría
     */
    public function categoria() {
        if (!isset($_GET['id'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $categoria_id = (int)$_GET['id'];
        $categoria = $this->categoriaModel->obtenerPorId($categoria_id);
        
        if (!$categoria) {
            http_response_code(404);
            include __DIR__ . '/../views/errors/404.php';
            exit;
        }

        $noticias = $this->noticiaModel->listarPorCategoria($categoria_id);
        $categorias = $this->categoriaModel->listar();
        
        include __DIR__ . '/../views/noticias/categoria.php';
    }

    /**
     * Buscar noticias
     */
    public function buscar() {
        $query = $_GET['q'] ?? '';
        $query = htmlspecialchars($query, ENT_QUOTES, 'UTF-8');

        if (strlen($query) < 3) {
            $_SESSION['mensaje'] = 'La búsqueda debe tener al menos 3 caracteres';
            $_SESSION['tipo_mensaje'] = 'warning';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $noticias = $this->noticiaModel->buscar($query);
        $categorias = $this->categoriaModel->listar();
        
        include __DIR__ . '/../views/noticias/buscar.php';
    }

    /**
     * Registrar lectura de artículo
     */
    private function registrarLectura($noticia_id, $usuario_id) {
        try {
            $pdo = Conexion::getConexion();
            
            $sql = "INSERT INTO lecturas_gratuitas (usuario_id, cookie_id, noticia_id, ip_address) 
                    VALUES (:usuario_id, :cookie_id, :noticia_id, :ip_address)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':usuario_id' => $usuario_id,
                ':cookie_id' => session_id(),
                ':noticia_id' => $noticia_id,
                ':ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'
            ]);
        } catch (Exception $e) {
            error_log("Error al registrar lectura: " . $e->getMessage());
        }
    }
}
?>
