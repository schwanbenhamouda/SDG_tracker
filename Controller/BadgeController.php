<?php
require_once __DIR__ . '/../Database/db.php';
require_once __DIR__ . '/../Model/Badge.php';

class BadgeController {
    private $conn;

    public function __construct() {
        global $pdo;
        $this->conn = $pdo;
    }

    public function addBadge(Badge $badge) {
        $sql = "INSERT INTO badges (name, description, icon_url, points_required, sdg_category)
                VALUES (:name, :description, :icon_url, :points_required, :sdg_category)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':name' => $badge->getName(),
            ':description' => $badge->getDescription(),
            ':icon_url' => $badge->getIconUrl(),
            ':points_required' => $badge->getPointsRequired(),
            ':sdg_category' => $badge->getSdgCategory()
        ]);
        return $this->conn->lastInsertId();
    }

    public function getAllBadges() {
        $sql = "SELECT * FROM badges";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getBadgeById($id) {
        $sql = "SELECT * FROM badges WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateBadge(Badge $badge) {
        $sql = "UPDATE badges 
                SET name = :name, description = :description, icon_url = :icon_url, 
                    points_required = :points_required, sdg_category = :sdg_category 
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $badge->getId(),
            ':name' => $badge->getName(),
            ':description' => $badge->getDescription(),
            ':icon_url' => $badge->getIconUrl(),
            ':points_required' => $badge->getPointsRequired(),
            ':sdg_category' => $badge->getSdgCategory()
        ]);
    }

    public function deleteBadge($id) {
        $sql = "DELETE FROM badges WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
?>