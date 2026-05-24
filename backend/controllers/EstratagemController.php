<?php

class EstratagemController {
    public function __construct(private readonly Estratagema $model) {}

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
