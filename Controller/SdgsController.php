<?php
require_once __DIR__ . '/../bd.php';
require_once __DIR__ . '/../Model/Sdgs.php';

class SdgsController {

    public function list() {
        $sdgs = Sdgs::getAll();
        include './View/BackOffice/list_sdgs.php';
    }

    public function addSdg(Sdgs $sdg): bool {
        $db = bd::getConnection();
        $sql = "INSERT INTO sdgs 
                (sdg_number, title, description, color_hex)
                VALUES (:sdg_number, :title, :description, :color_hex)";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':sdg_number' => $sdg->getSdgNumber(),
            ':title' => $sdg->getTitle(),
            ':description' => $sdg->getDescription(),
            ':color_hex' => $sdg->getColorHex()
        ]);
    }

    public function getAllSdgs(): array {
        $db = bd::getConnection();
        $stmt = $db->query("SELECT * FROM sdgs");
        $sdgs = [];
        while ($row = $stmt->fetch()) {
            $sdgs[] = new Sdgs(
                $row['id'], 
                $row['sdg_number'], 
                $row['title'], 
                $row['description'], 
                $row['color_hex']
            );
        }
        return $sdgs;
    }

    public function getSdgById(int $id): ?Sdgs {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM sdgs WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new Sdgs(
                $row['id'], 
                $row['sdg_number'], 
                $row['title'], 
                $row['description'], 
                $row['color_hex']
            );
        }
        return null;
    }

    public function getSdgByNumber(int $sdgNumber): ?Sdgs {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM sdgs WHERE sdg_number = :sdg_number");
        $stmt->execute([':sdg_number' => $sdgNumber]);
        $row = $stmt->fetch();
        if ($row) {
            return new Sdgs(
                $row['id'], 
                $row['sdg_number'], 
                $row['title'], 
                $row['description'], 
                $row['color_hex']
            );
        }
        return null;
    }

    public function updateSdg(Sdgs $sdg): bool {
        $db = bd::getConnection();
        $sql = "UPDATE sdgs 
                SET sdg_number = :sdg_number, 
                    title = :title, 
                    description = :description, 
                    color_hex = :color_hex
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':sdg_number' => $sdg->getSdgNumber(),
            ':title' => $sdg->getTitle(),
            ':description' => $sdg->getDescription(),
            ':color_hex' => $sdg->getColorHex(),
            ':id' => $sdg->getId()
        ]);
    }

    public function deleteSdg(int $id): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM sdgs WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Handle form submissions directly
    public function handleRequest() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $actionType = $_POST['action'] ?? '';
            
            switch ($actionType) {
                case 'add':
                    $sdg = new Sdgs(
                        0, // ID will be auto-generated
                        (int)$_POST['sdg_number'],
                        $_POST['title'],
                        $_POST['description'],
                        $_POST['color_hex']
                    );
                    
                    if ($this->addSdg($sdg)) {
                        header('Location: ../View/BackOffice/list_sdgs.php?success=added');
                    } else {
                        header('Location: ../View/BackOffice/list_sdgs.php?error=add_failed');
                    }
                    exit();
                    
                case 'update':
                    $sdg = new Sdgs(
                        (int)$_POST['id'],
                        (int)$_POST['sdg_number'],
                        $_POST['title'],
                        $_POST['description'],
                        $_POST['color_hex']
                    );
                    
                    if ($this->updateSdg($sdg)) {
                        header('Location: ../View/BackOffice/list_sdgs.php?success=updated');
                    } else {
                        header('Location: ../View/BackOffice/list_sdgs.php?error=update_failed');
                    }
                    exit();
                    
                case 'delete':
                    if ($this->deleteSdg((int)$_POST['id'])) {
                        header('Location: ../View/BackOffice/list_sdgs.php?success=deleted');
                    } else {
                        header('Location: ../View/BackOffice/list_sdgs.php?error=delete_failed');
                    }
                    exit();
            }
        }
        
        // If it's a GET request for getting sdg data
        if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
            $sdg = $this->getSdgById((int)$_GET['id']);
            if ($sdg) {
                header('Content-Type: application/json');
                echo json_encode([
                    'success' => true,
                    'data' => [
                        'id' => $sdg->getId(),
                        'sdg_number' => $sdg->getSdgNumber(),
                        'title' => $sdg->getTitle(),
                        'description' => $sdg->getDescription(),
                        'color_hex' => $sdg->getColorHex()
                    ]
                ]);
            } else {
                header('Content-Type: application/json');
                echo json_encode(['success' => false, 'message' => 'SDG not found']);
            }
            exit();
        }
    }

    public function searchSdgs(string $searchTerm): array {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM sdgs WHERE title LIKE :search OR sdg_number = :number");
        $stmt->execute([
            ':search' => '%' . $searchTerm . '%',
            ':number' => is_numeric($searchTerm) ? (int)$searchTerm : -1
        ]);
        
        $sdgs = [];
        while ($row = $stmt->fetch()) {
            $sdgs[] = new Sdgs(
                $row['id'], 
                $row['sdg_number'], 
                $row['title'], 
                $row['description'], 
                $row['color_hex']
            );
        }
        return $sdgs;
    }
}

// If this file is called directly, handle the request
if (basename($_SERVER['PHP_SELF']) === 'SdgsController.php') {
    $controller = new SdgsController();
    $controller->handleRequest();
}
?>