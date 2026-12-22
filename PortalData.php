<?php
class PortalData {
    private PDO $conn;

    public function __construct(PDO $db) {
        $this->conn = $db;
    }

    public function getProjects(): array {
        return $this->conn->query("SELECT * FROM loyihalar ORDER BY id DESC")->fetchAll();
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

    public function getSettings(): array {
        $rows = $this->conn->query("SELECT * FROM sozlamalar")->fetchAll();
        $res = [];
        foreach ($rows as $r) {
            $res[$r["kalit"]] = $r;
        }
        return $res;
    }

    public function updateSetting(string $kalit, string $qiymat, string $manba): bool {
        $stmt = $this->conn->prepare("UPDATE sozlamalar SET qiymat = :qiymat, manba = :manba, yangilangan = CURDATE() WHERE kalit = :kalit");
        $stmt->execute([
            "kalit" => $kalit,
            "qiymat" => trim($qiymat),
            "manba" => trim($manba)
        ]);
        return $stmt->rowCount() > 0;
    }
}