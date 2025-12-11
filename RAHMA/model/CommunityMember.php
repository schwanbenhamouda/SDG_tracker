<?php
class CommunityMember {
    private ?int $id;
    private ?int $user_id;
    private ?int $community_id;
    private string $role;
    private ?string $joined_at;

    public function __construct(?int $id = null, ?int $user_id = null, ?int $community_id = null, string $role = 'member', ?string $joined_at = null) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->community_id = $community_id;
        $this->role = $role;
        $this->joined_at = $joined_at;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getUserId(): ?int {
        return $this->user_id;
    }

    public function setUserId(?int $user_id): void {
        $this->user_id = $user_id;
    }

    public function getCommunityId(): ?int {
        return $this->community_id;
    }

    public function setCommunityId(?int $community_id): void {
        $this->community_id = $community_id;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function setRole(string $role): void {
        $this->role = $role;
    }

    public function getJoinedAt(): ?string {
        return $this->joined_at;
    }

    public function setJoinedAt(?string $joined_at): void {
        $this->joined_at = $joined_at;
    }
}
?>