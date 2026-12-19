<?php
class News {
    private PDO $conn;
    private string $table = "yangiliklar";

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getAll(string $toifa = ""): array {
        if ($toifa !== "" && $toifa !== "Barchasi") {
            $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE toifa = :toifa ORDER BY id DESC");
            $stmt->execute(["toifa" => $toifa]);
            return $stmt->fetchAll();
        }
        return $this->conn->query("SELECT * FROM {$this->table} ORDER BY id DESC")->fetchAll();
    }

    public function getById(int $id): ?array {
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $sarlavha, string $toifa, string $matn, string $sana): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (sarlavha, toifa, matn, sana) VALUES (:sarlavha, :toifa, :matn, :sana)");
        return $stmt->execute(["sarlavha" => $sarlavha, "toifa" => $toifa, "matn" => $matn, "sana" => $sana]);
    }

    public function update(int $id, string $sarlavha, string $toifa, string $matn, string $sana): bool {
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET sarlavha = :sarlavha, toifa = :toifa, matn = :matn, sana = :sana WHERE id = :id");
        return $stmt->execute(["id" => $id, "sarlavha" => $sarlavha, "toifa" => $toifa, "matn" => $matn, "sana" => $sana]);
    }

    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        return $stmt->execute(["id" => $id]);
    }
}