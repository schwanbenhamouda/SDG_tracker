<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../model/UserRelationship.php';

class UserRelationshipController {

    public function followUser(UserRelationship $relationship): bool {
        // Check if already following
        if ($this->isFollowing($relationship->getFollowerId(), $relationship->getFollowingId())) {
            return false;
        }

        $db = Database::getConnection();
        $sql = "INSERT INTO user_relationships (follower_id, following_id) VALUES (:follower_id, :following_id)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':follower_id' => $relationship->getFollowerId(),
            ':following_id' => $relationship->getFollowingId()
        ]);
    }

    public function unfollowUser(int $follower_id, int $following_id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM user_relationships WHERE follower_id = :follower_id AND following_id = :following_id");
        return $stmt->execute([
            ':follower_id' => $follower_id,
            ':following_id' => $following_id
        ]);
    }

    public function isFollowing(int $follower_id, int $following_id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_relationships WHERE follower_id = :follower_id AND following_id = :following_id");
        $stmt->execute([':follower_id' => $follower_id, ':following_id' => $following_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getFollowers(int $user_id): array {
        $db = Database::getConnection();
        $sql = "SELECT u.id, u.username, u.avatar_url, u.total_points, ur.created_at 
                FROM users u 
                JOIN user_relationships ur ON u.id = ur.follower_id 
                WHERE ur.following_id = :user_id 
                ORDER BY ur.created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        
        $followers = [];
        while ($row = $stmt->fetch()) {
            $followers[] = $row;
        }
        return $followers;
    }

    public function getFollowing(int $user_id): array {
        $db = Database::getConnection();
        $sql = "SELECT u.id, u.username, u.avatar_url, u.total_points, ur.created_at 
                FROM users u 
                JOIN user_relationships ur ON u.id = ur.following_id 
                WHERE ur.follower_id = :user_id 
                ORDER BY ur.created_at DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':user_id' => $user_id]);
        
        $following = [];
        while ($row = $stmt->fetch()) {
            $following[] = $row;
        }
        return $following;
    }

    public function getFollowerCount(int $user_id): int {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_relationships WHERE following_id = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchColumn();
    }

    public function getFollowingCount(int $user_id): int {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_relationships WHERE follower_id = :user_id");
        $stmt->execute([':user_id' => $user_id]);
        return $stmt->fetchColumn();
    }
}
?>