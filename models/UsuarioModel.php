<?php
/**
 * UsuarioModel - Gestión de usuarios
 * CRUD completo + métodos adicionales para AdminControl
 */

require_once __DIR__ . '/Conexion.php';

class UsuarioModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Login de usuario
     * @param string $email
     * @param string $password
     * @return array|false
     */
    public function login($email, $password) {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = :email AND estado = 'activo'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($usuario && password_verify($password, $usuario['password'])) {
                return $usuario;
            }

            return false;
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::login() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crear nuevo usuario
     * @param string $nombre
     * @param string $email
     * @param string $password
     * @param string $rol
     * @return bool
     */
    public function crear($nombre, $email, $password, $rol = 'lector') {
        try {
            $passwordHash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
            
            $sql = "INSERT INTO usuarios (nombre, email, password, rol, estado) 
                    VALUES (:nombre, :email, :password, :rol, 'activo')";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':nombre' => $nombre,
                ':email' => $email,
                ':password' => $passwordHash,
                ':rol' => $rol
            ]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar todos los usuarios
     * @return array
     */
    public function listar(): array {
        try {
            $sql = "SELECT id, nombre, email, rol, estado, created_at 
                    FROM usuarios 
                    ORDER BY created_at DESC";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::listar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener usuario por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT * FROM usuarios WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener usuario por email
     * @param string $email
     * @return array|null
     */
    public function obtenerPorEmail($email) {
        try {
            $sql = "SELECT * FROM usuarios WHERE email = :email";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':email' => $email]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::obtenerPorEmail() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Actualizar usuario
     * @param int $id
     * @param string $nombre
     * @param string $email
     * @return bool
     */
    public function actualizar($id, $nombre, $email): bool {
        try {
            $sql = "UPDATE usuarios 
                    SET nombre = :nombre, email = :email 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':nombre' => $nombre,
                ':email' => $email
            ]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::actualizar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * NUEVO: Cambiar rol de usuario
     * @param int $id
     * @param string $rol
     * @return bool
     */
    public function cambiarRol($id, $rol): bool {
        try {
            $rolesPermitidos = ['admin', 'redactor', 'suscriptor', 'lector'];
            
            if (!in_array($rol, $rolesPermitidos)) {
                return false;
            }

            $sql = "UPDATE usuarios SET rol = :rol WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':rol' => $rol
            ]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::cambiarRol() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * NUEVO: Cambiar estado de usuario (activo/bloqueado)
     * @param int $id
     * @param string $estado
     * @return bool
     */
    public function cambiarEstado($id, $estado): bool {
        try {
            $estadosPermitidos = ['activo', 'bloqueado'];
            
            if (!in_array($estado, $estadosPermitidos)) {
                return false;
            }

            $sql = "UPDATE usuarios SET estado = :estado WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':estado' => $estado
            ]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::cambiarEstado() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * NUEVO: Contar usuarios por rol
     * @param string|null $rol
     * @return int
     */
    public function contarPorRol($rol = null): int {
        try {
            if ($rol) {
                $sql = "SELECT COUNT(*) as total FROM usuarios WHERE rol = :rol";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':rol' => $rol]);
            } else {
                $sql = "SELECT COUNT(*) as total FROM usuarios";
                $stmt = $this->pdo->query($sql);
            }
            
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$resultado['total'];
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::contarPorRol() - " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Cambiar contraseña
     * @param int $id
     * @param string $nuevaPassword
     * @return bool
     */
    public function cambiarPassword($id, $nuevaPassword): bool {
        try {
            $passwordHash = password_hash($nuevaPassword, PASSWORD_BCRYPT, ['cost' => 12]);
            
            $sql = "UPDATE usuarios SET password = :password WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':password' => $passwordHash
            ]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::cambiarPassword() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar usuario
     * @param int $id
     * @return bool
     */
    public function eliminar($id): bool {
        try {
            // No eliminar admin principal
            if ($id === 1) {
                return false;
            }

            $sql = "DELETE FROM usuarios WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::eliminar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Verificar si un email ya existe
     * @param string $email
     * @param int|null $excluir_id
     * @return bool
     */
    public function emailExiste($email, $excluir_id = null): bool {
        try {
            if ($excluir_id) {
                $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = :email AND id != :id";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':email' => $email, ':id' => $excluir_id]);
            } else {
                $sql = "SELECT COUNT(*) as total FROM usuarios WHERE email = :email";
                $stmt = $this->pdo->prepare($sql);
                $stmt->execute([':email' => $email]);
            }
            
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$resultado['total'] > 0;
        } catch (PDOException $e) {
            error_log("Error en UsuarioModel::emailExiste() - " . $e->getMessage());
            return false;
        }
    }
}
?>
