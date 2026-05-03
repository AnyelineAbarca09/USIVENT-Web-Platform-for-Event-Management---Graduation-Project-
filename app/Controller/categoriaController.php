<?php

require_once __DIR__ . '/../Models/categoriaModel.php';
require_once __DIR__ . '/../db/connection.php';

class CategoriaController {

    private $model;

    public function __construct() {
        $this->model = new Categoria();
    }

    public function getAll() {
        return $this->model->obtenerTodos();
    }

    public function getById($id) {
        return $this->model->obtenerPorId((int)$id);
    }

    public function create(Categoria $categoria) {
        return $categoria->crear();
    }

    public function update(Categoria $categoria) {
        return $categoria->actualizar();
    }

    public function delete($id) {
        $cat = new Categoria();
        $cat->setId((int)$id);
        return $cat->eliminar();
    }

    public function changeState($id, $estado) {
        $cat = new Categoria();
        $cat->setId((int)$id);
        return $cat->cambiarEstado((int)$estado);
    }

}

