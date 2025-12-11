<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../model/CommunityPost.php';

class CommunityPostController {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function createPost(CommunityPost $post): bool {
        $sql = "INSERT INTO community_posts (community_id, user_id, title, content) VALUES (:community_id, :user_id, :title, :content)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ':community_id' => $post->getCommunityId(),
            ':user_id' => $post->getUserId(),
            ':title' => $post->getTitle(),
            ':content' => $post->getContent()
        ]);
    }

    public function getCommunityPosts(int $community_id, ?int $limit = null): array {
        $sql = "SELECT cp.*, u.username, u.avatar_url 
                FROM community_posts cp 
                JOIN users u ON cp.user_id = u.id 
                WHERE cp.community_id = :community_id 
                ORDER BY cp.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit";
        }
        
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':community_id', $community_id, PDO::PARAM_INT);
        if ($limit) {
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        }
        $stmt->execute();
        
        $posts = [];
        while ($row = $stmt->fetch()) {
            $posts[] = $row; // Return array for view compatibility
        }
        return $posts;
    }

    public function getPostById(int $id): ?CommunityPost {
        $stmt = $this->db->prepare("SELECT * FROM community_posts WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new CommunityPost(
                $row['id'],
                $row['community_id'],
                $row['user_id'],
                $row['title'],
                $row['content'],
                $row['created_at']
            );
        }
        return null;
    }

    public function updatePost(CommunityPost $post): bool {
        $stmt = $this->db->prepare("UPDATE community_posts SET title = :title, content = :content WHERE id = :id");
        return $stmt->execute([
            ':title' => $post->getTitle(),
            ':content' => $post->getContent(),
            ':id' => $post->getId()
        ]);
    }

    public function deletePost(int $id): bool {
        $stmt = $this->db->prepare("DELETE FROM community_posts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
    
    public function getAllPosts(): array {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM community_posts 
                ORDER BY created_at DESC
            ");
            $stmt->execute();
            $postsData = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            $posts = [];
            foreach ($postsData as $postData) {
                $post = new CommunityPost(
                    $postData['id'],
                    $postData['community_id'],
                    $postData['user_id'],
                    $postData['title'],
                    $postData['content'],
                    $postData['created_at']
                );
                $posts[] = $post;
            }
            
            return $posts;
        } catch (PDOException $e) {
            error_log("Error getting all posts: " . $e->getMessage());
            return [];
        }
    }
}
?>