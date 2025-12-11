<?php
class CommunityPost {
    private ?int $id;
    private ?int $community_id;
    private ?int $user_id;
    private string $title;
    private string $content;
    private ?string $created_at;

    public function __construct(?int $id = null, ?int $community_id = null, ?int $user_id = null, string $title = '', string $content = '', ?string $created_at = null) {
        $this->id = $id;
        $this->community_id = $community_id;
        $this->user_id = $user_id;
        $this->title = $title;
        $this->content = $content;
        $this->created_at = $created_at;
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

    public function getUserId(): ?int {
        return $this->user_id;
    }

    public function setUserId(?int $user_id): void {
        $this->user_id = $user_id;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function setTitle(string $title): void {
        $this->title = $title;
    }

    public function getContent(): string {
        return $this->content;
    }

    public function setContent(string $content): void {
        $this->content = $content;
    }

    public function getCreatedAt(): ?string {
        return $this->created_at;
    }

    public function setCreatedAt(?string $created_at): void {
        $this->created_at = $created_at;
    }
}
?>