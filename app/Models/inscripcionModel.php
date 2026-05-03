<?php
require_once __DIR__ . '/../db/connection.php';
class Inscripcion {

    private $id;
    private $evento_id;
    private $usuario_id;
    private $nombre;
    private $email;
    private $idUsuario;
    private $fecha_inscripcion;
    private $estado;
    private $pdo;

    public function __construct() {
        $this->pdo = (new Connection())->connect();
    }

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getEventoId() { return $this->evento_id; }
    public function setEventoId($evento_id) { $this->evento_id = $evento_id; }

    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getIdUsuario() { return $this->idUsuario; }
    public function setIdUsuario($idUsuario) { $this->idUsuario = $idUsuario; }

    public function getFechaInscripcion() { return $this->fecha_inscripcion; }
    public function setFechaInscripcion($fecha_inscripcion) { $this->fecha_inscripcion = $fecha_inscripcion; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    public function buscarPorTexto(string $texto): array
    {
        $sql = "SELECT 
                    i.id,
                    i.evento_id,
                    i.nombre,
                    i.email,
                    i.telefono,
                    i.fecha_inscripcion,
                    i.estado,
                    e.titulo AS titulo_evento
                FROM inscripciones i
                INNER JOIN eventos e ON e.id = i.evento_id
                WHERE 
                    i.nombre LIKE ?
                    OR i.email LIKE ?
                    OR i.telefono LIKE ?
                    OR e.titulo LIKE ?
                ORDER BY i.fecha_inscripcion DESC";

        $stmt = $this->pdo->prepare($sql);

        $like = '%' . $texto . '%';

        // 4 placeholders → 4 parámetros
        $stmt->execute([$like, $like, $like, $like]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerTodas(): array
    {
        $sql = "SELECT 
                    i.id,
                    i.evento_id,
                    i.nombre,
                    i.email,
                    i.telefono,
                    i.fecha_inscripcion,
                    i.estado,
                    e.titulo AS titulo_evento
                FROM inscripciones i
                INNER JOIN eventos e ON e.id = i.evento_id
                ORDER BY i.fecha_inscripcion DESC";

        $stmt = $this->pdo->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}


?>
