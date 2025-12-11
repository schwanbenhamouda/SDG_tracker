<?php
require_once __DIR__ . '/../model/integration.php';
require_once __DIR__ . '/../bd.php';

class IntegrationC {
    
   public function addIntegration(Integration $integration): bool {
    $db = bd::getConnection(); 
    $sql = "INSERT INTO integrations (user_id, api_nom, type_integration, date_integration, statut, description)
            VALUES (:user_id, :api_nom, :type_integration, :date_integration, :statut, :description)";
    
    $stmt = $db->prepare($sql);
    return $stmt->execute([
        ':user_id' => $integration->getUserId(),          
        ':api_nom' => $integration->getApiNom(),
        ':type_integration' => $integration->getTypeIntegration(),
        ':date_integration' => $integration->getDateIntegration(),
        ':statut' => $integration->getStatus(),
        ':description' => $integration->getDescription(),
    ]);
}

    public function getAllIntegration(): array {
        $db = bd::getConnection();
        $stmt = $db->query("SELECT * FROM integrations");
        $integrations = [];
        while ($row = $stmt->fetch()) {
            $integrations[] = new Integration(
                $row['id'], 
                $row['user_id'], 
                $row['api_nom'], 
                $row['type_integration'],
                $row['date_integration'],
                $row['statut'], 
                $row['description']
            );
        }
        return $integrations;
    }

    public function getIntegrationById(int $id): ?Integration {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM integrations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            return new Integration(
                $row['id'],
                $row['user_id'],
                $row['api_nom'],
                $row['type_integration'],
                $row['date_integration'],
                $row['statut'],
                $row['description']
            );
        }
        return null;
    }

    public function getIntegrationJson(int $id): ?array {
        $integration = $this->getIntegrationById($id);
        if ($integration) {
            return [
                'id' => $integration->getId(),
                'user_id' => $integration->getUserId(),
                'api_nom' => $integration->getApiNom(),
                'type_integration' => $integration->getTypeIntegration(),
                'date_integration' => $integration->getDateIntegration(),
                'status' => $integration->getStatus(),
                'description' => $integration->getDescription()
            ];
        }
        return null;
    }

    public function updateIntegration(Integration $integration): bool {
        $db = bd::getConnection();
        $sql = "UPDATE integrations SET user_id = :user_id, api_nom = :api_nom, type_integration = :type_integration, date_integration = :date_integration, statut = :statut, description = :description WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id' => $integration->getId(),
            ':user_id' => $integration->getUserId(),
            ':api_nom' => $integration->getApiNom(),
            ':type_integration' => $integration->getTypeIntegration(),
            ':date_integration' => $integration->getDateIntegration(),
            ':statut' => $integration->getStatus(),
            ':description' => $integration->getDescription(),
        ]);
    }

    public function deleteIntegration(int $id): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM integrations WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
public function searchIntegration($query) {
        $db = bd::getConnection();
        $sql = "SELECT * FROM integrations 
                WHERE api_nom LIKE :query 
                   OR type_integration LIKE :query 
                   OR statut LIKE :query 
                   OR description LIKE :query
                ORDER BY id DESC";
        try {
            $req = $db->prepare($sql);
            $req->execute(['query' => '%' . $query . '%']);
            $integrations = [];
            while ($row = $req->fetch(PDO::FETCH_ASSOC)) {
                $integrations[] = new Integration(
                    $row['id'],
                    $row['user_id'],
                    $row['api_nom'],
                    $row['type_integration'],
                    $row['date_integration'],
                    $row['statut'],
                    $row['description']
                );
            }
            return $integrations;
        } catch (Exception $e) {
            error_log('Search error: ' . $e->getMessage());
            return [];
        }
    }
}


// ✅ Endpoint : obtenir une intégration par ID
if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
    $integrationC = new IntegrationC();
    $integration = $integrationC->getIntegrationById((int)$_GET['id']);
    header('Content-Type: application/json');
    echo json_encode($integration ? [
        'id' => $integration->getId(),
        'user_id' => $integration->getUserId(),
        'api_nom' => $integration->getApiNom(),
        'type_integration' => $integration->getTypeIntegration(),
        'date_integration' => $integration->getDateIntegration(),
        'status' => $integration->getStatus(),
        'description' => $integration->getDescription()
    ] : ['error' => 'Integration not found']);
    exit;
}
// ✅ Endpoint pour la recherche AJAX
if (isset($_GET['action']) && $_GET['action'] === 'search' && isset($_GET['q'])) {
    $integrationC = new IntegrationC();
    $results = $integrationC->searchIntegration($_GET['q']);

    header('Content-Type: application/json');
    
    // Convertir les objets Integration en tableau pour JSON
    $data = [];
    foreach ($results as $integration) {
        $data[] = [
            'id' => $integration->getId(),
            'user_id' => $integration->getUserId(),
            'api_nom' => $integration->getApiNom(),
            'type_integration' => $integration->getTypeIntegration(),
            'date_integration' => $integration->getDateIntegration(),
            'status' => $integration->getStatus(), // Note: 'status' pas 'statut'
            'description' => $integration->getDescription()
        ];
    }
    
    echo json_encode($data);
    exit();
}
// ✅ Nouvel endpoint pour l'ajout d'intégration via AJAX
if (isset($_GET['action']) && $_GET['action'] === 'add_integration_ajax') {
    header('Content-Type: application/json');
    
    try {
        // Récupérer les données POST
        $user_id = (int)$_POST['user_id'];
        $api_nom = trim($_POST['api_nom']);
        $type_integration = trim($_POST['type_integration']);
        $date_integration = trim($_POST['date_integration']);
        $status = trim($_POST['status']);
        $description = trim($_POST['description']);

        // Validation des données
        if (empty($api_nom) || empty($type_integration) || empty($date_integration) || empty($status)) {
            throw new Exception('All required fields must be filled');
        }

        if ($user_id <= 0) {
            throw new Exception('Invalid user ID');
        }

        // Vérifier si l'intégration existe déjà
        $integrationC = new IntegrationC();
        $allIntegrations = $integrationC->getAllIntegration();
        $integrationExists = false;
        
        foreach ($allIntegrations as $existingIntegration) {
            if (strtolower($existingIntegration->getApiNom()) === strtolower($api_nom) && 
                $existingIntegration->getUserId() === $user_id) {
                $integrationExists = true;
                break;
            }
        }
        
        if ($integrationExists) {
            throw new Exception('Integration for this API and user already exists!');
        }

        // Créer et ajouter l'intégration
        $integration = new Integration(0, $user_id, $api_nom, $type_integration, $date_integration, $status, $description);
        
        if ($integrationC->addIntegration($integration)) {
            echo json_encode([
                'success' => true,
                'message' => 'Integration added successfully!',
                'integration_id' => $integration->getId() // Si votre méthode retourne l'ID
            ]);
        } else {
            throw new Exception('Failed to add integration to database');
        }

    } catch (Exception $e) {
        echo json_encode([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
    exit();
}
?>