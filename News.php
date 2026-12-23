<?php
class News {
    private PDO $conn;
    private string $table = "yangiliklar";
    public static array $allowedCategories = ["Iqtisodiyot", "Biznes", "Moliya"];

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public static function validate(string $sarlavha, string $toifa, string $matn, string $sana): array {
        $errors = [];
        $sarlavha = trim($sarlavha);
        $matn = trim($matn);

        if ($sarlavha === "" || mb_strlen($sarlavha) < 5) {
            $errors[] = "Sarlavha bo‘sh bo‘lmasligi va kamida 5 ta belgidan iborat bo‘lishi kerak.";
        } elseif (mb_strlen($sarlavha) > 250) {
            $errors[] = "Sarlavha 250 ta belgidan oshmasligi kerak.";
        }

        if (!in_array($toifa, self::$allowedCategories, true)) {
            $errors[] = "Noto‘g‘ri toifa tanlandi! Faqat: " . implode(", ", self::$allowedCategories) . " ruxsat etilgan.";
        }

        $d = DateTime::createFromFormat("Y-m-d", $sana);
        if (!$d || $d->format("Y-m-d") !== $sana) {
            $errors[] = "Sana noto‘g‘ri formatda kiritilgan (YYYY-MM-DD bo‘lishi shart).";
        }

        if ($matn === "" || mb_strlen($matn) < 10) {
            $errors[] = "Matn bo‘sh bo‘lmasligi va kamida 10 ta belgidan iborat bo‘lishi kerak.";
        } elseif (mb_strlen($matn) > 2000) {
            $errors[] = "Matn juda uzun (maksimal 2000 ta belgi ruxsat etiladi).";
        }

        return $errors;
    }

    public function getPaginated(string $toifa = "Barchasi", string $qidiruv = "", int $page = 1, int $limit = 4): array {
        $where = [];
        $params = [];

        if ($toifa !== "" && $toifa !== "Barchasi") {
            $where[] = "toifa = :toifa";
            $params[":toifa"] = $toifa;
        }
        if (trim($qidiruv) !== "") {
            $where[] = "(sarlavha LIKE :q OR matn LIKE :q)";
            $params[":q"] = "%" . trim($qidiruv) . "%";
        }

        $whereSql = $where ? "WHERE " . implode(" AND ", $where) : "";

        $countStmt = $this->conn->prepare("SELECT COUNT(*) FROM {$this->table} {$whereSql}");
        $countStmt->execute($params);
        $total = (int)$countStmt->fetchColumn();
        $totalPages = max(1, (int)ceil($total / $limit));
        $page = max(1, min($page, $totalPages));
        $offset = ($page - 1) * $limit;

        $sql = "SELECT * FROM {$this->table} {$whereSql} ORDER BY sana DESC, id DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->conn->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $stmt->bindValue(":limit", $limit, PDO::PARAM_INT);
        $stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
        $stmt->execute();

        return [
            "items" => $stmt->fetchAll(),
            "total" => $total,
            "page" => $page,
            "totalPages" => $totalPages
        ];
    }

    public function getById(int $id): ?array {
        if ($id <= 0) return null;
        $stmt = $this->conn->prepare("SELECT * FROM {$this->table} WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function create(string $sarlavha, string $toifa, string $matn, string $sana): bool {
        $stmt = $this->conn->prepare("INSERT INTO {$this->table} (sarlavha, toifa, matn, sana) VALUES (:sarlavha, :toifa, :matn, :sana)");
        $stmt->execute([
            "sarlavha" => trim($sarlavha),
            "toifa" => $toifa,
            "matn" => trim($matn),
            "sana" => $sana
        ]);
        return $stmt->rowCount() > 0;
    }

    public function update(int $id, string $sarlavha, string $toifa, string $matn, string $sana): string {
        if (!$this->getById($id)) {
            return "not_found";
        }
        $stmt = $this->conn->prepare("UPDATE {$this->table} SET sarlavha = :sarlavha, toifa = :toifa, matn = :matn, sana = :sana WHERE id = :id");
        $stmt->execute([
            "id" => $id,
            "sarlavha" => trim($sarlavha),
            "toifa" => $toifa,
            "matn" => trim($matn),
            "sana" => $sana
        ]);
        return $stmt->rowCount() > 0 ? "updated" : "unchanged";
    }

    public function delete(int $id): bool {
        if ($id <= 0) return false;
        $stmt = $this->conn->prepare("DELETE FROM {$this->table} WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }
}
