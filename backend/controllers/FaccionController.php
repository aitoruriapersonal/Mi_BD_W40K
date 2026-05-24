<?php

class FaccionController {
    public function __construct(private readonly Faccion $model, private readonly Edicion $edicionModel) {}

    private function resolveEditionId(array $query): ?int {
        if (!empty($query['edicion_id'])) {
            return (int) $query['edicion_id'];
        }

        if (!empty($query['version']) && preg_match('/^(\d+)::(\d{4})\.(\d{1,2})$/', $query['version'], $matches)) {
            $edicion = $this->edicionModel->findByVersion((int) $matches[1], (int) $matches[2], (int) $matches[3]);
            return $edicion['id'] ?? null;
        }

        $enVigor = $this->edicionModel->findEnVigor();
        return $enVigor['id'] ?? null;
    }

    public function indexPublic(array $query): void {
        $edicionId = $this->resolveEditionId($query);
        if (!$edicionId) {
            json_response(['error' => 'No se pudo resolver la edición solicitada'], 404);
            return;
        }

        json_response($this->model->findByEdicion($edicionId));
    }

    public function show(int $id): void {
        $row = $this->model->findById($id);
        if (!$row) {
            json_response(['error' => 'Facción no encontrada'], 404);
            return;
        }
        json_response($row);
    }

    public function unidades(int $id): void {
        json_response($this->model->findUnidades($id));
    }

    public function create(array $data): void {
        $id = $this->model->create($data);
        json_response(['id' => $id], 201);
    }

    public function update(int $id, array $data): void {
        json_response(['updated' => $this->model->update($id, $data)]);
    }

    public function delete(int $id): void {
        json_response(['deleted' => $this->model->delete($id)]);
    }
}
