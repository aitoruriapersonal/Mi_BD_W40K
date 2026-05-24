<?php

class PerfilUnidad extends BaseModel {
    protected string $table = 'perfil_unidad';
    protected array $fillable = [
        'unidad_id', 'nombre_perfil', 'movimiento', 'resistencia', 'salvacion', 'heridas', 'liderazgo', 'control_objetivos', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByUnidad(int $unidadId): array {
        $stmt = $this->conn->prepare('SELECT * FROM perfil_unidad WHERE unidad_id = :unidad_id');
        $stmt->execute(['unidad_id' => $unidadId]);
        return $stmt->fetchAll();
    }
}
