<?php

class Edicion extends BaseModel {
    protected string $table = 'edicion';
    protected array $fillable = [
        'nombre', 'descripcion', 'numero_edicion', 'anio', 'mes', 'es_ajuste', 'version_origen',
        'estado_vigencia', 'fecha_entrada_vigor', 'fecha_fin_vigor', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findEnVigor(): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM edicion WHERE estado_vigencia = 'EN_VIGOR' ORDER BY fecha_entrada_vigor DESC LIMIT 1");
        $stmt->execute();
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function findByVersion(int $numero, int $anio, int $mes): ?array {
        $stmt = $this->conn->prepare('SELECT * FROM edicion WHERE numero_edicion = :numero AND anio = :anio AND mes = :mes LIMIT 1');
        $stmt->execute(['numero' => $numero, 'anio' => $anio, 'mes' => $mes]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
