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

// Try multiple possible paths for UserBadge.php
$model_paths = [
    __DIR__ . '/../Model/UserBadge.php',
    __DIR__ . '/../../Model/UserBadge.php'
];

foreach ($model_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

class UserBadgeController {
    private $conn;

    public function __construct() {
        global $pdo;
        $this->conn = $pdo;
    }

    public function assignBadge(UserBadge $userBadge) {
        // Check if user already has this badge
        $checkSql = "SELECT id FROM user_badges WHERE user_id = :user_id AND badge_id = :badge_id";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->execute([
            ':user_id' => $userBadge->getUserId(),
            ':badge_id' => $userBadge->getBadgeId()
        ]);
        
        if ($checkStmt->fetch()) {
            return false; // Badge already assigned
        }

        $sql = "INSERT INTO user_badges (user_id, badge_id, earned_at)
                VALUES (:user_id, :badge_id, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $userBadge->getUserId(),
            ':badge_id' => $userBadge->getBadgeId()
        ]);
        return $this->conn->lastInsertId();
    }

    public function getBadgesByUser($user_id) {
        $sql = "SELECT b.*, ub.earned_at 
                FROM user_badges ub
                JOIN badges b ON ub.badge_id = b.id
                WHERE ub.user_id = :user_id
                ORDER BY ub.earned_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserBadgeCount($user_id) {
        $sql = "SELECT COUNT(*) as badge_count FROM user_badges WHERE user_id = :user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['badge_count'];
    }

    public function deleteUserBadge($id) {
        $sql = "DELETE FROM user_badges WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
    }

    public function checkAndAwardBadges($user_id) {
        // Get user's total points
        $userSql = "SELECT total_points FROM users WHERE id = :user_id";
        $userStmt = $this->conn->prepare($userSql);
        $userStmt->execute([':user_id' => $user_id]);
        $user = $userStmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) return;

        // Get badges user qualifies for but hasn't earned
        $sql = "SELECT b.* FROM badges b
                WHERE b.points_required <= :total_points
                AND b.id NOT IN (
                    SELECT badge_id FROM user_badges WHERE user_id = :user_id
                )";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':total_points' => $user['total_points'],
            ':user_id' => $user_id
        ]);
        
        $eligibleBadges = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($eligibleBadges as $badge) {
            $userBadge = new UserBadge($user_id, $badge['id']);
            $this->assignBadge($userBadge);
        }
    }
}
?>