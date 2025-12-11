<?php
class UserBadge {
    private $id;
    private $user_id;
    private $badge_id;
    private $earned_at;

    public function __construct($user_id, $badge_id, $earned_at = null, $id = null) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->badge_id = $badge_id;
        $this->earned_at = $earned_at;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getBadgeId() { return $this->badge_id; }
    public function getEarnedAt() { return $this->earned_at; }

    public function setUserId($user_id) { $this->user_id = $user_id; }
    public function setBadgeId($badge_id) { $this->badge_id = $badge_id; }
}
?>
