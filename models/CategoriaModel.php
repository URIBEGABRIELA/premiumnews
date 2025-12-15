<?php
/**
 * CategoriaModel - Gestión de categorías
 * VERSIÓN COMPLETA
 */

require_once __DIR__ . '/Conexion.php';

class CategoriaModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Conexion::getConexion();
    }

    /**
     * Crear categoría
     * @param string $nombre
     * @param string $descripcion
     * @param string $slug
     * @return bool
     */
    public function crear($nombre, $descripcion, $slug = null) {
        try {
            // Generar slug si no se proporciona
            if (!$slug) {
                $slug = $this->generarSlug($nombre);
            }
            
            $sql = "INSERT INTO categorias (nombre, descripcion, slug) VALUES (:nombre, :descripcion, :slug)";
            $stmt = $this->pdo->prepare($sql);
            
            return $stmt->execute([
                ':nombre' => $nombre,
                ':descripcion' => $descripcion,
                ':slug' => $slug
            ]);
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::crear() - " . $e->getMessage());
            return false;
        }
    }

    /**
     * Listar todas las categorías
     * @return array
     */
    public function listar(): array {
        try {
            $sql = "SELECT * FROM categorias ORDER BY nombre ASC";
            $stmt = $this->pdo->query($sql);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::listar() - " . $e->getMessage());
            return [];
        }
    }

    /**
     * Obtener categoría por ID
     * @param int $id
     * @return array|null
     */
    public function obtenerPorId($id) {
        try {
            $sql = "SELECT * FROM categorias WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
            
            return $resultado ?: null;
        } catch (PDOException $e) {
            error_log("Error en CategoriaModel::obtenerPorId() - " . $e->getMessage());
            return null;
        }
    }

    /**
     * Generar slug desde nombre
     * @param string $nombre
     * @return string
     */
    private function generarSlug($nombre): string {
        $slug = strtolower(trim($nombre));
        $slug = preg_replace('/[^a-z0-9-]/', '-', $slug);
        $slug = preg_replace('/-+/', '-', $slug);
        return trim($slug, '-');
    }
}
?>
