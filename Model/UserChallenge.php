<?php
class UserChallenge {
    private $id;
    private $user_id;
    private $challenge_id;
    private $points_earned;
    private $completed_at;
    private $joined_at;

    public function __construct($user_id, $challenge_id, $points_earned = 0, $completed_at = null, $joined_at = null, $id = null) {
        $this->id = $id;
        $this->user_id = $user_id;
        $this->challenge_id = $challenge_id;
        $this->points_earned = $points_earned;
        $this->completed_at = $completed_at;
        $this->joined_at = $joined_at;
    }

    public function getId() { return $this->id; }
    public function getUserId() { return $this->user_id; }
    public function getChallengeId() { return $this->challenge_id; }
    public function getPointsEarned() { return $this->points_earned; }
    public function getCompletedAt() { return $this->completed_at; }
    public function getJoinedAt() { return $this->joined_at; }

    public function setPointsEarned($points_earned) { $this->points_earned = $points_earned; }
    public function setCompletedAt($completed_at) { $this->completed_at = $completed_at; }
}
?>

ùQ  1