<?php
class User {
    private $id;
    private $username;
    private $email;
    private $password_hash;
    private $role;
    private $avatar_url;
    private $country;
    private $age_group;
    private $total_points;
    private $current_level;
    private $created_at;

    public function __construct(
        $id = null,
        $username = '',
        $email = '',
        $password_hash = '',
        $role = 'individual',
        $avatar_url = null,
        $country = null,
        $age_group = null,
        $total_points = 0,
        $current_level = 'bronze',
        $created_at = null
    ) {
        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->password_hash = $password_hash;
        $this->role = $role;
        $this->avatar_url = $avatar_url;
        $this->country = $country;
        $this->age_group = $age_group;
        $this->total_points = $total_points;
        $this->current_level = $current_level;
        $this->created_at = $created_at;
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getUsername() {
        return $this->username;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getPasswordHash() {
        return $this->password_hash;
    }

    public function getRole() {
        return $this->role;
    }

    public function getAvatarUrl() {
        return $this->avatar_url;
    }

    public function getCountry() {
        return $this->country;
    }

    public function getAgeGroup() {
        return $this->age_group;
    }

    public function getTotalPoints() {
        return $this->total_points ?? 0;
    }

    public function getCurrentLevel() {
        return $this->current_level ?? 'bronze';
    }

    public function getCreatedAt() {
        return $this->created_at;
    }

    // Setters
    public function setId($id) {
        $this->id = $id;
    }

    public function setUsername($username) {
        $this->username = $username;
    }

    public function setEmail($email) {
        $this->email = $email;
    }

    public function setPasswordHash($password_hash) {
        $this->password_hash = $password_hash;
    }

    public function setRole($role) {
        $this->role = $role;
    }

    public function setAvatarUrl($avatar_url) {
        $this->avatar_url = $avatar_url;
    }

    public function setCountry($country) {
        $this->country = $country;
    }

    public function setAgeGroup($age_group) {
        $this->age_group = $age_group;
    }

    public function setTotalPoints($total_points) {
        $this->total_points = $total_points;
    }

    public function setCurrentLevel($current_level) {
        $this->current_level = $current_level;
    }

    public function setCreatedAt($created_at) {
        $this->created_at = $created_at;
    }
}
?>