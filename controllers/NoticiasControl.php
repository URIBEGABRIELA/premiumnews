<?php
/**
 * NoticiaControl - CRUD de noticias para redactores
 * Crear, editar, eliminar noticias
 */

require_once __DIR__ . '/../models/NoticiaModel.php';
require_once __DIR__ . '/../models/CategoriaModel.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';
require_once __DIR__ . '/../middleware/RoleMiddleware.php';

class NoticiaControl {
    private $noticiaModel;
    private $categoriaModel;
    private $authMiddleware;
    private $roleMiddleware;

    public function __construct() {
        $this->noticiaModel = new NoticiaModel();
        $this->categoriaModel = new CategoriaModel();
        $this->authMiddleware = new AuthMiddleware();
        $this->roleMiddleware = new RoleMiddleware();
    }

    /**
     * Formulario para crear noticia
     */
    public function crear() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRoles(['admin', 'redactor']);

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = htmlspecialchars($_POST['titulo'], ENT_QUOTES, 'UTF-8');
            $bajada = htmlspecialchars($_POST['bajada'], ENT_QUOTES, 'UTF-8');
            $contenido = htmlspecialchars($_POST['contenido'], ENT_QUOTES, 'UTF-8');
            $categoria_id = (int)$_POST['categoria_id'];
            $tipo = $_POST['tipo'];
            $imagen_principal = null; // TODO: Manejar upload de imagen

            if ($this->noticiaModel->crear($titulo, $bajada, $contenido, $categoria_id, $_SESSION['usuario_id'], $tipo, $imagen_principal)) {
                $_SESSION['mensaje'] = 'Noticia creada exitosamente';
                $_SESSION['tipo_mensaje'] = 'success';
                header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=dashboard');
                exit;
            } else {
                $_SESSION['mensaje'] = 'Error al crear la noticia';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }

        $categorias = $this->categoriaModel->listar();
        include __DIR__ . '/../views/noticias/crear.php';
    }

    /**
     * Editar noticia existente
     */
    public function editar() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRoles(['admin', 'redactor']);

        if (!isset($_GET['id'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $id = (int)$_GET['id'];
        $noticia = $this->noticiaModel->obtenerPorId($id);

        if (!$noticia) {
            $_SESSION['mensaje'] = 'Noticia no encontrada';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=gestionarNoticias');
            exit;
        }

        // Solo admin puede editar cualquier noticia, redactor solo las suyas
        if ($_SESSION['rol'] !== 'admin' && $noticia['redactor_id'] != $_SESSION['usuario_id']) {
            $_SESSION['mensaje'] = 'No tienes permiso para editar esta noticia';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titulo = htmlspecialchars($_POST['titulo'], ENT_QUOTES, 'UTF-8');
            $bajada = htmlspecialchars($_POST['bajada'], ENT_QUOTES, 'UTF-8');
            $contenido = htmlspecialchars($_POST['contenido'], ENT_QUOTES, 'UTF-8');
            $categoria_id = (int)$_POST['categoria_id'];
            $tipo = $_POST['tipo'];

            if ($this->noticiaModel->actualizar($id, $titulo, $bajada, $contenido, $categoria_id, $tipo)) {
                $_SESSION['mensaje'] = 'Noticia actualizada correctamente';
                $_SESSION['tipo_mensaje'] = 'success';
                header('Location: ' . BASE_URL . '/index.php?controlador=news&accion=detalle&id=' . $id);
                exit;
            } else {
                $_SESSION['mensaje'] = 'Error al actualizar la noticia';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }

        $categorias = $this->categoriaModel->listar();
        include __DIR__ . '/../views/noticias/editar.php';
    }

    /**
     * Eliminar noticia
     */
    public function eliminar() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRoles(['admin', 'redactor']);

        if (!isset($_GET['id'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $id = (int)$_GET['id'];
        $noticia = $this->noticiaModel->obtenerPorId($id);

        if (!$noticia) {
            $_SESSION['mensaje'] = 'Noticia no encontrada';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        // Solo admin puede eliminar cualquier noticia, redactor solo las suyas
        if ($_SESSION['rol'] !== 'admin' && $noticia['redactor_id'] != $_SESSION['usuario_id']) {
            $_SESSION['mensaje'] = 'No tienes permiso para eliminar esta noticia';
            $_SESSION['tipo_mensaje'] = 'error';
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        if ($this->noticiaModel->eliminar($id)) {
            $_SESSION['mensaje'] = 'Noticia eliminada correctamente';
            $_SESSION['tipo_mensaje'] = 'success';
        } else {
            $_SESSION['mensaje'] = 'Error al eliminar la noticia';
            $_SESSION['tipo_mensaje'] = 'error';
        }

        header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=gestionarNoticias');
        exit;
    }

    /**
     * Publicar/despublicar noticia
     */
    public function cambiarEstado() {
        $this->authMiddleware->verificarAuth();
        $this->roleMiddleware->verificarRoles(['admin', 'redactor']);

        if (!isset($_GET['id']) || !isset($_GET['estado'])) {
            header('Location: ' . BASE_URL . '/index.php');
            exit;
        }

        $id = (int)$_GET['id'];
        $estado = $_GET['estado'];

        if ($this->noticiaModel->cambiarEstado($id, $estado)) {
            $_SESSION['mensaje'] = 'Estado actualizado correctamente';
            $_SESSION['tipo_mensaje'] = 'success';
        } else {
            $_SESSION['mensaje'] = 'Error al cambiar estado';
            $_SESSION['tipo_mensaje'] = 'error';
        }

        header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=gestionarNoticias');
        exit;
    }
}
?>
