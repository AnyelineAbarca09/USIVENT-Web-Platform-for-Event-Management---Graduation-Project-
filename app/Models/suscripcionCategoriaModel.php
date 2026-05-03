<?php

class SuscripcionCategoria {

    private $id;
    private $usuario_id;
    private $categoria_id;
    private $fecha_suscripcion;
    private $estado;

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getUsuarioId() { return $this->usuario_id; }
    public function setUsuarioId($usuario_id) { $this->usuario_id = $usuario_id; }

    public function getCategoriaId() { return $this->categoria_id; }
    public function setCategoriaId($categoria_id) { $this->categoria_id = $categoria_id; }

    public function getFechaSuscripcion() { return $this->fecha_suscripcion; }
    public function setFechaSuscripcion($fecha_suscripcion) { $this->fecha_suscripcion = $fecha_suscripcion; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

}

?>
