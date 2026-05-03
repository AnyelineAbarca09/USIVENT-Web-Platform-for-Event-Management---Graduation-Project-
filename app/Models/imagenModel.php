<?php

class Imagen {

    private $id;
    private $evento_id;
    private $nombre;
    private $descripcion;
    private $url_imagen;
    private $enum_tipo;
    private $creado_en;
    private $estado;

    public function getId() { return $this->id; }
    public function setId($id) { $this->id = $id; }

    public function getEventoId() { return $this->evento_id; }
    public function setEventoId($evento_id) { $this->evento_id = $evento_id; }

    public function getNombre() { return $this->nombre; }
    public function setNombre($nombre) { $this->nombre = $nombre; }

    public function getDescripcion() { return $this->descripcion; }
    public function setDescripcion($descripcion) { $this->descripcion = $descripcion; }

    public function getUrlImagen() { return $this->url_imagen; }
    public function setUrlImagen($url_imagen) { $this->url_imagen = $url_imagen; }

    public function getTipo() { return $this->enum_tipo; }
    public function setTipo($enum_tipo) { $this->enum_tipo = $enum_tipo; }

    public function getCreadoEn() { return $this->creado_en; }
    public function setCreadoEn($creado_en) { $this->creado_en = $creado_en; }

    public function getEstado() { return $this->estado; }
    public function setEstado($estado) { $this->estado = $estado; }

}

?>
