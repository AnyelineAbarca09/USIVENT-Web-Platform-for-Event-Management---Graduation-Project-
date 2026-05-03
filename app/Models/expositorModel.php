<?php

require_once __DIR__ . '/../db/connection.php';

class Expositor {

    /** @var PDO */
    private $db;

    private $id;
    private $nombre;
    private $cargo;
    private $organizacion;
    private $bio;
    private $email;
    private $foto_url;
    private $creado_en;
    private $estado;

    public function __construct() {
        $this->db = (new Connection())->connect();
        $this->estado = 1;
    }

    public function obtenerActivos(): array {
    $sql = "SELECT 
                id,
                nombre,
                cargo,
                organizacion,
                bio,
                email,
                foto_url,
                creado_en,
                estado
            FROM expositores
            WHERE estado = 1
            ORDER BY creado_en DESC";

    $query = $this->db->prepare($sql);
    $query->execute();
    return $query->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Getters / Setters
    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getCargo() { return $this->cargo; }
    public function setCargo($cargo) { $this->cargo = $cargo; }

    public function getOrganizacion() { return $this->organizacion; }
    public function setOrganizacion($organizacion) { $this->organizacion = $organizacion; }

    public function getBio() { return $this->bio; }
    public function setBio($bio) { $this->bio = $bio; }

    public function getEmail() { return $this->email; }
    public function setEmail($email) { $this->email = $email; }

    public function getFotoUrl() { return $this->foto_url; }
    public function setFotoUrl($foto_url) { $this->foto_url = $foto_url; }

    public function getCreadoEn() { return $this->creado_en; }
    public function setCreadoEn($creado_en) { $this->creado_en = $creado_en; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

    // CRUD
    public function obtenerTodos(): array {
        $sql = "SELECT * FROM expositores WHERE estado = 1";
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT * FROM expositores WHERE id = :id LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $resultado = $query->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

    public function crear(): bool {
        $sql = "INSERT INTO expositores (nombre, cargo, organizacion, bio, email, foto_url)
                VALUES (:nombre, :cargo, :organizacion, :bio, :email, :foto_url)";

        $query = $this->db->prepare($sql);
        $query->bindValue(':nombre', $this->nombre);
        $query->bindValue(':cargo', $this->cargo);
        $query->bindValue(':organizacion', $this->organizacion);
        $query->bindValue(':bio', $this->bio);
        $query->bindValue(':email', $this->email);
        $query->bindValue(':foto_url', $this->foto_url);

        $ejecutado = $query->execute();
        if ($ejecutado) {
            $this->id = (int)$this->db->lastInsertId();
        }
        return $ejecutado;
    }

    public function actualizar(): bool {
        $sql = "UPDATE expositores SET
                    nombre = :nombre,
                    cargo = :cargo,
                    organizacion = :organizacion,
                    bio = :bio,
                    email = :email,
                    foto_url = :foto_url,
                    estado = :estado
                WHERE id = :id";

        $query = $this->db->prepare($sql);
        $query->bindValue(':id', $this->id, PDO::PARAM_INT);
        $query->bindValue(':nombre', $this->nombre);
        $query->bindValue(':cargo', $this->cargo);
        $query->bindValue(':organizacion', $this->organizacion);
        $query->bindValue(':bio', $this->bio);
        $query->bindValue(':email', $this->email);
        $query->bindValue(':foto_url', $this->foto_url);
        $query->bindValue(':estado', $this->estado, PDO::PARAM_INT);

        return $query->execute();
    }

    public function desactivar(int $id): bool {
        $sql = "UPDATE expositores SET estado = 0 WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        return $query->execute();
    }

    // Opcional: buscar por email
    public function obtenerPorEmail(string $email): ?array {
        $sql = "SELECT * FROM expositores WHERE email = :email LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $resultado = $query->fetch(PDO::FETCH_ASSOC);
        return $resultado ?: null;
    }

public function buscar($texto)
{
    $sql = "SELECT * FROM expositores
            WHERE nombre LIKE :t1
               OR cargo LIKE :t2
               OR organizacion LIKE :t3
               OR email LIKE :t4
            ORDER BY id DESC";

    $query = $this->db->prepare($sql);

    $like = '%' . $texto . '%';

    $query->bindValue(':t1', $like, PDO::PARAM_STR);
    $query->bindValue(':t2', $like, PDO::PARAM_STR);
    $query->bindValue(':t3', $like, PDO::PARAM_STR);
    $query->bindValue(':t4', $like, PDO::PARAM_STR);

    $query->execute();

    return $query->fetchAll(PDO::FETCH_ASSOC);
}



}
