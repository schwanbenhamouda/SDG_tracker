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

// Try multiple possible paths for UserChallenge.php
$model_paths = [
    __DIR__ . '/../Model/UserChallenge.php',
    __DIR__ . '/../../Model/UserChallenge.php'
];

foreach ($model_paths as $path) {
    if (file_exists($path)) {
        require_once $path;
        break;
    }
}

class UserChallengeController {
    private $conn;

    public function __construct() {
        global $pdo;
        $this->conn = $pdo;
    }

    public function joinChallenge($user_id, $challenge_id) {
        // Check if user already joined
        $checkSql = "SELECT id FROM user_challenges WHERE user_id = :user_id AND challenge_id = :challenge_id";
        $checkStmt = $this->conn->prepare($checkSql);
        $checkStmt->execute([
            ':user_id' => $user_id,
            ':challenge_id' => $challenge_id
        ]);
        
        if ($checkStmt->fetch()) {
            return false; // Already joined
        }

        $sql = "INSERT INTO user_challenges (user_id, challenge_id, points_earned, joined_at)
                VALUES (:user_id, :challenge_id, 0, NOW())";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':challenge_id' => $challenge_id
        ]);
        return $this->conn->lastInsertId();
    }

    public function getUserChallenges($user_id) {
        $sql = "SELECT c.*, uc.points_earned, uc.completed_at, uc.joined_at,
                CASE 
                    WHEN uc.completed_at IS NOT NULL THEN 'completed'
                    WHEN c.end_date < CURDATE() THEN 'expired'
                    WHEN uc.points_earned >= c.target_points THEN 'achieved'
                    ELSE 'in_progress'
                END as status
                FROM user_challenges uc
                JOIN challenges c ON uc.challenge_id = c.id
                WHERE uc.user_id = :user_id
                ORDER BY uc.joined_at DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateChallengeProgress($user_id, $challenge_id, $points) {
        $sql = "UPDATE user_challenges 
                SET points_earned = points_earned + :points
                WHERE user_id = :user_id AND challenge_id = :challenge_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':points' => $points,
            ':user_id' => $user_id,
            ':challenge_id' => $challenge_id
        ]);

        // Check if challenge is completed
        $this->checkChallengeCompletion($user_id, $challenge_id);
    }

    private function checkChallengeCompletion($user_id, $challenge_id) {
        $sql = "SELECT uc.points_earned, c.target_points, c.reward_points, uc.completed_at
                FROM user_challenges uc
                JOIN challenges c ON uc.challenge_id = c.id
                WHERE uc.user_id = :user_id AND uc.challenge_id = :challenge_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':challenge_id' => $challenge_id
        ]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data && $data['points_earned'] >= $data['target_points'] && !$data['completed_at']) {
            // Mark as completed
            $updateSql = "UPDATE user_challenges 
                         SET completed_at = NOW() 
                         WHERE user_id = :user_id AND challenge_id = :challenge_id";
            $updateStmt = $this->conn->prepare($updateSql);
            $updateStmt->execute([
                ':user_id' => $user_id,
                ':challenge_id' => $challenge_id
            ]);

            // Award reward points to user
            require_once __DIR__ . '/UserController.php';
            $userController = new UserController();
            $userController->addPointsToUser($user_id, $data['reward_points']);

            return true;
        }
        return false;
    }

    public function leaveChallenge($user_id, $challenge_id) {
        $sql = "DELETE FROM user_challenges WHERE user_id = :user_id AND challenge_id = :challenge_id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':user_id' => $user_id,
            ':challenge_id' => $challenge_id
        ]);
    }

    public function getChallengeLeaderboard($challenge_id, $limit = 10) {
        $sql = "SELECT u.id, u.username, u.avatar_url, uc.points_earned,
                RANK() OVER (ORDER BY uc.points_earned DESC) as rank
                FROM user_challenges uc
                JOIN users u ON uc.user_id = u.id
                WHERE uc.challenge_id = :challenge_id
                ORDER BY uc.points_earned DESC
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':challenge_id', $challenge_id, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getActiveChallengesForUser($user_id) {
        $sql = "SELECT c.*, uc.points_earned, uc.joined_at,
                (c.target_points - uc.points_earned) as points_remaining,
                ROUND((uc.points_earned / c.target_points) * 100, 2) as progress_percentage
                FROM user_challenges uc
                JOIN challenges c ON uc.challenge_id = c.id
                WHERE uc.user_id = :user_id 
                AND c.is_active = 1 
                AND c.end_date >= CURDATE()
                AND uc.completed_at IS NULL
                ORDER BY c.end_date ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>