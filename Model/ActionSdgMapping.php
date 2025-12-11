<?php
class ActionSdgMapping {

    private int $id;
    private int $actionId;
    private int $sdgId;
    private float $impactWeight;

    public function __construct(
        int $id,
        int $actionId,
        int $sdgId,
        float $impactWeight = 1.0
    ) {
        $this->id = $id;
        $this->actionId = $actionId;
        $this->sdgId = $sdgId;
        $this->impactWeight = $impactWeight;
    }

    // --- Getters ---
    public function getId(): int {
        return $this->id;
    }

    public function getActionId(): int {
        return $this->actionId;
    }

    public function getSdgId(): int {
        return $this->sdgId;
    }

    public function getImpactWeight(): float {
        return $this->impactWeight;
    }

    // --- Setters ---
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setActionId(int $actionId): void {
        $this->actionId = $actionId;
    }

    public function setSdgId(int $sdgId): void {
        $this->sdgId = $sdgId;
    }

    public function setImpactWeight(float $impactWeight): void {
        $this->impactWeight = $impactWeight;
    }
}
?>