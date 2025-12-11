<?php
class Sdgs {

    private int $id;
    private int $sdgNumber;
    private string $title;
    private string $description;
    private string $colorHex;

    public function __construct(
        int $id,
        int $sdgNumber,
        string $title,
        string $description,
        string $colorHex
    ) {
        $this->id = $id;
        $this->sdgNumber = $sdgNumber;
        $this->title = $title;
        $this->description = $description;
        $this->colorHex = $colorHex;
    }

    // --- Getters ---
    public function getId(): int {
        return $this->id;
    }

    public function getSdgNumber(): int {
        return $this->sdgNumber;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function getColorHex(): string {
        return $this->colorHex;
    }

    // --- Setters ---
    public function setId(int $id): void {
        $this->id = $id;
    }

    public function setSdgNumber(int $sdgNumber): void {
        $this->sdgNumber = $sdgNumber;
    }

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function setColorHex(string $colorHex): void {
        $this->colorHex = $colorHex;
    }
}
?>