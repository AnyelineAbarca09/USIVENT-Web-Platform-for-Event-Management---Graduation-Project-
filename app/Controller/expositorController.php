<?php

require_once __DIR__ . '/../Models/expositorModel.php';

class ExpositorController {

    private $model;

    public function __construct() {
        $this->model = new Expositor();
    }

    public function getAll() {
        return $this->model->obtenerTodos();
    }

    public function getById($id) {
        return $this->model->obtenerPorId((int)$id);
    }

    public function create(Expositor $expositor) {
        return $expositor->crear();
    }

    public function update(Expositor $expositor) {
        return $expositor->actualizar();
    }

    public function delete($id) {
        return $this->model->desactivar((int)$id);
    }

}
