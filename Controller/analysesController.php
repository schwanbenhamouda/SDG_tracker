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

    // Méthode pour rechercher des analyses
    public function searchAnalyses(string $search): array {
        $db = bd::getConnection();
        $stmt = $db->prepare("SELECT * FROM analyses WHERE user_id LIKE :search OR date_analyse LIKE :search");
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

// Endpoint pour les statistiques globales
if (isset($_GET['action']) && $_GET['action'] === 'global_stats') {
    $analyticsC = new AnalyticsC();
    $stats = $analyticsC->getGlobalStats();
    
    header('Content-Type: application/json');
    echo json_encode($stats);
    exit();
}
?>