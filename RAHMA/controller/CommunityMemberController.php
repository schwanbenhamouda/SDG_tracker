<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../model/CommunityMember.php';

class CommunityMemberController {

    public function joinCommunity(CommunityMember $member): bool {
        // Check if already a member
        if ($this->isMember($member->getUserId(), $member->getCommunityId())) {
            return false;
        }

        $db = Database::getConnection();
        $sql = "INSERT INTO community_members (user_id, community_id, role) VALUES (:user_id, :community_id, :role)";
        $stmt = $db->prepare($sql);
        $result = $stmt->execute([
            ':user_id' => $member->getUserId(),
            ':community_id' => $member->getCommunityId(),
            ':role' => $member->getRole()
        ]);
        
        if ($result) {
            // Update community stats
            $communityController = new CommunityController();
            $communityController->updateCommunityStats($member->getCommunityId());
        }
        
        return $result;
    }

    public function leaveCommunity(int $user_id, int $community_id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM community_members WHERE user_id = :user_id AND community_id = :community_id");
        $result = $stmt->execute([':user_id' => $user_id, ':community_id' => $community_id]);
        
        if ($result) {
            // Update community stats
            $communityController = new CommunityController();
            $communityController->updateCommunityStats($community_id);
        }
        
        return $result;
    }

    public function isMember(int $user_id, int $community_id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM community_members WHERE user_id = :user_id AND community_id = :community_id");
        $stmt->execute([':user_id' => $user_id, ':community_id' => $community_id]);
        return $stmt->fetchColumn() > 0;
    }

    public function getCommunityMembers(int $community_id): array {
        $db = Database::getConnection();
        $sql = "SELECT u.id, u.username, u.avatar_url, u.total_points, cm.role, cm.joined_at 
                FROM users u 
                JOIN community_members cm ON u.id = cm.user_id 
                WHERE cm.community_id = :community_id 
                ORDER BY cm.role DESC, u.total_points DESC";
        $stmt = $db->prepare($sql);
        $stmt->execute([':community_id' => $community_id]);
        
        $members = [];
        while ($row = $stmt->fetch()) {
            $members[] = $row; // Return array for view compatibility
        }
        return $members;
    }

    public function updateMemberRole(int $user_id, int $community_id, string $role): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("UPDATE community_members SET role = :role WHERE user_id = :user_id AND community_id = :community_id");
        return $stmt->execute([
            ':role' => $role,
            ':user_id' => $user_id,
            ':community_id' => $community_id
        ]);
    }

    public function getMemberCount(int $community_id): int {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM community_members WHERE community_id = :community_id");
        $stmt->execute([':community_id' => $community_id]);
        return $stmt->fetchColumn();
    }
}
?>