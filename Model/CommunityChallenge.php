<?php
class CommunityChallenge {
    private ?int $id;
    private ?int $community_id;
    private string $title;
    private string $description;
    private string $target_type;
    private float $target_value;
    private float $current_value;
    private ?string $start_date;
    private ?string $end_date;
    private bool $is_active;

    public function __construct(?int $id = null, ?int $community_id = null, string $title = '', string $description = '', string $target_type = '', float $target_value = 0, float $current_value = 0, ?string $start_date = null, ?string $end_date = null, bool $is_active = true) {
        $this->id = $id;
        $this->community_id = $community_id;
        $this->title = $title;
        $this->description = $description;
        $this->target_type = $target_type;
        $this->target_value = $target_value;
        $this->current_value = $current_value;
        $this->start_date = $start_date;
        $this->end_date = $end_date;
        $this->is_active = $is_active;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getCommunityId(): ?int {
        return $this->community_id;
    }

    public function setCommunityId(?int $community_id): void {
        $this->community_id = $community_id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function getTargetType(): string {
        return $this->target_type;
    }

    public function setTargetType(string $target_type): void {
        $this->target_type = $target_type;
    }

    public function getTargetValue(): float {
        return $this->target_value;
    }

    public function setTargetValue(float $target_value): void {
        $this->target_value = $target_value;
    }

    public function getCurrentValue(): float {
        return $this->current_value;
    }

    public function setCurrentValue(float $current_value): void {
        $this->current_value = $current_value;
    }

    public function getStartDate(): ?string {
        return $this->start_date;
    }

    public function setStartDate(?string $start_date): void {
        $this->start_date = $start_date;
    }

    public function getEndDate(): ?string {
        return $this->end_date;
    }

    public function setEndDate(?string $end_date): void {
        $this->end_date = $end_date;
    }

    public function getIsActive(): bool {
        return $this->is_active;
    }

    public function setIsActive(bool $is_active): void {
        $this->is_active = $is_active;
    }
}
?>