<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../Model/ActionSdgMapping.php';
require_once __DIR__ . '/../Model/Action.php';
require_once __DIR__ . '/../Model/Sdgs.php';

class ActionSdgMappingController {

    // Ajouter un mapping action-SDG
    public function addMapping(ActionSdgMapping $mapping): bool {
        $db = bd::getConnection();
        
        // Vérifier si le mapping existe déjà
        if ($this->mappingExists($mapping->getActionId(), $mapping->getSdgId())) {
            return false;
        }
        
        $sql = "INSERT INTO action_sdg_mapping 
                (action_id, sdg_id, impact_weight)
                VALUES (:action_id, :sdg_id, :impact_weight)";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':action_id' => $mapping->getActionId(),
            ':sdg_id' => $mapping->getSdgId(),
            ':impact_weight' => $mapping->getImpactWeight()
        ]);
    }

    // Récupérer tous les mappings
    public function getAllMappings(): array {
        $db = bd::getConnection();
        $sql = "SELECT m.*, a.name as action_name, s.title as sdg_title, s.color_hex as sdg_color
                FROM action_sdg_mapping m
                JOIN eco_actions a ON m.action_id = a.id
                JOIN sdgs s ON m.sdg_id = s.id
                ORDER BY m.action_id, m.sdg_id";
        
        $stmt = $db->query($sql);
        $mappings = [];
        while ($row = $stmt->fetch()) {
            $mappings[] = [
                'mapping' => new ActionSdgMapping(
                    $row['id'],
                    $row['action_id'],
                    $row['sdg_id'],
                    $row['impact_weight']
                ),
                'action_name' => $row['action_name'],
                'sdg_title' => $row['sdg_title'],
                'sdg_color' => $row['sdg_color']
            ];
        }
        return $mappings;
    }

    // Récupérer les SDGs d'une action spécifique
    public function getSdgsByAction(int $actionId): array {
        $db = bd::getConnection();
        $sql = "SELECT m.*, s.sdg_number, s.title, s.color_hex
                FROM action_sdg_mapping m
                JOIN sdgs s ON m.sdg_id = s.id
                WHERE m.action_id = :action_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':action_id' => $actionId]);
        
        $sdgs = [];
        while ($row = $stmt->fetch()) {
            $sdgs[] = [
                'mapping_id' => $row['id'],
                'sdg_id' => $row['sdg_id'],
                'sdg_number' => $row['sdg_number'],
                'title' => $row['title'],
                'color_hex' => $row['color_hex'],
                'impact_weight' => $row['impact_weight']
            ];
        }
        return $sdgs;
    }

    // Récupérer les actions d'un SDG spécifique
    public function getActionsBySdg(int $sdgId): array {
        $db = bd::getConnection();
        $sql = "SELECT m.*, a.name, a.description, a.points_value
                FROM action_sdg_mapping m
                JOIN eco_actions a ON m.action_id = a.id
                WHERE m.sdg_id = :sdg_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':sdg_id' => $sdgId]);
        
        $actions = [];
        while ($row = $stmt->fetch()) {
            $actions[] = [
                'mapping_id' => $row['id'],
                'action_id' => $row['action_id'],
                'name' => $row['name'],
                'description' => $row['description'],
                'points_value' => $row['points_value'],
                'impact_weight' => $row['impact_weight']
            ];
        }
        return $actions;
    }

    // Vérifier si un mapping existe déjà
    public function mappingExists(int $actionId, int $sdgId): bool {
        $db = bd::getConnection();
        $sql = "SELECT COUNT(*) FROM action_sdg_mapping 
                WHERE action_id = :action_id AND sdg_id = :sdg_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ':action_id' => $actionId,
            ':sdg_id' => $sdgId
        ]);
        
        return $stmt->fetchColumn() > 0;
    }

    // Mettre à jour un mapping
    public function updateMapping(ActionSdgMapping $mapping): bool {
        $db = bd::getConnection();
        $sql = "UPDATE action_sdg_mapping 
                SET action_id = :action_id, 
                    sdg_id = :sdg_id, 
                    impact_weight = :impact_weight
                WHERE id = :id";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':action_id' => $mapping->getActionId(),
            ':sdg_id' => $mapping->getSdgId(),
            ':impact_weight' => $mapping->getImpactWeight(),
            ':id' => $mapping->getId()
        ]);
    }

    // Supprimer un mapping
    public function deleteMapping(int $id): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM action_sdg_mapping WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Supprimer tous les mappings d'une action
    public function deleteMappingsByAction(int $actionId): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM action_sdg_mapping WHERE action_id = :action_id");
        return $stmt->execute([':action_id' => $actionId]);
    }

    // Récupérer le nombre d'actions par SDG
    public function getActionCountBySDG(int $sdgId): int {
        $db = bd::getConnection();
        $sql = "SELECT COUNT(*) as action_count 
                FROM action_sdg_mapping 
                WHERE sdg_id = :sdg_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':sdg_id' => $sdgId]);
        
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result['action_count'] ?? 0;
    }

    // Optionnel : Récupérer le taux de complétion par SDG
    public function getCompletionRateBySDG(int $sdgId): int {
        $db = bd::getConnection();
        $sql = "SELECT 
                    COUNT(*) as total_actions,
                    SUM(CASE WHEN a.status = 'completed' THEN 1 ELSE 0 END) as completed_actions
                FROM action_sdg_mapping m
                JOIN eco_actions a ON m.action_id = a.id
                WHERE m.sdg_id = :sdg_id";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':sdg_id' => $sdgId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result['total_actions'] > 0) {
            return round(($result['completed_actions'] / $result['total_actions']) * 100);
        }
        return 0;
    }

    // Gérer les requêtes
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $actionType = $_POST['action'] ?? '';
            
            switch ($actionType) {
                case 'add':
                    $mapping = new ActionSdgMapping(
                        0,
                        (int)$_POST['action_id'],
                        (int)$_POST['sdg_id'],
                        (float)$_POST['impact_weight']
                    );
                    
                    if ($this->addMapping($mapping)) {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?success=added');
                    } else {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?error=add_failed');
                    }
                    exit();
                    
                case 'update':
                    $mapping = new ActionSdgMapping(
                        (int)$_POST['id'],
                        (int)$_POST['action_id'],
                        (int)$_POST['sdg_id'],
                        (float)$_POST['impact_weight']
                    );
                    
                    if ($this->updateMapping($mapping)) {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?success=updated');
                    } else {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?error=update_failed');
                    }
                    exit();
                    
                case 'delete':
                    if ($this->deleteMapping((int)$_POST['id'])) {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?success=deleted');
                    } else {
                        header('Location: ../View/BackOffice/list_action_sdg_mappings.php?error=delete_failed');
                    }
                    exit();
            }
        }
        
        // Si c'est une requête GET pour récupérer les données d'un mapping
        if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
            // Implémentez cette fonction si vous voulez éditer les mappings
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Not implemented yet']);
            exit();
        }
    }
    
}

// If this file is called directly, handle the request
if (basename($_SERVER['PHP_SELF']) === 'ActionSdgMappingController.php') {
    $controller = new ActionSdgMappingController();
    $controller->handleRequest();
}
?>