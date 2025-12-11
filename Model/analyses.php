<?php
class Analytics {
    private int $id;
    private int $user_id;
    private float $co2_economized;
    private float $eau_economized;
    private float $energie_economized;
    private string $date_analyse;

    // Constructeur optionnel - vous pouvez l'ajouter si vous voulez
    public function __construct() {
        // Constructeur vide car vous utilisez les setters
    }

    public function getId(): int { 
        return $this->id; 
    }
    public function setId(int $id): void { 
        $this->id = $id; 
    }
    public function getUserId(): int {
        return $this->user_id; 
    }
    public function setUserId(int $user_id): void { 
        $this->user_id = $user_id; 
    }
    public function getCo2Economized(): float { 
        return $this->co2_economized; 
    }
    public function setCo2Economized(float $co2_economized): void { 
        $this->co2_economized = $co2_economized; 
    }
    public function getEauEconomized(): float { 
        return $this->eau_economized; 
    }
    public function setEauEconomized(float $eau_economized): void { 
        $this->eau_economized = $eau_economized; 
    }
    public function getEnergieEconomized(): float { 
        return $this->energie_economized; 
    }
    public function setEnergieEconomized(float $energie_economized): void { 
        $this->energie_economized = $energie_economized; 
    }

    public function getDateAnalyse(): string {
        return $this->date_analyse;
    }

    public function setDateAnalyse(string $date_analyse): void {
        $this->date_analyse = $date_analyse;
    }
}
?>