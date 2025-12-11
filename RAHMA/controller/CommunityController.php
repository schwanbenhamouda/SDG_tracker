<?php
require_once __DIR__ . '/../database.php';
require_once __DIR__ . '/../model/Community.php';

class CommunityController {

    public function createCommunity(Community $community): bool {
        $db = Database::getConnection();
        $sql = "INSERT INTO communities (name, description, type, country, city, latitude, longitude, created_by) 
                VALUES (:name, :description, :type, :country, :city, :latitude, :longitude, :created_by)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $community->getName(),
            ':description' => $community->getDescription(),
            ':type' => $community->getType(),
            ':country' => $community->getCountry(),
            ':city' => $community->getCity(),
            ':latitude' => $community->getLatitude(),
            ':longitude' => $community->getLongitude(),
            ':created_by' => $community->getCreatedBy()
        ]);
    }

    public function getAllCommunities(): array {
        $db = Database::getConnection();
        $stmt = $db->query("SELECT * FROM communities ORDER BY created_at DESC");
        $communities = [];
        while ($row = $stmt->fetch()) {
            $communities[] = new Community(
                $row['id'],
                $row['name'],
                $row['description'],
                $row['type'],
                $row['country'],
                $row['city'],
                $row['latitude'],
                $row['longitude'],
                $row['created_by'],
                $row['created_at'],
                $row['total_members'],
                $row['total_points']
            );
        }
        return $communities;
    }

    public function getCommunityById(int $id): ?Community {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM communities WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new Community(
                $row['id'],
                $row['name'],
                $row['description'],
                $row['type'],
                $row['country'],
                $row['city'],
                $row['latitude'],
                $row['longitude'],
                $row['created_by'],
                $row['created_at'],
                $row['total_members'],
                $row['total_points']
            );
        }
        return null;
    }

    public function updateCommunity(Community $community): bool {
        $db = Database::getConnection();
        $sql = "UPDATE communities SET name = :name, description = :description, type = :type, 
                country = :country, city = :city, latitude = :latitude, longitude = :longitude 
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $community->getName(),
            ':description' => $community->getDescription(),
            ':type' => $community->getType(),
            ':country' => $community->getCountry(),
            ':city' => $community->getCity(),
            ':latitude' => $community->getLatitude(),
            ':longitude' => $community->getLongitude(),
            ':id' => $community->getId()
        ]);
    }

    public function deleteCommunity(int $id): bool {
        $db = Database::getConnection();
        $stmt = $db->prepare("DELETE FROM communities WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getCommunitiesByType(string $type): array {
        $db = Database::getConnection();
        $stmt = $db->prepare("SELECT * FROM communities WHERE type = :type ORDER BY created_at DESC");
        $stmt->execute([':type' => $type]);
        $communities = [];
        while ($row = $stmt->fetch()) {
            $communities[] = new Community(
                $row['id'],
                $row['name'],
                $row['description'],
                $row['type'],
                $row['country'],
                $row['city'],
                $row['latitude'],
                $row['longitude'],
                $row['created_by'],
                $row['created_at'],
                $row['total_members'],
                $row['total_points']
            );
        }
        return $communities;
    }

    public function updateCommunityStats(int $community_id): bool {
        $db = Database::getConnection();
        
        // Update total members
        $sql = "UPDATE communities SET total_members = (
                    SELECT COUNT(*) FROM community_members WHERE community_id = :community_id
                ) WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->execute([':community_id' => $community_id, ':id' => $community_id]);

        // Update total points
        $sql = "UPDATE communities SET total_points = (
                    SELECT COALESCE(SUM(ua.points_earned), 0) 
                    FROM user_actions ua 
                    JOIN community_members cm ON ua.user_id = cm.user_id 
                    WHERE cm.community_id = :community_id
                ) WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([':community_id' => $community_id, ':id' => $community_id]);
    }


    // Add this method to CommunityController
private function handleImageUpload($file, $communityId) {
    $uploadDir = __DIR__ . '/../uploads/communities/';
    $thumbDir = $uploadDir . 'thumbnails/';
    $originalDir = $uploadDir . 'original/';
    
    // Create directories if they don't exist
    if (!is_dir($thumbDir)) mkdir($thumbDir, 0777, true);
    if (!is_dir($originalDir)) mkdir($originalDir, 0777, true);
    
    // Generate unique filename
    $fileExtension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = 'community_' . $communityId . '_' . time() . '.' . $fileExtension;
    $originalPath = $originalDir . $fileName;
    $thumbPath = $thumbDir . $fileName;
    
    // Move uploaded file
    if (move_uploaded_file($file['tmp_name'], $originalPath)) {
        // Create thumbnail (300x300)
        $this->createThumbnail($originalPath, $thumbPath, 300, 300);
        return $fileName;
    }
    
    return null;
}

private function createThumbnail($sourcePath, $destPath, $width, $height) {
    $sourceImage = null;
    $extension = strtolower(pathinfo($sourcePath, PATHINFO_EXTENSION));
    
    switch ($extension) {
        case 'jpg':
        case 'jpeg':
            $sourceImage = imagecreatefromjpeg($sourcePath);
            break;
        case 'png':
            $sourceImage = imagecreatefrompng($sourcePath);
            break;
        case 'gif':
            $sourceImage = imagecreatefromgif($sourcePath);
            break;
        default:
            return false;
    }
    
    if (!$sourceImage) return false;
    
    $sourceWidth = imagesx($sourceImage);
    $sourceHeight = imagesy($sourceImage);
    
    // Create new image
    $thumbImage = imagecreatetruecolor($width, $height);
    
    // Preserve transparency for PNG and GIF
    if ($extension == 'png' || $extension == 'gif') {
        imagecolortransparent($thumbImage, imagecolorallocatealpha($thumbImage, 0, 0, 0, 127));
        imagealphablending($thumbImage, false);
        imagesavealpha($thumbImage, true);
    }
    
    // Resize image
    imagecopyresampled($thumbImage, $sourceImage, 0, 0, 0, 0, $width, $height, $sourceWidth, $sourceHeight);
    
    // Save thumbnail
    switch ($extension) {
        case 'jpg':
        case 'jpeg':
            imagejpeg($thumbImage, $destPath, 90);
            break;
        case 'png':
            imagepng($thumbImage, $destPath);
            break;
        case 'gif':
            imagegif($thumbImage, $destPath);
            break;
    }
    
    imagedestroy($sourceImage);
    imagedestroy($thumbImage);
    
    return true;
}
}
?>