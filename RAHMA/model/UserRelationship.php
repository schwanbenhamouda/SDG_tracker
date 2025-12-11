<?php
class UserRelationship {
    private ?int $id;
    private ?int $follower_id;
    private ?int $following_id;
    private ?string $created_at;

    public function __construct(?int $id = null, ?int $follower_id = null, ?int $following_id = null, ?string $created_at = null) {
        $this->id = $id;
        $this->follower_id = $follower_id;
        $this->following_id = $following_id;
        $this->created_at = $created_at;
    }

    public function getId(): ?int {
        return $this->id;
    }

    public function getFollowerId(): ?int {
        return $this->follower_id;
    }

    public function setFollowerId(?int $follower_id): void {
        $this->follower_id = $follower_id;
    }

    public function getFollowingId(): ?int {
        return $this->following_id;
    }

    public function setFollowingId(?int $following_id): void {
        $this->following_id = $following_id;
    }

    public function getCreatedAt(): ?string {
        return $this->created_at;
    }

    public function setCreatedAt(?string $created_at): void {
        $this->created_at = $created_at;
    }
}
?>