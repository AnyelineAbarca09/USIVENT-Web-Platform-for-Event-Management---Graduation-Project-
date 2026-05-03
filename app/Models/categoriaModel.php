<?php
require_once __DIR__ . '/../db/connection.php';

class Categoria {

    /** @var PDO */
    private $db;

    private $id;
    private $nombre;
    private $descripcion;
    private $contenido_html;
    private $estado;

    public function __construct() {
        $this->db = (new Connection())->connect();
        $this->estado = 1;
    }

    // Getters y setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }

    public function getContenidoHtml() { return $this->contenido_html; }
    public function setContenidoHtml($contenido_html) { $this->contenido_html = $contenido_html; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    // CRUD
    public function obtenerTodos(): array {
        $sql = "SELECT * FROM categorias ORDER BY id DESC";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT * FROM categorias WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function crear(): bool {
        $sql = "INSERT INTO categorias (nombre, descripcion, contenido_html, estado)
                VALUES (:nombre, :descripcion, :contenido_html, :estado)";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':nombre', $this->nombre);
        $stmt->bindValue(':descripcion', $this->descripcion);
        $stmt->bindValue(':contenido_html', $this->contenido_html);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_INT);

        $ejecutado = $stmt->execute();
        if ($ejecutado) {
            $this->id = (int)$this->db->lastInsertId();
        }
        return $ejecutado;
    }

    public function actualizar(): bool {
        $sql = "UPDATE categorias SET
                    nombre = :nombre,
                    descripcion = :descripcion,
                    contenido_html = :contenido_html,
                    estado = :estado
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        $stmt->bindValue(':nombre', $this->nombre);
        $stmt->bindValue(':descripcion', $this->descripcion);
        $stmt->bindValue(':contenido_html', $this->contenido_html);
        $stmt->bindValue(':estado', $this->estado, PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function eliminar(): bool {
        $sql = "DELETE FROM categorias WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function cambiarEstado(int $nuevoEstado): bool {
        $sql = "UPDATE categorias SET estado = :estado WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':estado', $nuevoEstado, PDO::PARAM_INT);
        $stmt->bindValue(':id', $this->id, PDO::PARAM_INT);
        return $stmt->execute();
    }


    public function cambiarEstadoMultiple($id, $estado = 0)
{
    $sql = "UPDATE categorias SET estado = :estado WHERE id = :id";
    $stmt = $this->db->prepare($sql);
    $stmt->bindValue(':estado', $estado, PDO::PARAM_INT);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    return $stmt->execute();
}

}
