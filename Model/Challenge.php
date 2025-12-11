<?php
class Challenge {
    private $id;
    private $title;
    private $description;
    private $start_date;
    private $end_date;
    private $target_points;
    private $reward_points;
    private $is_active;

    public function __construct($title, $description, $start_date, $end_date, $target_points, $reward_points, $is_active = true, $id = null) {
        $this->id = $id;
        $this->title = $title;
        $this->description = $description;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->target_points = $target_points;
        $this->reward_points = $reward_points;
        $this->is_active = $is_active;
    }

    // Getters
    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getDescription() { return $this->description; }
    public function getStartDate() { return $this->start_date; }
    public function getEndDate() { return $this->end_date; }
    public function getTargetPoints() { return $this->target_points; }
    public function getRewardPoints() { return $this->reward_points; }
    public function getIsActive() { return $this->is_active; }

    // Setters
    public function setTitle($title) { $this->title = $title; }
    public function setDescription($description) { $this->description = $description; }
    public function setStartDate($start_date) { $this->start_date = $start_date; }
    public function setEndDate($end_date) { $this->end_date = $end_date; }
    public function setTargetPoints($target_points) { $this->target_points = $target_points; }
    public function setRewardPoints($reward_points) { $this->reward_points = $reward_points; }
    public function setIsActive($is_active) { $this->is_active = $is_active; }
}
?>
