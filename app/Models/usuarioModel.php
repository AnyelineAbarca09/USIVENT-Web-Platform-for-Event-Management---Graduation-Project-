<?php

require_once __DIR__ . '/../db/connection.php';

class Usuario {

    /** @var PDO */
    private $db;

    private $id;
    private $idUsuario;
    private $nombre;
    private $email;
    private $password_hash;
    private $rol;
    private $fecha_registro;
    private $estado;

    public function __construct() {
        $this->db = (new Connection())->connect();
    }

    public function getId() {
        return $this->id;
    }
    public function setId($id) {
        $this->id = $id;
    }

    
    public function getIdUsuario() {
        return $this->idUsuario;
    }
    public function setIdUsuario($idUsuario) {
        $this->idUsuario = $idUsuario;
    }

    
    public function getNombre() {
        return $this->nombre;
    }
    public function setNombre($nombre) {
        $this->nombre = $nombre;
    }

    
    public function getEmail() {
        return $this->email;
    }
    public function setEmail($email) {
        $this->email = $email;
    }

    
    public function getPasswordHash() {
        return $this->password_hash;
    }
    public function setPasswordHash($password_hash) {
        $this->password_hash = $password_hash;
    }

   
    public function getRol() {
        return $this->rol;
    }
    public function setRol($rol) {
        $this->rol = $rol;
    }

    
    public function getFechaRegistro() {
        return $this->fecha_registro;
    }
    public function setFechaRegistro($fecha_registro) {
        $this->fecha_registro = $fecha_registro;
    }

    
    public function getEstado() {
        return $this->estado;
    }
    public function setEstado($estado) {
        $this->estado = $estado;
    }

    

    public function obtenerTodos(): array {
        $sql = "SELECT * FROM usuarios WHERE estado = 1";
        /** @var \PDOStatement $query */
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    
    public function obtenerPorId(int $id): ?array {
        $sql = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";
        /** @var \PDOStatement $query */
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        $resultado = $query->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    
    public function obtenerPorEmail(string $email): ?array {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";
        /** @var \PDOStatement $query */
        $query = $this->db->prepare($sql);
        $query->bindParam(':email', $email, PDO::PARAM_STR);
        $query->execute();
        $resultado = $query->fetch(PDO::FETCH_ASSOC);

        return $resultado ?: null;
    }

    /**
     * Obtener usuarios por rol
     * @param string $rol
     * @param bool $soloActivos
     * @return array
     */
    public function obtenerPorRol(string $rol, bool $soloActivos = true): array {
        $sql = "SELECT * FROM usuarios WHERE rol = :rol";
        if ($soloActivos) {
            $sql .= " AND estado = 1";
        }
        /** @var \PDOStatement $query */
        $query = $this->db->prepare($sql);
        $query->bindParam(':rol', $rol, PDO::PARAM_STR);
        $query->execute();
        return $query->fetchAll(PDO::FETCH_ASSOC);
    }

    /**
     * Conveniencia: obtener organizadores activos
     * @return array
     */
    public function obtenerOrganizadores(): array {
        return $this->obtenerPorRol('organizador', true);
    }

    
    public function crear(): bool {
        $sql = "INSERT INTO usuarios (idUsuario, nombre, email, password_hash, rol)
                VALUES (:idUsuario, :nombre, :email, :password_hash, :rol)";

        /** @var \PDOStatement $query */
        $query = $this->db->prepare($sql);

        $query->bindValue(':idUsuario', $this->idUsuario);
        $query->bindValue(':nombre', $this->nombre);
        $query->bindValue(':email', $this->email);
        $query->bindValue(':password_hash', $this->password_hash);
        $query->bindValue(':rol', $this->rol);

        $ejecutado = $query->execute();

        if ($ejecutado) {
            $this->id = (int)$this->db->lastInsertId();
        }

        return $ejecutado;
    }

    
    public function actualizar(): bool {
        $sql = "UPDATE usuarios SET
                    idUsuario = :idUsuario,
                    nombre = :nombre,
                    email = :email,
                    rol = :rol,
                    estado = :estado
                WHERE id = :id";

        $query = $this->db->prepare($sql);

        $query->bindValue(':id', $this->id, PDO::PARAM_INT);
        $query->bindValue(':idUsuario', $this->idUsuario);
        $query->bindValue(':nombre', $this->nombre);
        $query->bindValue(':email', $this->email);
        $query->bindValue(':rol', $this->rol);
        $query->bindValue(':estado', $this->estado, PDO::PARAM_INT);

        return $query->execute();
    }

    
    public function desactivar(int $id): bool {
        $sql = "UPDATE usuarios SET estado = 0 WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        return $query->execute();
    }


   public static function registrar($nombre, $email, $password_hash, $rol = "estudiante", $foto_url = null) {
    $conn = (new Connection())->connect();

    $stmt = $conn->prepare("
        INSERT INTO usuarios (nombre, email, password_hash, rol, foto_url)
        VALUES (:nombre, :email, :password_hash, :rol, :foto_url)
    ");

    $stmt->bindValue(":nombre", $nombre);
    $stmt->bindValue(":email", $email);
    $stmt->bindValue(":password_hash", $password_hash);
    $stmt->bindValue(":rol", $rol);
    $stmt->bindValue(":foto_url", $foto_url);

    return $stmt->execute();
}

public static function existeEmail($email) {
    $conn = (new Connection())->connect();

    $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = :email");
    $stmt->bindValue(":email", $email);
    $stmt->execute();

    return $stmt->fetch() !== false;   // devuelve true si existe
}


}
