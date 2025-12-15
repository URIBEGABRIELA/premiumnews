<?php
/**
 * NoticiaModel - Gestión de noticias
 * CRUD completo con campo 'bajada' y todos los métodos necesarios
 */

require_once __DIR__ . '/Conexion.php';

class NoticiaModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Crear nueva noticia
     * @param string $titulo
     * @param string $bajada
     * @param string $contenido
     * @param int $categoria_id
     * @param int $redactor_id
     * @param string $tipo
     * @param string $imagen_principal
     * @return bool
     */
    public function crear($titulo, $bajada, $contenido, $categoria_id, $redactor_id, $tipo = 'gratuito', $imagen_principal = null) {
        try {
            $sql = "INSERT INTO noticias (titulo, bajada, contenido, categoria_id, redactor_id, tipo, imagen_principal, estado, fecha_publicacion) 
                    VALUES (:titulo, :bajada, :contenido, :categoria_id, :redactor_id, :tipo, :imagen_principal, 'borrador', NOW())";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':titulo' => $titulo,
                ':bajada' => $bajada,
                ':contenido' => $contenido,
                ':categoria_id' => $categoria_id,
                ':redactor_id' => $redactor_id,
                ':tipo' => $tipo,
                ':imagen_principal' => $imagen_principal
            ]);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar todas las noticias publicadas
     * @param int $limite
     * @return array
     */
    public function listar($limite = 100): array {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre, c.slug as categoria_slug, u.nombre as redactor_nombre
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    INNER JOIN usuarios u ON n.redactor_id = u.id
                    WHERE n.estado = 'publicado'
                    ORDER BY n.fecha_publicacion DESC
                    LIMIT :limite";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::listar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Listar todas las noticias (incluye borradores) - Para admin
     * @return array
     */
    public function listarTodas(): array {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre, u.nombre as redactor_nombre
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    INNER JOIN usuarios u ON n.redactor_id = u.id
                    ORDER BY n.created_at DESC";
            
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::listarTodas() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener noticia por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre, c.slug as categoria_slug, u.nombre as redactor_nombre, u.email as redactor_email
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    INNER JOIN usuarios u ON n.redactor_id = u.id
                    WHERE n.id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Listar noticias por categoría
     * @param int $categoria_id
     * @return array
     */
    public function listarPorCategoria($categoria_id): array {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre, u.nombre as redactor_nombre
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    INNER JOIN usuarios u ON n.redactor_id = u.id
                    WHERE n.categoria_id = :categoria_id AND n.estado = 'publicado'
                    ORDER BY n.fecha_publicacion DESC";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':categoria_id' => $categoria_id]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::listarPorCategoria() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Buscar noticias por título o contenido
     * @param string $query
     * @return array
     */
    public function buscar($query): array {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre, u.nombre as redactor_nombre
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    INNER JOIN usuarios u ON n.redactor_id = u.id
                    WHERE (n.titulo LIKE :query OR n.contenido LIKE :query OR n.bajada LIKE :query)
                    AND n.estado = 'publicado'
                    ORDER BY n.fecha_publicacion DESC
                    LIMIT 50";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':query' => "%$query%"]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::buscar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Actualizar noticia
     * @param int $id
     * @param string $titulo
     * @param string $bajada
     * @param string $contenido
     * @param int $categoria_id
     * @param string $tipo
     * @param string $imagen_principal
     * @return bool
     */
    public function actualizar($id, $titulo, $bajada, $contenido, $categoria_id, $tipo, $imagen_principal = null): bool {
        try {
            if ($imagen_principal) {
                $sql = "UPDATE noticias 
                        SET titulo = :titulo, bajada = :bajada, contenido = :contenido, 
                            categoria_id = :categoria_id, tipo = :tipo, imagen_principal = :imagen_principal
                        WHERE id = :id";
                $params = [
                    ':id' => $id,
                    ':titulo' => $titulo,
                    ':bajada' => $bajada,
                    ':contenido' => $contenido,
                    ':categoria_id' => $categoria_id,
                    ':tipo' => $tipo,
                    ':imagen_principal' => $imagen_principal
                ];
            } else {
                $sql = "UPDATE noticias 
                        SET titulo = :titulo, bajada = :bajada, contenido = :contenido, 
                            categoria_id = :categoria_id, tipo = :tipo
                        WHERE id = :id";
                $params = [
                    ':id' => $id,
                    ':titulo' => $titulo,
                    ':bajada' => $bajada,
                    ':contenido' => $contenido,
                    ':categoria_id' => $categoria_id,
                    ':tipo' => $tipo
                ];
            }
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute($params);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::actualizar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Cambiar estado de noticia
     * @param int $id
     * @param string $estado
     * @return bool
     */
    public function cambiarEstado($id, $estado): bool {
        try {
            $estadosPermitidos = ['borrador', 'publicado', 'archivado'];
            
            if (!in_array($estado, $estadosPermitidos)) {
                return false;
            }

            $sql = "UPDATE noticias SET estado = :estado";
            
            // Si se publica, actualizar fecha_publicacion
            if ($estado === 'publicado') {
                $sql .= ", fecha_publicacion = NOW()";
            }
            
            $sql .= " WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([
                ':id' => $id,
                ':estado' => $estado
            ]);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::cambiarEstado() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Incrementar contador de visitas
     * @param int $id
     * @return bool
     */
    public function incrementarVisitas($id): bool {
        try {
            $sql = "UPDATE noticias SET visitas = visitas + 1 WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::incrementarVisitas() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Eliminar noticia
     * @param int $id
     * @return bool
     */
    public function eliminar($id): bool {
        try {
            $sql = "DELETE FROM noticias WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            return $stmt->execute([':id' => $id]);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::eliminar() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener noticias más populares (por visitas)
     * @param int $limite
     * @return array
     */
    public function masPopulares($limite = 10): array {
        try {
            $sql = "SELECT n.*, c.nombre as categoria_nombre
                    FROM noticias n
                    INNER JOIN categorias c ON n.categoria_id = c.id
                    WHERE n.estado = 'publicado'
                    ORDER BY n.visitas DESC
                    LIMIT :limite";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::masPopulares() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Contar noticias por estado
     * @param string $estado
     * @return int
     */
    public function contarPorEstado($estado): int {
        try {
            $sql = "SELECT COUNT(*) as total FROM noticias WHERE estado = :estado";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':estado' => $estado]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return (int)$resultado['total'];
        } catch (PDOException $e) {
            error_log("Error en NoticiaModel::contarPorEstado() - " . $e->getMessage());
            return 0;
        }
    }
}
?>
