<?php
class PortalData {
    private PDO $conn;
    public static array $currencyKeys = ["usd", "eur", "rub"];

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public static function validateProject(string $nomi, string $soha, string $sarmoya, string $foyda, string $tavsif): array {
        $errors = [];
        if (mb_strlen(trim($nomi)) < 3) {
            $errors[] = "Loyiha nomi kamida 3 ta belgidan iborat bo‘lishi kerak.";
        }
        if (mb_strlen(trim($soha)) < 3) {
            $errors[] = "Soha nomi kamida 3 ta belgidan iborat bo‘lishi kerak.";
        }
        if (trim($sarmoya) === "") {
            $errors[] = "Sarmoya miqdori kiritilishi shart.";
        }
        if (trim($foyda) === "") {
            $errors[] = "Oylik foyda ko‘rsatilishi shart.";
        }
        if (mb_strlen(trim($tavsif)) < 10) {
            $errors[] = "Loyiha tavsifi kamida 10 ta belgidan iborat bo‘lishi kerak.";
        }
        return $errors;
    }

    public function getProjects(): array {
        return $this->conn->query("SELECT * FROM loyihalar ORDER BY id DESC")->fetchAll();
    }

    public function getProjectById(int $id): ?array {
        if ($id <= 0) return null;
        $stmt = $this->conn->prepare("SELECT * FROM loyihalar WHERE id = :id");
        $stmt->execute(["id" => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function addProject(string $nomi, string $soha, string $sarmoya, string $foyda, string $tavsif): bool {
        $stmt = $this->conn->prepare("INSERT INTO loyihalar (nomi, soha, sarmoya, foyda, tavsif) VALUES (:nomi, :soha, :sarmoya, :foyda, :tavsif)");
        $stmt->execute([
            "nomi" => trim($nomi),
            "soha" => trim($soha),
            "sarmoya" => trim($sarmoya),
            "foyda" => trim($foyda),
            "tavsif" => trim($tavsif)
        ]);
        return $stmt->rowCount() > 0;
    }

    public function updateProject(int $id, string $nomi, string $soha, string $sarmoya, string $foyda, string $tavsif): string {
        if (!$this->getProjectById($id)) {
            return "not_found";
        }
        $stmt = $this->conn->prepare("UPDATE loyihalar SET nomi = :nomi, soha = :soha, sarmoya = :sarmoya, foyda = :foyda, tavsif = :tavsif WHERE id = :id");
        $stmt->execute([
            "id" => $id,
            "nomi" => trim($nomi),
            "soha" => trim($soha),
            "sarmoya" => trim($sarmoya),
            "foyda" => trim($foyda),
            "tavsif" => trim($tavsif)
        ]);
        return $stmt->rowCount() > 0 ? "updated" : "unchanged";
    }

    public function deleteProject(int $id): bool {
        if ($id <= 0) return false;
        $stmt = $this->conn->prepare("DELETE FROM loyihalar WHERE id = :id");
        $stmt->execute(["id" => $id]);
        return $stmt->rowCount() > 0;
    }

    public function getSettings(): array {
        $rows = $this->conn->query("SELECT * FROM sozlamalar")->fetchAll();
        $res = [];
        foreach ($rows as $r) {
            $res[$r["kalit"]] = $r;
        }
        return $res;
    }

    public static function validateSetting(string $kalit, string $qiymat, string $manba): ?string {
        $q = trim($qiymat);
        $m = trim($manba);

        if ($q === "") {
            return "«{$kalit}» uchun qiymat bo‘sh bo‘lmasligi kerak.";
        }
        if (in_array($kalit, self::$currencyKeys, true)) {
            if (!is_numeric($q) || (float)$q <= 0) {
                return "Valyuta kursi («" . strtoupper($kalit) . "») 0 dan katta musbat son bo‘lishi shart!";
            }
        }
        if (mb_strlen($m) < 3) {
            return "«{$kalit}» uchun manba nomi kamida 3 ta belgidan iborat bo‘lishi kerak.";
        }
        return null;
    }

    public function updateSetting(string $kalit, string $qiymat, string $manba): bool {
        if (self::validateSetting($kalit, $qiymat, $manba) !== null) {
            return false;
        }
        $stmt = $this->conn->prepare("UPDATE sozlamalar SET qiymat = :qiymat, manba = :manba, yangilangan = CURDATE() WHERE kalit = :kalit");
        return $stmt->execute([
            "kalit" => $kalit,
            "qiymat" => trim($qiymat),
            "manba" => trim($manba)
        ]);
    }
}
