<?php

class Faccion extends BaseModel {
    protected string $table = 'faccion';
    protected array $fillable = [
        'nombre', 'descripcion', 'edicion_id', 'faccion_origen_id', 'imagen_url', 'estado', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByEdicion(int $edicionId): array {
        $stmt = $this->conn->prepare('SELECT * FROM faccion WHERE edicion_id = :edicion_id');
        $stmt->execute(['edicion_id' => $edicionId]);
        return $stmt->fetchAll();
    }

    public function findUnidades(int $faccionId): array {
        $stmt = $this->conn->prepare('SELECT * FROM unidad WHERE faccion_id = :faccion_id');
        $stmt->execute(['faccion_id' => $faccionId]);
        return $stmt->fetchAll();
    }
}
