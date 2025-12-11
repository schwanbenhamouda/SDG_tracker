<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../model/CommunityChallenge.php';

class CommunityChallengeController {

    public function createChallenge(CommunityChallenge $challenge): bool {
        $db = Database::getConnection();
        $sql = "INSERT INTO community_challenges (community_id, title, description, target_type, target_value, start_date, end_date) 
                VALUES (:community_id, :title, :description, :target_type, :target_value, :start_date, :end_date)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':community_id' => $challenge->getCommunityId(),
            ':title' => $challenge->getTitle(),
            ':description' => $challenge->getDescription(),
            ':target_type' => $challenge->getTargetType(),
            ':target_value' => $challenge->getTargetValue(),
            ':start_date' => $challenge->getStartDate(),
            ':end_date' => $challenge->getEndDate()
        ]);
    }

    public function getCommunityChallenges(int $community_id, bool $active_only = true): array {
        $sql = "SELECT * FROM community_challenges WHERE community_id = :community_id";
        
        if ($active_only) {
            $sql .= " AND is_active = TRUE AND end_date >= CURDATE()";
        }
        
        $sql .= " ORDER BY start_date DESC"; // Changed from created_at to start_date
        
        $db = Database::getConnection();
        $stmt = $db->prepare($sql);
        $stmt->execute([':community_id' => $community_id]);
        
        $challenges = [];
        while ($row = $stmt->fetch()) {
            $challenges[] = new CommunityChallenge(
                $row['id'],
                $row['community_id'],
                $row['title'],
                $row['description'],
                $row['target_type'],
                $row['target_value'],
                $row['current_value'],
                $row['start_date'],
                $row['end_date'],
                $row['is_active']
            );
        }
        return $challenges;
    }

    public function getAllChallenges(): array {
        $sql = "SELECT cc.*, c.name as community_name 
                FROM community_challenges cc 
                JOIN communities c ON cc.community_id = c.id 
                ORDER BY cc.start_date DESC"; // Changed from created_at to start_date
        
        $db = Database::getConnection();
        $stmt = $db->query($sql);
        
        $challenges = [];
        while ($row = $stmt->fetch()) {
            $challenges[] = new CommunityChallenge(
                $row['id'],
                $row['community_id'],
                $row['title'],
                $row['description'],
                $row['target_type'],
                $row['target_value'],
                $row['current_value'],
                $row['start_date'],
                $row['end_date'],
                $row['is_active']
            );
        }
        return $challenges;
    }

    public function getChallengeById(int $id): ?CommunityChallenge {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM community_challenges WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new CommunityChallenge(
                $row['id'],
                $row['community_id'],
                $row['title'],
                $row['description'],
                $row['target_type'],
                $row['target_value'],
                $row['current_value'],
                $row['start_date'],
                $row['end_date'],
                $row['is_active']
            );
        }
        return null;
    }

    public function updateChallenge(CommunityChallenge $challenge): bool {
        $db = Database::getConnection();
        $sql = "UPDATE community_challenges 
                SET title = :title, description = :description, target_type = :target_type, 
                target_value = :target_value, start_date = :start_date, end_date = :end_date, 
                is_active = :is_active 
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':title' => $challenge->getTitle(),
            ':description' => $challenge->getDescription(),
            ':target_type' => $challenge->getTargetType(),
            ':target_value' => $challenge->getTargetValue(),
            ':start_date' => $challenge->getStartDate(),
            ':end_date' => $challenge->getEndDate(),
            ':is_active' => $challenge->getIsActive(),
            ':id' => $challenge->getId()
        ]);
    }

    public function deleteChallenge(int $id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM community_challenges WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getChallengeProgress(int $challenge_id): float {
        $challenge = $this->getChallengeById($challenge_id);
        
        if (!$challenge || $challenge->getTargetValue() == 0) {
            return 0;
        }

        $progress = ($challenge->getCurrentValue() / $challenge->getTargetValue()) * 100;
        return min(100, max(0, $progress));
    }

    public function updateChallengeProgress(int $challenge_id): bool {
        $challenge = $this->getChallengeById($challenge_id);
        if (!$challenge) return false;

        $db = Database::getConnection();
        
        switch($challenge->getTargetType()) {
            case 'points':
                $sql = "SELECT COALESCE(SUM(ua.points_earned), 0) as current_value 
                        FROM user_actions ua 
                        JOIN community_members cm ON ua.user_id = cm.user_id 
                        WHERE cm.community_id = :community_id 
                        AND ua.action_date BETWEEN :start_date AND :end_date";
                break;
            case 'co2_saved':
                $sql = "SELECT COALESCE(SUM(ua.co2_saved), 0) as current_value 
                        FROM user_actions ua 
                        JOIN community_members cm ON ua.user_id = cm.user_id 
                        WHERE cm.community_id = :community_id 
                        AND ua.action_date BETWEEN :start_date AND :end_date";
                break;
            case 'water_saved':
                $sql = "SELECT COALESCE(SUM(ua.water_saved), 0) as current_value 
                        FROM user_actions ua 
                        JOIN community_members cm ON ua.user_id = cm.user_id 
                        WHERE cm.community_id = :community_id 
                        AND ua.action_date BETWEEN :start_date AND :end_date";
                break;
            case 'actions_count':
                $sql = "SELECT COUNT(ua.id) as current_value 
                        FROM user_actions ua 
                        JOIN community_members cm ON ua.user_id = cm.user_id 
                        WHERE cm.community_id = :community_id 
                        AND ua.action_date BETWEEN :start_date AND :end_date";
                break;
            default:
                return false;
        }

        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':community_id' => $challenge->getCommunityId(),
            ':start_date' => $challenge->getStartDate(),
            ':end_date' => $challenge->getEndDate()
        ]);
        
        $current_value = $stmt->fetchColumn();
        
        // Update the challenge
        $sql = "UPDATE community_challenges SET current_value = :current_value WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':current_value' => $current_value,
            ':id' => $challenge_id
        ]);
    }
}
?>