<?php
class Action {

    private int $id;
    private string $name;
    private string $description;
    private int $categoryId;
    private int $pointsValue;
    private float $co2SavedKg;
    private float $waterSavedLiters;
    private float $energySavedKwh;

    public function __construct(
        int $id,
        string $name,
        string $description,
        int $categoryId,
        int $pointsValue,
        float $co2SavedKg,
        float $waterSavedLiters,
        float $energySavedKwh
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->categoryId = $categoryId;
        $this->pointsValue = $pointsValue;
        $this->co2SavedKg = $co2SavedKg;
        $this->waterSavedLiters = $waterSavedLiters;
        $this->energySavedKwh = $energySavedKwh;
    }

    // --- Getters ---
    public function getId() {
        return $this->id;
    }

    public function getName() {
        return $this->name;
    }

    public function getDescription() {
        return $this->description;
    }

    public function getCategoryId() {
        return $this->categoryId;
    }

    public function getPointsValue() {
        return $this->pointsValue;
    }

    public function getCo2SavedKg() {
        return $this->co2SavedKg;
    }

    public function getWaterSavedLiters() {
        return $this->waterSavedLiters;
    }

    public function getEnergySavedKwh() {
        return $this->energySavedKwh;
    }

    // --- Setters ---
    public function setId(int $id) {
        $this->id = $id;
    }

    public function setName(string $name) {
        $this->name = $name;
    }

    public function setDescription(string $description) {
        $this->description = $description;
    }

    public function setCategoryId(int $categoryId) {
        $this->categoryId = $categoryId;
    }

    public function setPointsValue(int $pointsValue) {
        $this->pointsValue = $pointsValue;
    }

    public function setCo2SavedKg(float $co2SavedKg) {
        $this->co2SavedKg = $co2SavedKg;
    }

    public function setWaterSavedLiters(float $waterSavedLiters) {
        $this->waterSavedLiters = $waterSavedLiters;
    }

    public function setEnergySavedKwh(float $energySavedKwh) {
        $this->energySavedKwh = $energySavedKwh;
    }
}
?>
