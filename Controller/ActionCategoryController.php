<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../Model/ActionCategory.php';

class ActionCategoryController {

    public function getAllCategories(): array {
        $db = bd::getConnection();
        $stmt = $db->query("SELECT * FROM action_categories ORDER BY name");
        $categories = [];
        while ($row = $stmt->fetch()) {
            $categories[] = new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
        }
        return $categories;
    }

    public function getCategoryById(int $id): ?ActionCategory {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM action_categories WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
        }
        return null;
    }

    public function getCategoryByName(string $name): ?ActionCategory {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM action_categories WHERE name = :name");
        $stmt->execute([':name' => $name]);
        $row = $stmt->fetch();
        if ($row) {
            return new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
        }
        return null;
    }

    public function addCategory(ActionCategory $category): bool {
        $db = bd::getConnection();
        
        // Vérifier si la catégorie existe déjà
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM action_categories WHERE name = ?");
        $checkStmt->execute([$category->getName()]);
        
        if ($checkStmt->fetchColumn() > 0) {
            return false; // Catégorie existe déjà
        }
        
        $sql = "INSERT INTO action_categories (name, description) VALUES (:name, :description)";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $category->getName(),
            ':description' => $category->getDescription()
        ]);
    }

    public function updateCategory(ActionCategory $category): bool {
        $db = bd::getConnection();
        
        // Vérifier si un autre catégorie existe déjà (pour éviter les doublons)
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM action_categories WHERE name = ? AND id != ?");
        $checkStmt->execute([$category->getName(), $category->getId()]);
        
        if ($checkStmt->fetchColumn() > 0) {
            return false; // Nom déjà utilisé par une autre catégorie
        }
        
        $sql = "UPDATE action_categories 
                SET name = :name, 
                    description = :description
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $category->getName(),
            ':description' => $category->getDescription(),
            ':id' => $category->getId()
        ]);
    }

    public function deleteCategory(int $id): bool {
        $db = bd::getConnection();
        
        // Vérifier s'il y a des actions associées à cette catégorie
        $checkStmt = $db->prepare("SELECT COUNT(*) FROM eco_actions WHERE category_id = ?");
        $checkStmt->execute([$id]);
        $actionCount = $checkStmt->fetchColumn();
        
        if ($actionCount > 0) {
            return false; // Impossible de supprimer car il y a des actions associées
        }
        
        // Supprimer la catégorie
        $stmt = $db->prepare("DELETE FROM action_categories WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    public function getActionCountByCategory(int $categoryId): int {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT COUNT(*) FROM eco_actions WHERE category_id = ?");
        $stmt->execute([$categoryId]);
        return $stmt->fetchColumn();
    }

    public function getAllCategoriesWithActionCount(): array {
        $db = bd::getConnection();
        $sql = "SELECT c.*, 
                       (SELECT COUNT(*) FROM eco_actions WHERE category_id = c.id) as action_count
                FROM action_categories c
                ORDER BY c.name";
        
        $stmt = $db->query($sql);
        $categories = [];
        while ($row = $stmt->fetch()) {
            $category = new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
            $categories[] = [
                'category' => $category,
                'action_count' => $row['action_count']
            ];
        }
        return $categories;
    }

    public function searchCategories(string $searchTerm): array {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM action_categories WHERE name LIKE :search OR description LIKE :desc");
        $stmt->execute([
            ':search' => '%' . $searchTerm . '%',
            ':desc' => '%' . $searchTerm . '%'
        ]);
        
        $categories = [];
        while ($row = $stmt->fetch()) {
            $categories[] = new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
        }
        return $categories;
    }

    public function searchCategoriesWithActionCount(string $searchTerm): array {
        $db = bd::getConnection();
        $sql = "SELECT c.*, 
                       (SELECT COUNT(*) FROM eco_actions WHERE category_id = c.id) as action_count
                FROM action_categories c
                WHERE c.name LIKE ? OR c.id = ?
                ORDER BY c.name";
        
        $searchTermLike = "%$searchTerm%";
        $isNumericSearch = is_numeric($searchTerm);
        $idValue = $isNumericSearch ? (int)$searchTerm : 0;
        
        $stmt = $db->prepare($sql);
        $stmt->execute([$searchTermLike, $idValue]);
        
        $categories = [];
        while ($row = $stmt->fetch()) {
            $category = new ActionCategory(
                $row['id'], 
                $row['name'], 
                $row['description']
            );
            $categories[] = [
                'category' => $category,
                'action_count' => $row['action_count']
            ];
        }
        return $categories;
    }
}
?>