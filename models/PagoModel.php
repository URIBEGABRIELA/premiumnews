<?php
/**
 * PagoModel - Gestión de pagos y transacciones
 * Integrado con Culqi y webhook
 */

require_once __DIR__ . '/Conexion.php';

class PagoModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Crear nuevo registro de pago
     * @param int $usuario_id
     * @param int $suscripcion_id
     * @param float $monto
     * @param string $metodo_pago
     * @param string $culqi_charge_id
     * @param string $culqi_order_id
     * @return int|false - ID del pago creado o false
     */
    public function crear(
        $usuario_id,
        $suscripcion_id,
        $monto,
        $metodo_pago = 'culqi',
        $culqi_charge_id = null,
        $culqi_order_id = null
    ) {
        try {
            $sql = "INSERT INTO pagos 
                    (usuario_id, suscripcion_id, monto, metodo_pago, estado, culqi_charge_id, culqi_order_id, fecha_pago)
                    VALUES 
                    (:usuario_id, :suscripcion_id, :monto, :metodo_pago, 'pendiente', :culqi_charge_id, :culqi_order_id, NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            $resultado = $stmt->execute([
                ':usuario_id' => $usuario_id,
                ':suscripcion_id' => $suscripcion_id,
                ':monto' => $monto,
                ':metodo_pago' => $metodo_pago,
                ':culqi_charge_id' => $culqi_charge_id,
                ':culqi_order_id' => $culqi_order_id
            ]);

            return $resultado ? (int)$this->pdo->lastInsertId() : false;

        } catch (PDOException $e) {
            error_log("Error en PagoModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener pago por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email,
                           s.plan_id, pl.nombre as plan_nombre
                    FROM pagos p
                    INNER JOIN usuarios u ON p.usuario_id = u.id
                    INNER JOIN suscripciones s ON p.suscripcion_id = s.id
                    INNER JOIN planes pl ON s.plan_id = pl.id
                    WHERE p.id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;

        } catch (PDOException $e) {
            error_log("Error en PagoModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * MÉTODO CRÍTICO: Obtener pago por Culqi Charge ID
     * Usado por el webhook para identificar el pago
     * @param string $culqi_charge_id
     * @return array|null
     */
    public function obtenerPorCulqiChargeId($culqi_charge_id) {
        try {
            $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email
                    FROM pagos p
                    INNER JOIN usuarios u ON p.usuario_id = u.id
                    WHERE p.culqi_charge_id = :culqi_charge_id
                    LIMIT 1";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':culqi_charge_id' => $culqi_charge_id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;

        } catch (PDOException $e) {
            error_log("Error en PagoModel::obtenerPorCulqiChargeId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * MÉTODO CRÍTICO: Actualizar estado del pago
     * Usado por el webhook de Culqi
     * @param string $culqi_charge_id
     * @param string $estado - 'exitoso', 'rechazado', 'reembolsado'
     * @return bool
     */
    public function actualizarEstado($culqi_charge_id, $estado): bool {
        try {
            $estadosPermitidos = ['pendiente', 'exitoso', 'rechazado', 'reembolsado'];
            
            if (!in_array($estado, $estadosPermitidos)) {
                error_log("Estado inválido: $estado");
                return false;
            }

            $sql = "UPDATE pagos 
                    SET estado = :estado, 
                        fecha_pago = CASE 
                            WHEN estado = 'pendiente' AND :estado = 'exitoso' THEN NOW()
                            ELSE fecha_pago
                        END
                    WHERE culqi_charge_id = :culqi_charge_id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':culqi_charge_id' => $culqi_charge_id,
                ':estado' => $estado
            ]);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::actualizarEstado() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * MÉTODO CRÍTICO: Actualizar metadata del pago
     * Guarda el JSON completo del webhook
     * @param int $pago_id
     * @param string $metadata_json - JSON string del webhook
     * @return bool
     */
    public function actualizarMetadata($pago_id, $metadata_json): bool {
        try {
            // Validar que sea JSON válido
            if (!is_string($metadata_json)) {
                $metadata_json = json_encode($metadata_json);
            }
            
            json_decode($metadata_json);
            if (json_last_error() !== JSON_ERROR_NONE) {
                error_log("Metadata no es JSON válido");
                return false;
            }

            $sql = "UPDATE pagos SET metadata = :metadata WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':id' => $pago_id,
                ':metadata' => $metadata_json
            ]);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::actualizarMetadata() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar pagos con filtros
     * @param int|null $usuario_id - null = todos los usuarios (admin)
     * @param string|null $estado - null = todos los estados
     * @param int $limite
     * @return array
     */
    public function listar($usuario_id = null, $estado = null, $limite = 100): array {
        try {
            $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email,
                           s.plan_id, pl.nombre as plan_nombre
                    FROM pagos p
                    INNER JOIN usuarios u ON p.usuario_id = u.id
                    INNER JOIN suscripciones s ON p.suscripcion_id = s.id
                    INNER JOIN planes pl ON s.plan_id = pl.id
                    WHERE 1=1";
            
            $params = [];

            if ($usuario_id !== null) {
                $sql .= " AND p.usuario_id = :usuario_id";
                $params[':usuario_id'] = $usuario_id;
            }

            if ($estado !== null) {
                $sql .= " AND p.estado = :estado";
                $params[':estado'] = $estado;
            }

            $sql .= " ORDER BY p.fecha_pago DESC LIMIT :limite";
            
            $stmt = $this->pdo->prepare($sql);
            
            // Bind de parámetros
            foreach ($params as $key => $value) {
                $stmt->bindValue($key, $value);
            }
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::listar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Listar todos los pagos (admin)
     * @return array
     */
    public function listarTodos(): array {
        try {
            $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email,
                           pl.nombre as plan_nombre
                    FROM pagos p
                    INNER JOIN usuarios u ON p.usuario_id = u.id
                    INNER JOIN suscripciones s ON p.suscripcion_id = s.id
                    INNER JOIN planes pl ON s.plan_id = pl.id
                    ORDER BY p.created_at DESC";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::listarTodos() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener historial de pagos de un usuario
     * @param int $usuario_id
     * @return array
     */
    public function historialUsuario($usuario_id): array {
        try {
            $sql = "SELECT p.*, pl.nombre as plan_nombre, s.periodicidad
                    FROM pagos p
                    INNER JOIN suscripciones s ON p.suscripcion_id = s.id
                    INNER JOIN planes pl ON s.plan_id = pl.id
                    WHERE p.usuario_id = :usuario_id
                    ORDER BY p.fecha_pago DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':usuario_id' => $usuario_id]);
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::historialUsuario() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener total de ingresos
     * @param string|null $fecha_desde - Formato: Y-m-d
     * @param string|null $fecha_hasta - Formato: Y-m-d
     * @return float
     */
    public function obtenerTotalIngresos($fecha_desde = null, $fecha_hasta = null): float {
        try {
            $sql = "SELECT COALESCE(SUM(monto), 0) as total 
                    FROM pagos 
                    WHERE estado = 'exitoso'";
            
            $params = [];

            if ($fecha_desde) {
                $sql .= " AND DATE(fecha_pago) >= :fecha_desde";
                $params[':fecha_desde'] = $fecha_desde;
            }

            if ($fecha_hasta) {
                $sql .= " AND DATE(fecha_pago) <= :fecha_hasta";
                $params[':fecha_hasta'] = $fecha_hasta;
            }
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (float)$resultado['total'];

        } catch (PDOException $e) {
            error_log("Error en PagoModel::obtenerTotalIngresos() - " . $e->getMessage());
            return 0.0;
        }
    }

    /**
     * Contar pagos por estado
     * @param string $estado
     * @return int
     */
    public function contarPorEstado($estado): int {
        try {
            $sql = "SELECT COUNT(*) as total FROM pagos WHERE estado = :estado";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':estado' => $estado]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)$resultado['total'];

        } catch (PDOException $e) {
            error_log("Error en PagoModel::contarPorEstado() - " . $e->getMessage());
            return 0;
        }
    }

    /**
     * Obtener últimos pagos exitosos
     * @param int $limite
     * @return array
     */
    public function ultimosPagosExitosos($limite = 10): array {
        try {
            $sql = "SELECT p.*, u.nombre as usuario_nombre, u.email as usuario_email,
                           pl.nombre as plan_nombre
                    FROM pagos p
                    INNER JOIN usuarios u ON p.usuario_id = u.id
                    INNER JOIN suscripciones s ON p.suscripcion_id = s.id
                    INNER JOIN planes pl ON s.plan_id = pl.id
                    WHERE p.estado = 'exitoso'
                    ORDER BY p.fecha_pago DESC
                    LIMIT :limite";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            
            return $stmt->fetchAll(PDO::FETCH_ASSOC);

        } catch (PDOException $e) {
            error_log("Error en PagoModel::ultimosPagosExitosos() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Verificar si un usuario ya pagó una suscripción específica
     * @param int $usuario_id
     * @param int $suscripcion_id
     * @return bool
     */
    public function yaPago($usuario_id, $suscripcion_id): bool {
        try {
            $sql = "SELECT COUNT(*) as total 
                    FROM pagos 
                    WHERE usuario_id = :usuario_id 
                    AND suscripcion_id = :suscripcion_id 
                    AND estado = 'exitoso'";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([
                ':usuario_id' => $usuario_id,
                ':suscripcion_id' => $suscripcion_id
            ]);
            
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            return (int)$resultado['total'] > 0;

        } catch (PDOException $e) {
            error_log("Error en PagoModel::yaPago() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener estadísticas de pagos para dashboard
     * @return array
     */
    public function obtenerEstadisticas(): array {
        try {
            $sql = "SELECT 
                        COUNT(*) as total_pagos,
                        COUNT(CASE WHEN estado = 'exitoso' THEN 1 END) as exitosos,
                        COUNT(CASE WHEN estado = 'rechazado' THEN 1 END) as rechazados,
                        COUNT(CASE WHEN estado = 'pendiente' THEN 1 END) as pendientes,
                        COUNT(CASE WHEN estado = 'reembolsado' THEN 1 END) as reembolsados,
                        COALESCE(SUM(CASE WHEN estado = 'exitoso' THEN monto END), 0) as ingresos_totales,
                        COALESCE(AVG(CASE WHEN estado = 'exitoso' THEN monto END), 0) as ticket_promedio
                    FROM pagos";
            
            $stmt = $this->pdo->query($sql);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: [];

        } catch (PDOException $e) {
            error_log("Error en PagoModel::obtenerEstadisticas() - " . $e->getMessage());
            return [];
        }
    }
}
?>
