<?php
class Community {
    private ?int $id;
    private string $name;
    private string $description;
    private string $type;
    private string $country;
    private string $city;
    private ?float $latitude;
    private ?float $longitude;
    private ?int $created_by;
    private ?string $created_at;
    private int $total_members;
    private int $total_points;
    private $image;

    public function __construct(?int $id = null, string $name = '', string $description = '', string $type = '', string $country = '', string $city = '', ?float $latitude = null, ?float $longitude = null, ?int $created_by = null, ?string $created_at = null, int $total_members = 0, int $total_points = 0) {
        $this->id = $id;
        $this->name = $name;
        $this->description = $description;
        $this->type = $type;
        $this->country = $country;
        $this->city = $city;
        $this->latitude = $latitude;
        $this->longitude = $longitude;
        $this->created_by = $created_by;
        $this->created_at = $created_at;
        $this->total_members = $total_members;
        $this->total_points = $total_points;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getName(): string {
        return $this->name;
    }

    public function setName(string $name): void {
        $this->name = $name;
    }

    public function getDescription(): string {
        return $this->description;
    }

    public function setDescription(string $description): void {
        $this->description = $description;
    }

    public function getType(): string {
        return $this->type;
    }

    public function setType(string $type): void {
        $this->type = $type;
    }

    public function getCountry(): string {
        return $this->country;
    }

    public function setCountry(string $country): void {
        $this->country = $country;
    }

    public function getCity(): string {
        return $this->city;
    }

    public function setCity(string $city): void {
        $this->city = $city;
    }

    public function getLatitude(): ?float {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): void {
        $this->latitude = $latitude;
    }

    public function getLongitude(): ?float {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): void {
        $this->longitude = $longitude;
    }

    public function getCreatedBy(): ?int {
        return $this->created_by;
    }

    public function setCreatedBy(?int $created_by): void {
        $this->created_by = $created_by;
    }

    public function getCreatedAt(): ?string {
        return $this->created_at;
    }

    public function setCreatedAt(?string $created_at): void {
        $this->created_at = $created_at;
    }

    public function getTotalMembers(): int {
        return $this->total_members;
    }

    public function setTotalMembers(int $total_members): void {
        $this->total_members = $total_members;
    }

    public function getTotalPoints(): int {
        return $this->total_points;
    }

    public function setTotalPoints(int $total_points): void {
        $this->total_points = $total_points;
    }

    public function getImage() {
    return $this->image;
}

public function setImage($image) {
    $this->image = $image;
}


}
?>