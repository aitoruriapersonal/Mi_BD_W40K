<?php

class Destacamento extends BaseModel {
    protected string $table = 'destacamento';
    protected array $fillable = [
        'nombre', 'descripcion', 'faccion_id', 'destacamento_origen_id', 'estado', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByFaccion(int $faccionId): array {
        $stmt = $this->conn->prepare('SELECT * FROM destacamento WHERE faccion_id = :faccion_id');
        $stmt->execute(['faccion_id' => $faccionId]);
        return $stmt->fetchAll();
    }

    public function findEstratagemas(int $destacamentoId): array {
        $stmt = $this->conn->prepare('SELECT * FROM estratagema WHERE destacamento_id = :destacamento_id');
        $stmt->execute(['destacamento_id' => $destacamentoId]);
        return $stmt->fetchAll();
    }
}
