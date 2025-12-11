<?php
// models/Badge.php

class Badge {
    private $id;
    private $name;
    private $description;
    private $icon_url;
    private $points_required;
    private $sdg_category;

    public function __construct(
        $id = null,
        $name = null,
        $description = null,
        $icon_url = null,
        $points_required = null,
        $sdg_category = null
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->icon_url = $icon_url;
        $this->points_required = $points_required;
        $this->sdg_category = $sdg_category;
    }

    // ---- Getters ----
    public function getId() { return $this->id; }
    public function getName() { return $this->name; }
    public function getDescription() { return $this->description; }
    public function getIconUrl() { return $this->icon_url; }
    public function getPointsRequired() { return $this->points_required; }
    public function getSdgCategory() { return $this->sdg_category; }

    // ---- Setters ----
    public function setName($name) { $this->name = $name; }
    public function setDescription($description) { $this->description = $description; }
    public function setIconUrl($icon_url) { $this->icon_url = $icon_url; }
    public function setPointsRequired($points_required) { $this->points_required = $points_required; }
    public function setSdgCategory($sdg_category) { $this->sdg_category = $sdg_category; }
}
?>
