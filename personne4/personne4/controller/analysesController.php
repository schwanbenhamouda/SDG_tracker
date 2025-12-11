<?php
require_once __DIR__ . '/../model/analyses.php';   
require_once __DIR__ . '/../bd.php';

class AnalyticsC {
    
    public function addAnalyses(Analytics $analytics): bool {
        $db = bd::getConnection(); 
        $sql = "INSERT INTO analyses (user_id, co2_economized, eau_economized, energie_economized, date_analyse)
                VALUES (:user_id, :co2_economized, :eau_economized, :energie_economized, :date_analyse)";
        
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':user_id' => $analytics->getUserId(),
            ':co2_economized' => $analytics->getCo2Economized(),
            ':eau_economized' => $analytics->getEauEconomized(),
            ':energie_economized' => $analytics->getEnergieEconomized(),
            ':date_analyse' => $analytics->getDateAnalyse(),
        ]);
    }

    public function getAllAnalyses(): array {
        $db = bd::getConnection();
        $stmt = $db->query("SELECT * FROM analyses");
        $analytics = [];
        while ($row = $stmt->fetch()) {
            $analytic = new Analytics();
            $analytic->setId($row['id']);
            $analytic->setUserId($row['user_id']);
            $analytic->setCo2Economized($row['co2_economized']);
            $analytic->setEauEconomized($row['eau_economized']);
            $analytic->setEnergieEconomized($row['energie_economized']);
            $analytic->setDateAnalyse($row['date_analyse']);
            $analytics[] = $analytic;
        }
        return $analytics;
    }

    public function getAnalysesById(int $id): ?Analytics {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM analyses WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();
        if ($row) {
            $analytic = new Analytics();
            $analytic->setId($row['id']);
            $analytic->setUserId($row['user_id']);
            $analytic->setCo2Economized($row['co2_economized']);
            $analytic->setEauEconomized($row['eau_economized']);
            $analytic->setEnergieEconomized($row['energie_economized']);
            $analytic->setDateAnalyse($row['date_analyse']);
            return $analytic;
        }
        return null;
    }

    public function getAnalyticsJson(int $id): ?array {
        $analytics = $this->getAnalysesById($id);
        if ($analytics) {
            return [
                'id' => $analytics->getId(),
                'user_id' => $analytics->getUserId(),
                'co2_economized' => $analytics->getCo2Economized(),
                'eau_economized' => $analytics->getEauEconomized(),
                'energie_economized' => $analytics->getEnergieEconomized(),
                'date_analyse' => $analytics->getDateAnalyse()
            ];
        }
        return null;
    }

    public function updateAnalyses(Analytics $analyse): bool {
        $db = bd::getConnection();
        $sql = "UPDATE analyses 
                SET user_id = :user_id, 
                    co2_economized = :co2_economized, 
                    eau_economized = :eau_economized, 
                    energie_economized = :energie_economized, 
                    date_analyse = :date_analyse
                WHERE id = :id";
        $stmt = $db->prepare($sql);
        return $stmt->execute([
            ':id' => $analyse->getId(),
            ':user_id' => $analyse->getUserId(),
            ':co2_economized' => $analyse->getCo2Economized(),
            ':eau_economized' => $analyse->getEauEconomized(),
            ':energie_economized' => $analyse->getEnergieEconomized(),
            ':date_analyse' => $analyse->getDateAnalyse(),
        ]);
    }

    public function deleteAnalyse(int $id): bool {
        $db = bd::getConnection();
        $stmt = $db->prepare("DELETE FROM analyses WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }
// CORRECTION : Méthode pour rechercher des analyses (version améliorée)
    public function searchAnalyses(string $search): array {
        $db = bd::getConnection();
        $sql = "SELECT * FROM analyses 
                WHERE user_id LIKE :search 
                   OR date_analyse LIKE :search
                   OR co2_economized LIKE :search
                   OR eau_economized LIKE :search
                   OR energie_economized LIKE :search
                ORDER BY date_analyse DESC, id DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':search' => '%' . $search . '%']);
        
        $analytics = [];
        while ($row = $stmt->fetch()) {
            $analytic = new Analytics();
            $analytic->setId($row['id']);
            $analytic->setUserId($row['user_id']);
            $analytic->setCo2Economized($row['co2_economized']);
            $analytic->setEauEconomized($row['eau_economized']);
            $analytic->setEnergieEconomized($row['energie_economized']);
            $analytic->setDateAnalyse($row['date_analyse']);
            $analytics[] = $analytic;
        }
        return $analytics;
    }
       // NOUVELLE MÉTHODE : Pour la recherche AJAX (retourne directement un tableau associatif)
    public function searchAnalysesForAjax(string $search): array {
        $db = bd::getConnection();
        $sql = "SELECT * FROM analyses 
                WHERE user_id LIKE :search 
                   OR date_analyse LIKE :search
                   OR co2_economized LIKE :search
                   OR eau_economized LIKE :search
                   OR energie_economized LIKE :search
                ORDER BY date_analyse DESC, id DESC";
        
        $stmt = $db->prepare($sql);
        $stmt->execute([':search' => '%' . $search . '%']);
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Méthode pour obtenir les statistiques globales
    public function getGlobalStats(): array {
        $db = bd::getConnection();
        $stats = [];
        
        // Total CO2 économisé
        $stmt = $db->query("SELECT SUM(co2_economized) as total_co2 FROM analyses");
        $row = $stmt->fetch();
        $stats['total_co2'] = $row['total_co2'] ?? 0;
        
        // Total eau économisée
        $stmt = $db->query("SELECT SUM(eau_economized) as total_eau FROM analyses");
        $row = $stmt->fetch();
        $stats['total_eau'] = $row['total_eau'] ?? 0;
        
        // Total énergie économisée
        $stmt = $db->query("SELECT SUM(energie_economized) as total_energie FROM analyses");
        $row = $stmt->fetch();
        $stats['total_energie'] = $row['total_energie'] ?? 0;
        
        // Nombre total d'analyses
        $stmt = $db->query("SELECT COUNT(*) as total_analyses FROM analyses");
        $row = $stmt->fetch();
        $stats['total_analyses'] = $row['total_analyses'] ?? 0;
        
        return $stats;
    }

}

// Endpoint pour récupérer les données d'analyse en JSON
if (isset($_GET['action']) && $_GET['action'] === 'get' && isset($_GET['id'])) {
    $analyticsC = new AnalyticsC();
    $analytics = $analyticsC->getAnalyticsJson((int)$_GET['id']);
    
    header('Content-Type: application/json');
    if ($analytics) {
        echo json_encode($analytics);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Analytics not found']);
    }
    exit();
}


// CORRECTION : Gestion centralisée des endpoints
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['action'])) {
    $analyticsC = new AnalyticsC();
    
    switch ($_GET['action']) {
        case 'get':
            if (isset($_GET['id'])) {
                $analytics = $analyticsC->getAnalyticsJson((int)$_GET['id']);
                header('Content-Type: application/json');
                if ($analytics) {
                    echo json_encode($analytics);
                } else {
                    http_response_code(404);
                    echo json_encode(['error' => 'Analytics not found']);
                }
            }
            break;
            
        case 'global_stats':
            $stats = $analyticsC->getGlobalStats();
            header('Content-Type: application/json');
            echo json_encode($stats);
            break;
            
        case 'search':
            if (isset($_GET['q'])) {
                // CORRECTION : Utiliser la nouvelle méthode pour la recherche AJAX
                $results = $analyticsC->searchAnalysesForAjax($_GET['q']);
                header('Content-Type: application/json');
                echo json_encode($results);
            }
            break;
            
        case 'export_excel':
            $analytics = $analyticsC->getAllAnalyses();
            
            header('Content-Type: application/vnd.ms-excel');
            header('Content-Disposition: attachment; filename="analytics_export_' . date('Y-m-d') . '.xls"');
            
            echo "<table border='1'>";
            echo "<tr>
                    <th>ID</th>
                    <th>User ID</th>
                    <th>CO2 Economized (kg)</th>
                    <th>Water Economized (L)</th>
                    <th>Energy Economized (kWh)</th>
                    <th>Analysis Date</th>
                </tr>";
            
            foreach ($analytics as $analytic) {
                echo "<tr>
                        <td>" . $analytic->getId() . "</td>
                        <td>" . $analytic->getUserId() . "</td>
                        <td>" . number_format($analytic->getCo2Economized(), 2) . "</td>
                        <td>" . number_format($analytic->getEauEconomized(), 2) . "</td>
                        <td>" . number_format($analytic->getEnergieEconomized(), 2) . "</td>
                        <td>" . $analytic->getDateAnalyse() . "</td>
                    </tr>";
            }
            
            echo "</table>";
            break;
            
        default:
            http_response_code(400);
            echo json_encode(['error' => 'Invalid action']);
            break;
    }
    exit();
}
?>