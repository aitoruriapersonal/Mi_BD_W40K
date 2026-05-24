<?php

class Arma extends BaseModel {
    protected string $table = 'arma';
    protected array $fillable = [
        'nombre', 'descripcion', 'unidad_id', 'tipo', 'fuerza', 'factor_penetracion', 'danio', 'alcance', 'ataques',
        'habilidad_proyectiles', 'habilidad_armas', 'arma_origen_id', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByUnidad(int $unidadId): array {
        $stmt = $this->conn->prepare('SELECT * FROM arma WHERE unidad_id = :unidad_id');
        $stmt->execute(['unidad_id' => $unidadId]);
        return $stmt->fetchAll();
    }
}
