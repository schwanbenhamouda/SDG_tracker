<?php
// Try multiple possible paths for db.php
$db_paths = [
    __DIR__ . '/../Database/db.php',
    __DIR__ . '/../Database/db.php',
    __DIR__ . '/../../Database/db.php',
    __DIR__ . '/../../Database/db.php'
];

foreach ($db_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

// Try multiple possible paths for Challenge.php
$model_paths = [
    __DIR__ . '/../Model/Challenge.php',
    __DIR__ . '/../../Model/Challenge.php'
];

foreach ($model_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

class ChallengeController {
    private $conn;

    public function __construct() {
        global $pdo;
        $this->conn = $pdo;
    }

    public function addChallenge(Challenge $challenge) {
        $sql = "INSERT INTO challenges (title, description, start_date, end_date, target_points, reward_points, is_active)
                VALUES (:title, :description, :start_date, :end_date, :target_points, :reward_points, :is_active)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':title' => $challenge->getTitle(),
            ':description' => $challenge->getDescription(),
            ':start_date' => $challenge->getStartDate(),
            ':end_date' => $challenge->getEndDate(),
            ':target_points' => $challenge->getTargetPoints(),
            ':reward_points' => $challenge->getRewardPoints(),
            ':is_active' => $challenge->getIsActive()
        ]);
        return $this->conn->lastInsertId();
    }

    public function getAllChallenges() {
        $sql = "SELECT * FROM challenges ORDER BY start_date DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActiveChallenges() {
        $sql = "SELECT * FROM challenges WHERE is_active = 1 AND end_date >= CURDATE() ORDER BY end_date ASC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getChallengeById($id) {
        $sql = "SELECT * FROM challenges WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateChallenge(Challenge $challenge) {
        $sql = "UPDATE challenges 
                SET title = :title, description = :description, start_date = :start_date,
                    end_date = :end_date, target_points = :target_points, 
                    reward_points = :reward_points, is_active = :is_active
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':id' => $challenge->getId(),
            ':title' => $challenge->getTitle(),
            ':description' => $challenge->getDescription(),
            ':start_date' => $challenge->getStartDate(),
            ':end_date' => $challenge->getEndDate(),
            ':target_points' => $challenge->getTargetPoints(),
            ':reward_points' => $challenge->getRewardPoints(),
            ':is_active' => $challenge->getIsActive()
        ]);
    }

    public function deleteChallenge($id) {
        $sql = "DELETE FROM challenges WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }
}
?>