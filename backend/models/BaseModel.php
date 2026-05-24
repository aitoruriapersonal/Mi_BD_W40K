<?php

abstract class BaseModel {
    protected PDO $conn;
    protected string $table;
    protected array $fillable = [];

    public function __construct(PDO $conn) {
        $this->conn = $conn;
    }

    protected function cleanData(array $data): array {
        return array_intersect_key($data, array_flip($this->fillable));
    }

    public function findAll(): array {
        $stmt = $this->conn->query("SELECT * FROM {$this->table}");
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(array $data): int {
        $data = $this->cleanData($data);
        if (empty($data)) {
            throw new InvalidArgumentException('No hay datos válidos para crear.');
        }

        $fields = array_keys($data);
        $columns = implode(', ', $fields);
        $placeholders = ':' . implode(', :', $fields);

        $sql = "INSERT INTO {$this->table} ({$columns}) VALUES ({$placeholders})";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute($data);

        return (int) $this->conn->lastInsertId();
    }

    public function update(int $id, array $data): bool {
        $data = $this->cleanData($data);
        if (empty($data)) {
            return false;
        }

        $set = implode(', ', array_map(static fn($field) => "{$field} = :{$field}", array_keys($data)));
        $sql = "UPDATE {$this->table} SET {$set} WHERE id = :id";
        $stmt = $this->conn->prepare($sql);

        return $stmt->execute($data + ['id' => $id]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
