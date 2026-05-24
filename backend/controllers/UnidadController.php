<?php

class UnidadController {
    public function __construct(
        private readonly Unidad $model,
        private readonly PerfilUnidad $perfilModel,
        private readonly Arma $armaModel
    ) {}

    public function show(int $id): void {
        $unidad = $this->model->findById($id);
        if (!$unidad) {
            json_response(['error' => 'Unidad no encontrada'], 404);
            return;
        }

        $unidad['perfiles'] = $this->perfilModel->findByUnidad($id);
        $unidad['armas'] = $this->armaModel->findByUnidad($id);

        json_response($unidad);
    }

    public function index(): void {
        json_response($this->model->findAll());
    }

    public function create(array $data): void {
        json_response(['id' => $this->model->create($data)], 201);
    }

    public function update(int $id, array $data): void {
        json_response(['updated' => $this->model->update($id, $data)]);
    }

    public function delete(int $id): void {
        json_response(['deleted' => $this->model->delete($id)]);
    }
}
