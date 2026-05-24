<?php

class DestacamentoController {
    public function __construct(private readonly Destacamento $model) {}

    public function show(int $id): void {
        $row = $this->model->findById($id);
        if (!$row) {
            json_response(['error' => 'Destacamento no encontrado'], 404);
            return;
        }
        json_response($row);
    }

    public function estratagemas(int $id): void {
        json_response($this->model->findEstratagemas($id));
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
