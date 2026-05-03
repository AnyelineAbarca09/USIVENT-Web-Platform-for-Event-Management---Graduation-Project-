<?php

require_once __DIR__ . '/../Models/usuarioModel.php';
require_once __DIR__ . '/../db/connection.php';

class UsuarioController {

    private $db;

    public function __construct() {
        $this->db = (new Connection())->connect();
    }

    // Obtener todos los usuarios
    public function getAll() {
        $sql = "SELECT * FROM usuarios WHERE estado = 1";
        $query = $this->db->prepare($sql);
        $query->execute();
        return $query->fetchAll();
    }

    // Obtener un usuario por ID
    public function getById($id) {
        $sql = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        $query->execute();
        return $query->fetch();
    }

    // Registrar un nuevo usuario
    public function create(Usuario $user) {
        $sql = "INSERT INTO usuarios (idUsuario, nombre, email, password_hash, rol) 
                VALUES (:idUsuario, :nombre, :email, :password_hash, :rol)";
        
        $query = $this->db->prepare($sql);

        $query->bindValue(':idUsuario', $user->getIdUsuario());
        $query->bindValue(':nombre', $user->getNombre());
        $query->bindValue(':email', $user->getEmail());
        $query->bindValue(':password_hash', $user->getPasswordHash());
        $query->bindValue(':rol', $user->getRol());

        return $query->execute();
    }

    // Actualizar un usuario
    public function update(Usuario $user) {
        $sql = "UPDATE usuarios SET
                    idUsuario = :idUsuario,
                    nombre = :nombre,
                    email = :email,
                    rol = :rol,
                    estado = :estado
                WHERE id = :id";

        $query = $this->db->prepare($sql);

        $query->bindValue(':id', $user->getId());
        $query->bindValue(':idUsuario', $user->getIdUsuario());
        $query->bindValue(':nombre', $user->getNombre());
        $query->bindValue(':email', $user->getEmail());
        $query->bindValue(':rol', $user->getRol());
        $query->bindValue(':estado', $user->getEstado());

        return $query->execute();
    }

    // Eliminar lógico (desactivar)
    public function delete($id) {
        $sql = "UPDATE usuarios SET estado = 0 WHERE id = :id";
        $query = $this->db->prepare($sql);
        $query->bindParam(':id', $id, PDO::PARAM_INT);
        return $query->execute();
    }

    
}
