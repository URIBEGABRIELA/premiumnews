<?php
/**
 * PlanModel - Gestión completa de planes de suscripción
 * CRUD completo + métodos auxiliares
 */

require_once __DIR__ . '/Conexion.php';

class PlanModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Listar todos los planes activos
     * @return array
     */
    public function listar(): array {
        try {
            $sql = "SELECT * FROM planes WHERE estado = 'activo' ORDER BY precio_mensual ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en PlanModel::listar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Listar TODOS los planes (incluidos inactivos) - ADMIN
     * @return array
     */
    public function listarTodos(): array {
        try {
            $sql = "SELECT * FROM planes ORDER BY id ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en PlanModel::listarTodos() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener plan por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT * FROM planes WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en PlanModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener plan por nombre
     * @param string $nombre - 'Gratuito', 'Digital', 'Premium'
     * @return array|null
     */
    public function obtenerPorNombre($nombre) {
        try {
            $sql = "SELECT * FROM planes WHERE nombre = :nombre";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':nombre' => $nombre]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en PlanModel::obtenerPorNombre() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Crear nuevo plan
     * @param string $nombre
     * @param float $precio_mensual
     * @param float $precio_anual
     * @param string $descripcion
     * @param int|null $limite_articulos
     * @param bool $acceso_archivo
     * @param bool $acceso_club
     * @return int|false - ID del plan creado o false
     */
    public function crear(
        $nombre, 
        $precio_mensual, 
        $precio_anual, 
        $descripcion, 
        $limite_articulos = null,
        $acceso_archivo = false,
        $acceso_club = false
    ) {
        try {
            $sql = "INSERT INTO planes 
                    (nombre, precio_mensual, precio_anual, descripcion, limite_articulos, acceso_archivo, acceso_club) 
                    VALUES 
                    (:nombre, :precio_mensual, :precio_anual, :descripcion, :limite_articulos, :acceso_archivo, :acceso_club)";
            
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([
                ':nombre' => $nombre,
                ':precio_mensual' => $precio_mensual,
                ':precio_anual' => $precio_anual,
                ':descripcion' => $descripcion,
                ':limite_articulos' => $limite_articulos,
                ':acceso_archivo' => (int)$acceso_archivo,
                ':acceso_club' => (int)$acceso_club
            ]);

            return $resultado ? (int)$this->pdo->lastInsertId() : false;

        } catch (PDOException $e) {
            error_log("Error en PlanModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Actualizar plan existente
     * @param int $id
     * @param array $datos - Array asociativo con campos a actualizar
     * @return bool
     */
    public function actualizar($id, $datos): bool {
        try {
            $campos = [];
            $valores = [':id' => $id];

            // Construir SET dinámicamente
            $camposPermitidos = [
                'nombre', 'precio_mensual', 'precio_anual', 'descripcion', 
                'limite_articulos', 'acceso_archivo', 'acceso_club', 'estado'
            ];

            foreach ($datos as $campo => $valor) {
                if (in_array($campo, $camposPermitidos)) {
                    $campos[] = "$campo = :$campo";
                    $valores[":$campo"] = $valor;
                }
            }

            if (empty($campos)) {
                return false;
            }

            $sql = "UPDATE planes SET " . implode(', ', $campos) . " WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute($valores);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::actualizar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar plan (soft delete - cambiar a inactivo)
     * @param int $id
     * @return bool
     */
    public function eliminar($id): bool {
        try {
            // Verificar que no haya suscripciones activas con este plan
            $sqlVerificar = "SELECT COUNT(*) as total FROM suscripciones 
                            WHERE plan_id = :id AND estado = 'activo'";
            $stmt = $this->pdo->prepare($sqlVerificar);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($resultado['total'] > 0) {
                error_log("No se puede eliminar el plan ID $id: tiene suscripciones activas");
                return false;
            }

            // Soft delete
            $sql = "UPDATE planes SET estado = 'inactivo' WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':id' => $id]);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::eliminar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar permanentemente un plan (CUIDADO - solo para testing)
     * @param int $id
     * @return bool
     */
    public function eliminarPermanente($id): bool {
        try {
            $sql = "DELETE FROM planes WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':id' => $id]);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::eliminarPermanente() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener beneficios de un plan
     * @param int $plan_id
     * @return array
     */
    public function obtenerBeneficios($plan_id): array {
        try {
            $sql = "SELECT * FROM beneficios WHERE plan_id = :plan_id ORDER BY id ASC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':plan_id' => $plan_id]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::obtenerBeneficios() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Agregar beneficio a un plan
     * @param int $plan_id
     * @param string $descripcion
     * @return bool
     */
    public function agregarBeneficio($plan_id, $descripcion): bool {
        try {
            $sql = "INSERT INTO beneficios (plan_id, descripcion) VALUES (:plan_id, :descripcion)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':plan_id' => $plan_id,
                ':descripcion' => $descripcion
            ]);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::agregarBeneficio() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar beneficio
     * @param int $beneficio_id
     * @return bool
     */
    public function eliminarBeneficio($beneficio_id): bool {
        try {
            $sql = "DELETE FROM beneficios WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([':id' => $beneficio_id]);

        } catch (PDOException $e) {
            error_log("Error en PlanModel::eliminarBeneficio() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar suscriptores activos por plan
     * @param int $plan_id
     * @return int
     */
    public function contarSuscriptores($plan_id): int {
        try {
            $sql = "SELECT COUNT(*) as total FROM suscripciones 
                    WHERE plan_id = :plan_id AND estado = 'activo'";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':plan_id' => $plan_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)$resultado['total'];

        } catch (PDOException $e) {
            error_log("Error en PlanModel::contarSuscriptores() - " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtener plan más popular
     * @return array|null
     */
    public function obtenerMasPopular() {
        try {
            $sql = "SELECT p.*, COUNT(s.id) as total_suscriptores 
                    FROM planes p
                    LEFT JOIN suscripciones s ON p.id = s.plan_id AND s.estado = 'activo'
                    WHERE p.estado = 'activo'
                    GROUP BY p.id
                    ORDER BY total_suscriptores DESC
                    LIMIT 1";
            
            $stmt = $this->pdo->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;

        } catch (PDOException $e) {
            error_log("Error en PlanModel::obtenerMasPopular() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Validar si un plan acepta límite de artículos
     * @param int $plan_id
     * @return int|null - Límite o null si es ilimitado
     */
    public function obtenerLimiteArticulos($plan_id) {
        try {
            $sql = "SELECT limite_articulos FROM planes WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $plan_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ? $resultado['limite_articulos'] : null;

        } catch (PDOException $e) {
            error_log("Error en PlanModel::obtenerLimiteArticulos() - " . $e->getMessage());
            return null;
        }
    }
}
?>
