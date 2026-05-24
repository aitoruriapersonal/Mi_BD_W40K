<?php

class Estratagema extends BaseModel {
    protected string $table = 'estratagema';
    protected array $fillable = [
        'nombre', 'descripcion', 'destacamento_id', 'coste_cp', 'fase', 'estratagema_origen_id', 'estado', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByDestacamento(int $destacamentoId): array {
        $stmt = $this->conn->prepare('SELECT * FROM estratagema WHERE destacamento_id = :destacamento_id');
        $stmt->execute(['destacamento_id' => $destacamentoId]);
        return $stmt->fetchAll();
    }
}
