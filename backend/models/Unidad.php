<?php

class Unidad extends BaseModel {
    protected string $table = 'unidad';
    protected array $fillable = [
        'nombre', 'descripcion', 'faccion_id', 'tipo_unidad', 'puntos', 'imagen_url', 'unidad_origen_id', 'estado', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByFaccion(int $faccionId): array {
        $stmt = $this->conn->prepare('SELECT * FROM unidad WHERE faccion_id = :faccion_id');
        $stmt->execute(['faccion_id' => $faccionId]);
        return $stmt->fetchAll();
    }
}
