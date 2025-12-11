<?php
require_once __DIR__ . '/../Model/user.php';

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

class UserController {
    private $conn;

    public function __construct() {
        global $pdo;
        $this->conn = $pdo;
    }

    public function addUser(User $user) {
        $sql = "INSERT INTO users (username, email, password_hash, role, avatar_url, country, age_group, total_points, current_level)
                VALUES (:username, :email, :password_hash, :role, :avatar_url, :country, :age_group, :total_points, :current_level)";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([
            ':username' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':password_hash' => $user->getPasswordHash(),
            ':role' => $user->getRole(),
            ':avatar_url' => $user->getAvatarUrl(),
            ':country' => $user->getCountry(),
            ':age_group' => $user->getAgeGroup(),
            ':total_points' => $user->getTotalPoints(),
            ':current_level' => $user->getCurrentLevel()
        ]);
        return $this->conn->lastInsertId();
    }

    public function getAllUsers() {
        $sql = "SELECT * FROM users ORDER BY total_points DESC";
        $stmt = $this->conn->query($sql);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserById($id) {
        $sql = "SELECT * FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':id' => $id]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new User(
                $data['id'],
                $data['username'],
                $data['email'],
                $data['password_hash'],
                $data['role'],
                $data['avatar_url'],
                $data['country'],
                $data['age_group'],
                $data['total_points'] ?? 0,
                $data['current_level'] ?? 'bronze',
                $data['created_at']
            );
        }
        return null;
    }

    public function getUserByEmail($email) {
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':email' => $email]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($data) {
            return new User(
                $data['id'],
                $data['username'],
                $data['email'],
                $data['password_hash'],
                $data['role'],
                $data['avatar_url'],
                $data['country'],
                $data['age_group'],
                $data['total_points'] ?? 0,
                $data['current_level'] ?? 'bronze',
                $data['created_at']
            );
        }
        return null;
    }

    public function updateUser(User $user) {
        $sql = "UPDATE users 
                SET username = :username, email = :email, password_hash = :password_hash,
                    role = :role, avatar_url = :avatar_url, country = :country, 
                    age_group = :age_group, total_points = :total_points, current_level = :current_level
                WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([
            ':username' => $user->getUsername(),
            ':email' => $user->getEmail(),
            ':password_hash' => $user->getPasswordHash(),
            ':role' => $user->getRole(),
            ':avatar_url' => $user->getAvatarUrl(),
            ':country' => $user->getCountry(),
            ':age_group' => $user->getAgeGroup(),
            ':total_points' => $user->getTotalPoints(),
            ':current_level' => $user->getCurrentLevel(),
            ':id' => $user->getId()
        ]);
    }

    public function deleteUser($id) {
        $sql = "DELETE FROM users WHERE id = :id";
        $stmt = $this->conn->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    public function verifyLogin($email, $password) {
        $user = $this->getUserByEmail($email);
        if ($user && password_verify($password, $user->getPasswordHash())) {
            return $user;
        }
        return null;
    }

    // Gamification Methods (Business Logic)
    public function addPointsToUser($user_id, $points) {
        $user = $this->getUserById($user_id);
        if ($user) {
            $newPoints = $user->getTotalPoints() + $points;
            $newLevel = $this->calculateLevel($newPoints);
            
            $sql = "UPDATE users SET total_points = :total_points, current_level = :current_level WHERE id = :id";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([
                ':total_points' => $newPoints,
                ':current_level' => $newLevel,
                ':id' => $user_id
            ]);
            return true;
        }
        return false;
    }

    public function calculateLevel($points) {
        if ($points >= 1000) {
            return 'gold';
        } elseif ($points >= 500) {
            return 'silver';
        } else {
            return 'bronze';
        }
    }

    public function getLevelProgress($user_id) {
        $user = $this->getUserById($user_id);
        if (!$user) return 0;

        $points = $user->getTotalPoints();
        $level = $user->getCurrentLevel();
        
        $currentLevelPoints = 0;
        $nextLevelPoints = 0;

        switch ($level) {
            case 'bronze':
                $currentLevelPoints = 0;
                $nextLevelPoints = 500;
                break;
            case 'silver':
                $currentLevelPoints = 500;
                $nextLevelPoints = 1000;
                break;
            case 'gold':
                return 100; // Max level reached
        }

        $progress = (($points - $currentLevelPoints) / ($nextLevelPoints - $currentLevelPoints)) * 100;
        return min(100, max(0, $progress));
    }

    public function getPointsToNextLevel($user_id) {
        $user = $this->getUserById($user_id);
        if (!$user) return 0;

        $points = $user->getTotalPoints();
        $level = $user->getCurrentLevel();

        switch ($level) {
            case 'bronze':
                return max(0, 500 - $points);
            case 'silver':
                return max(0, 1000 - $points);
            case 'gold':
                return 0; // Already at max
            default:
                return 500;
        }
    }

    public function getLeaderboard($limit = 10, $role = null) {
        if ($role) {
            $sql = "SELECT * FROM users WHERE role = :role ORDER BY total_points DESC LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':role', $role, PDO::PARAM_STR);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        } else {
            $sql = "SELECT * FROM users ORDER BY total_points DESC LIMIT :limit";
            $stmt = $this->conn->prepare($sql);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getWeeklyLeaderboard($limit = 10) {
        // Get users who earned points in the last 7 days
        $sql = "SELECT u.* FROM users u 
                WHERE u.created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                ORDER BY u.total_points DESC 
                LIMIT :limit";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getUserRank($user_id) {
    try {
        // CORRECTION : Utiliser 'user_rank' au lieu de 'rank' (mot réservé)
        $sql = "SELECT COUNT(*) + 1 as user_rank 
                FROM users 
                WHERE total_points > (SELECT total_points FROM users WHERE id = :user_id)";
        
        $stmt = $this->conn->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // CORRECTION : Utiliser 'user_rank' au lieu de 'rank'
        return $result['user_rank'] ?? 0;
        
    } catch (PDOException $e) {
        error_log("Erreur calcul du rang utilisateur: " . $e->getMessage());
        return 0;
    }
}
}
?>