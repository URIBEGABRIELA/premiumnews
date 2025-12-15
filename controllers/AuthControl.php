<?php
/**
 * AuthControl - Autenticación de usuarios
 * Login, registro, logout
 */

require_once __DIR__ . '/../models/UsuarioModel.php';
require_once __DIR__ . '/../middleware/AuthMiddleware.php';

class AuthControl {
    private $usuarioModel;
    private $authMiddleware;

    public function __construct() {
        $this->usuarioModel = new UsuarioModel();
        $this->authMiddleware = new AuthMiddleware();
    }

    /**
     * Mostrar formulario de login
     */
    public function login() {
        // Si ya está logueado, redirigir
        $this->authMiddleware->verificarNoAuth();
        
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];

            $usuario = $this->usuarioModel->login($email, $password);

            if ($usuario) {
                // Iniciar sesión
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['nombre'] = $usuario['nombre'];
                $_SESSION['email'] = $usuario['email'];
                $_SESSION['rol'] = $usuario['rol'];

                // Redirigir según rol
                if ($usuario['rol'] === 'admin' || $usuario['rol'] === 'redactor') {
                    header('Location: ' . BASE_URL . '/index.php?controlador=admin&accion=dashboard');
                } else {
                    header('Location: ' . BASE_URL . '/index.php');
                }
                exit;
            } else {
                $_SESSION['mensaje'] = 'Credenciales incorrectas';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }

        include __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Registro de nuevos usuarios
     */
    public function register() {
        // Si ya está logueado, redirigir
        $this->authMiddleware->verificarNoAuth();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $nombre = htmlspecialchars($_POST['nombre'], ENT_QUOTES, 'UTF-8');
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'];
            $password_confirm = $_POST['password_confirm'];

            // Validaciones
            if (strlen($password) < MIN_PASSWORD_LENGTH) {
                $_SESSION['mensaje'] = 'La contraseña debe tener al menos ' . MIN_PASSWORD_LENGTH . ' caracteres';
                $_SESSION['tipo_mensaje'] = 'error';
                include __DIR__ . '/../views/auth/register.php';
                return;
            }

            if ($password !== $password_confirm) {
                $_SESSION['mensaje'] = 'Las contraseñas no coinciden';
                $_SESSION['tipo_mensaje'] = 'error';
                include __DIR__ . '/../views/auth/register.php';
                return;
            }

            // Crear usuario
            if ($this->usuarioModel->crear($nombre, $email, $password)) {
                $_SESSION['mensaje'] = 'Registro exitoso. Por favor inicia sesión';
                $_SESSION['tipo_mensaje'] = 'success';
                header('Location: ' . BASE_URL . '/index.php?controlador=auth&accion=login');
                exit;
            } else {
                $_SESSION['mensaje'] = 'Error al registrar usuario. El email puede estar en uso';
                $_SESSION['tipo_mensaje'] = 'error';
            }
        }

        include __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Cerrar sesión
     */
    public function logout() {
        session_start();
        session_unset();
        session_destroy();
        
        header('Location: ' . BASE_URL . '/index.php');
        exit;
    }
}
?>
