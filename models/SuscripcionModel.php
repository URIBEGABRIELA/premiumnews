<?php
/**
 * SuscripcionModel - Gestión de suscripciones y control de acceso
 * VERSIÓN CORREGIDA Y COMPLETA
 */

require_once __DIR__ . '/Conexion.php';

class SuscripcionModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Crear nueva suscripción
     * @param int $usuario_id
     * @param int $plan_id
     * @param string $fecha_vencimiento
     * @param string $periodicidad
     * @return int|false - ID de suscripción creada o false
     */
    public function crear($usuario_id, $plan_id, $fecha_vencimiento, $periodicidad = 'mensual') {
        try {
            $sql = "INSERT INTO suscripciones (usuario_id, plan_id, fecha_inicio, fecha_vencimiento, periodicidad, estado, auto_renovacion)
                    VALUES (:usuario_id, :plan_id, CURDATE(), :fecha_vencimiento, :periodicidad, 'activo', 1)";
            
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([
                ':usuario_id' => $usuario_id,
                ':plan_id' => $plan_id,
                ':fecha_vencimiento' => $fecha_vencimiento,
                ':periodicidad' => $periodicidad
            ]);
            
            return $resultado ? (int)$this->pdo->lastInsertId() : false;
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener suscripción activa de un usuario
     * @param int $usuario_id
     * @return array|null
     */
    public function obtenerSuscripcionActiva($usuario_id) {
        try {
            $sql = "SELECT s.*, p.nombre as plan_nombre, p.precio_mensual, p.precio_anual, p.limite_articulos, p.acceso_archivo, p.acceso_club
                    FROM suscripciones s
                    INNER JOIN planes p ON s.plan_id = p.id
                    WHERE s.usuario_id = :usuario_id
                    AND s.estado = 'activo'
                    AND s.fecha_vencimiento >= CURDATE()
                    ORDER BY s.fecha_vencimiento DESC
                    LIMIT 1";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':usuario_id' => $usuario_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::obtenerSuscripcionActiva() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Obtener suscripción por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT s.*, p.nombre as plan_nombre, u.nombre as usuario_nombre, u.email as usuario_email
                    FROM suscripciones s
                    INNER JOIN planes p ON s.plan_id = p.id
                    INNER JOIN usuarios u ON s.usuario_id = u.id
                    WHERE s.id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar todas las suscripciones
     * @return array
     */
    public function listarTodas(): array {
        try {
            $sql = "SELECT s.*, p.nombre as plan_nombre, u.nombre as usuario_nombre, u.email as usuario_email
                    FROM suscripciones s
                    INNER JOIN planes p ON s.plan_id = p.id
                    INNER JOIN usuarios u ON s.usuario_id = u.id
                    ORDER BY s.created_at DESC";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::listarTodas() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * MÉTODO CRÍTICO: Verificar si usuario tiene acceso a una noticia
     * @param int|null $usuario_id
     * @param int $noticia_id
     * @return bool
     */
    public function verificarAcceso($usuario_id, $noticia_id): bool {
        try {
            // 1. Obtener tipo de noticia
            $sqlNoticia = "SELECT tipo FROM noticias WHERE id = :noticia_id";
            $stmtNoticia = $this->pdo->prepare($sqlNoticia);
            $stmtNoticia->execute([':noticia_id' => $noticia_id]);
            $noticia = $stmtNoticia->fetch(PDO::FETCH_ASSOC);

            if (!$noticia) {
                return false;
            }

            // 2. Si es gratuita, todos tienen acceso
            if ($noticia['tipo'] === 'gratuito') {
                return true;
            }

            // 3. Si es premium y no hay usuario, denegar
            if (!$usuario_id) {
                return false;
            }

            // 4. Verificar suscripción activa
            $sqlSuscripcion = "SELECT s.*, p.limite_articulos
                               FROM suscripciones s
                               INNER JOIN planes p ON s.plan_id = p.id
                               WHERE s.usuario_id = :usuario_id
                               AND s.estado = 'activo'
                               AND s.fecha_vencimiento >= CURDATE()
                               ORDER BY s.fecha_vencimiento DESC
                               LIMIT 1";
            
            $stmtSuscripcion = $this->pdo->prepare($sqlSuscripcion);
            $stmtSuscripcion->execute([':usuario_id' => $usuario_id]);
            $suscripcion = $stmtSuscripcion->fetch(PDO::FETCH_ASSOC);

            if (!$suscripcion) {
                return false;
            }

            // 5. Si es plan ilimitado, acceso total
            if ($suscripcion['limite_articulos'] === null) {
                return true;
            }

            // 6. Verificar límite de artículos leídos
            $articulosLeidos = $this->contarArticulosLeidosMes($usuario_id);
            return $articulosLeidos < $suscripcion['limite_articulos'];

        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::verificarAcceso() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Contar artículos leídos en el mes actual
     * @param int $usuario_id
     * @return int
     */
    private function contarArticulosLeidosMes($usuario_id): int {
        try {
            $sql = "SELECT COUNT(DISTINCT noticia_id) as total
                    FROM lecturas_gratuitas
                    WHERE usuario_id = :usuario_id
                    AND MONTH(fecha_lectura) = MONTH(CURDATE())
                    AND YEAR(fecha_lectura) = YEAR(CURDATE())";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':usuario_id' => $usuario_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)($resultado['total'] ?? 0);
        } catch (PDOException $e) {
            error_log("Error en contarArticulosLeidosMes() - " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Cancelar suscripción
     * @param int $suscripcion_id
     * @return bool
     */
    public function cancelar($suscripcion_id): bool {
        try {
            $sql = "UPDATE suscripciones 
                    SET estado = 'cancelado', auto_renovacion = 0 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $suscripcion_id]);
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::cancelar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Renovar suscripción
     * @param int $suscripcion_id
     * @param string $nueva_fecha_vencimiento
     * @return bool
     */
    public function renovar($suscripcion_id, $nueva_fecha_vencimiento): bool {
        try {
            $sql = "UPDATE suscripciones 
                    SET fecha_vencimiento = :nueva_fecha, estado = 'activo' 
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $suscripcion_id,
                ':nueva_fecha' => $nueva_fecha_vencimiento
            ]);
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::renovar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Marcar suscripciones vencidas (ejecutar con CRON diario)
     * @return int - Número de suscripciones marcadas como vencidas
     */
    public function marcarVencidas(): int {
        try {
            $sql = "UPDATE suscripciones 
                    SET estado = 'vencido' 
                    WHERE estado = 'activo' 
                    AND fecha_vencimiento < CURDATE()";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            
            return $stmt->rowCount();
        } catch (PDOException $e) {
            error_log("Error en SuscripcionModel::marcarVencidas() - " . $e->getMessage());
            return 0;
        }
    }
}
?>
