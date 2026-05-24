<?php

class Usuario extends BaseModel {
    protected string $table = 'usuarios';
    protected array $fillable = [
        'nombre', 'descripcion', 'email', 'password_hash', 'rol', 'activo', 'usuario_alta', 'usuario_modificacion',
    ];

    public function findByEmail(string $email): ?array {
        $stmt = $this->conn->prepare('SELECT * FROM usuarios WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $row = $stmt->fetch();
        return $row ?: null;
    }
}
