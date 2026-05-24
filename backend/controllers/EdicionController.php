<?php

class EdicionController {
    public function __construct(private readonly Edicion $model) {}

    public function index(): void {
        json_response($this->model->findAll());
    }

    public function show(int $id): void {
        $row = $this->model->findById($id);
        if (!$row) {
            json_response(['error' => 'Edición no encontrada'], 404);
            return;
        }
        json_response($row);
    }

    public function create(array $data): void {
        $id = $this->model->create($data);
        json_response(['id' => $id], 201);
    }

    public function update(int $id, array $data): void {
        $ok = $this->model->update($id, $data);
        json_response(['updated' => $ok]);
    }

    public function delete(int $id): void {
        $ok = $this->model->delete($id);
        json_response(['deleted' => $ok]);
    }
}
