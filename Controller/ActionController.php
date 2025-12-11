<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../Model/Action.php';

class ActionController {

    public function list() {
        $actions = Action::getAll();
        include './View/BackOffice/list_actions.php';
    }

    public function addAction(Action $action): bool {
        $db = bd::getConnection();
        $sql = "INSERT INTO eco_actions 
                (name, description, category_id, points_value, co2_saved_kg, water_saved_liters, energy_saved_kwh)
                VALUES (:name, :description, :category_id, :points_value, :co2_saved_kg, :water_saved_liters, :energy_saved_kwh)";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $action->getName(),
            ':description' => $action->getDescription(),
            ':category_id' => $action->getCategoryId(),
            ':points_value' => $action->getPointsValue(),
            ':co2_saved_kg' => $action->getCo2SavedKg(),
            ':water_saved_liters' => $action->getWaterSavedLiters(),
            ':energy_saved_kwh' => $action->getEnergySavedKwh(),
        ]);
    }

    public function getAllActions(): array {
        $db = bd::getConnection();
        $stmt = $db->query("SELECT * FROM eco_actions");
        $actions = [];
        while ($row = $stmt->fetch()) {
            $actions[] = new Action(
                $row['id'], 
                $row['name'], 
                $row['description'], 
                $row['category_id'], 
                $row['points_value'], 
                $row['co2_saved_kg'], 
                $row['water_saved_liters'],  
                $row['energy_saved_kwh']
            );
        }
        return $actions;
    }

    public function getActionById(int $id): ?Action {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM eco_actions WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new Action(
                $row['id'], 
                $row['name'], 
                $row['description'], 
                $row['category_id'], 
                $row['points_value'], 
                $row['co2_saved_kg'], 
                $row['water_saved_liters'],  
                $row['energy_saved_kwh']
            );
        }
        return null;
    }

    public function updateAction(Action $action): bool {
        $db = bd::getConnection();
        $sql = "UPDATE eco_actions 
                SET name = :name, 
                    description = :description, 
                    category_id = :category_id, 
                    points_value = :points_value, 
                    co2_saved_kg = :co2_saved_kg, 
                    water_saved_liters = :water_saved_liters, 
                    energy_saved_kwh = :energy_saved_kwh
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':name' => $action->getName(),
            ':description' => $action->getDescription(),
            ':category_id' => $action->getCategoryId(),
            ':points_value' => $action->getPointsValue(),
            ':co2_saved_kg' => $action->getCo2SavedKg(),
            ':water_saved_liters' => $action->getWaterSavedLiters(),
            ':energy_saved_kwh' => $action->getEnergySavedKwh(),
            ':id' => $action->getId()
        ]);
    }

    public function deleteAction(int $id): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM eco_actions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Handle form submissions directly
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $actionType = $_POST['action'] ?? '';
            
            switch ($actionType) {
                case 'add':
                    $action = new Action(
                        0, // ID will be auto-generated
                        $_POST['name'],
                        $_POST['description'],
                        (int)$_POST['category_id'],
                        (int)$_POST['points_value'],
                        (float)$_POST['co2_saved_kg'],
                        (float)$_POST['water_saved_liters'],
                        (float)$_POST['energy_saved_kwh']
                    );
                    
                    if ($this->addAction($action)) {
                        header('Location: ../View/BackOffice/list_actions.php?success=added');
                    } else {
                        header('Location: ../View/BackOffice/list_actions.php?error=add_failed');
                    }
                    exit();
                    
                case 'update':
                    $action = new Action(
                        (int)$_POST['id'],
                        $_POST['name'],
                        $_POST['description'],
                        (int)$_POST['category_id'],
                        (int)$_POST['points_value'],
                        (float)$_POST['co2_saved_kg'],
                        (float)$_POST['water_saved_liters'],
                        (float)$_POST['energy_saved_kwh']
                    );
                    
                    if ($this->updateAction($action)) {
                        header('Location: ../View/BackOffice/list_actions.php?success=updated');
                    } else {
                        header('Location: ../View/BackOffice/list_actions.php?error=update_failed');
                    }
                    exit();
                    
                case 'delete':
                    if ($this->deleteAction((int)$_POST['id'])) {
                        header('Location: ../View/BackOffice/list_actions.php?success=deleted');
                    } else {
                        header('Location: ../View/BackOffice/list_actions.php?error=delete_failed');
                    }
                    exit();
            }
        }
        
        // If it's a GET request for getting action data
        if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
            $action = $this->getActionById((int)$_GET['id']);
            if ($action) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'id' => $action->getId(),
                        'name' => $action->getName(),
                        'description' => $action->getDescription(),
                        'category_id' => $action->getCategoryId(),
                        'points_value' => $action->getPointsValue(),
                        'co2_saved_kg' => $action->getCo2SavedKg(),
                        'water_saved_liters' => $action->getWaterSavedLiters(),
                        'energy_saved_kwh' => $action->getEnergySavedKwh()
                    ]
                ]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'Action not found']);
            }
            exit();
        }
    }
    public function searchActions(string $searchTerm): array {
    $db = bd::getConnection();
    $stmt = $db->prepare("SELECT * FROM eco_actions WHERE name LIKE :search OR id = :id");
    $stmt->execute([
        ':search' => '%' . $searchTerm . '%',
        ':id' => is_numeric($searchTerm) ? (int)$searchTerm : -1
    ]);
    
    $actions = [];
    while ($row = $stmt->fetch()) {
        $actions[] = new Action(
            $row['id'], 
            $row['name'], 
            $row['description'], 
            $row['category_id'], 
            $row['points_value'], 
            $row['co2_saved_kg'], 
            $row['water_saved_liters'],  
            $row['energy_saved_kwh']
        );
    }
    return $actions;
    }
    
}

// If this file is called directly, handle the request
if (basename($_SERVER['PHP_SELF']) === 'ActionController.php') {
    $controller = new ActionController();
    $controller->handleRequest();
}

?>