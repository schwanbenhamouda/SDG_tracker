-- Create database
CREATE DATABASE IF NOT EXISTS sdg_tracker;
USE sdg_tracker;

------------------------------------------------------------
-- 👤 PERSON 1: User Management & Gamification
------------------------------------------------------------

-- Users table (with current_level inside)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('individual', 'business', 'community') DEFAULT 'individual',
    avatar_url VARCHAR(255),
    country VARCHAR(50),
    age_group ENUM('under_18', '18_25', '26_35', '36_50', 'over_50'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_points INT DEFAULT 0,
    current_level ENUM('bronze', 'silver', 'gold') DEFAULT 'bronze'
);

-- Badges
CREATE TABLE badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon_url VARCHAR(255),
    points_required INT,
    sdg_category VARCHAR(10)
);

-- User earned badges
CREATE TABLE user_badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    badge_id INT,
    earned_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE
);

-- Challenges
CREATE TABLE challenges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    target_points INT,
    reward_points INT,
    is_active BOOLEAN DEFAULT TRUE
);

-- User participation in challenges
CREATE TABLE user_challenges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    challenge_id INT,
    points_earned INT DEFAULT 0,
    completed_at TIMESTAMP NULL,
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE
);

------------------------------------------------------------
-- 📝 PERSON 2: Action Logging & SDG Tracking
------------------------------------------------------------

-- SDG list
CREATE TABLE sdgs (
    id INT PRIMARY KEY AUTO_INCREMENT,
    sdg_number INT UNIQUE NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    color_hex VARCHAR(7)
);

-- Categories for eco actions
CREATE TABLE action_categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

-- Predefined eco actions
CREATE TABLE eco_actions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    points_value INT NOT NULL,
    co2_saved_kg DECIMAL(10,2),
    water_saved_liters DECIMAL(10,2),
    energy_saved_kwh DECIMAL(10,2),
    FOREIGN KEY (category_id) REFERENCES action_categories(id)
);

-- Map eco actions to SDGs
CREATE TABLE action_sdg_mapping (
    id INT PRIMARY KEY AUTO_INCREMENT,
    action_id INT,
    sdg_id INT,
    impact_weight DECIMAL(3,2) DEFAULT 1.0,
    FOREIGN KEY (action_id) REFERENCES eco_actions(id),
    FOREIGN KEY (sdg_id) REFERENCES sdgs(id)
);

-- User logs actions
CREATE TABLE user_actions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    action_id INT,
    custom_action_name VARCHAR(200),
    quantity DECIMAL(10,2) DEFAULT 1.0,
    action_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    points_earned INT,
    co2_saved DECIMAL(10,2),
    water_saved DECIMAL(10,2),
    energy_saved DECIMAL(10,2),
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (action_id) REFERENCES eco_actions(id)
);

-- Users table (you mentioned it in FOREIGN KEY but didn't define it)
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(100) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);


------------------------------------------------------------
-- 🗺 PERSON 3: Community & Map Features
------------------------------------------------------------

-- Communities (groups)
CREATE TABLE communities (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('school', 'business', 'neighborhood', 'ngo'),
    country VARCHAR(50),
    city VARCHAR(100),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_members INT DEFAULT 0,
    total_points INT DEFAULT 0,
    FOREIGN KEY (created_by) REFERENCES users(id)
);

-- Memberships
CREATE TABLE community_members (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    community_id INT,
    role ENUM('member', 'admin') DEFAULT 'member',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE
);

-- Community challenges
CREATE TABLE community_challenges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    community_id INT,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    target_type ENUM('co2_saved', 'water_saved', 'points', 'actions_count'),
    target_value DECIMAL(15,2),
    current_value DECIMAL(15,2) DEFAULT 0,
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (community_id) REFERENCES communities(id)
);

-- Friend/follow relationships
CREATE TABLE user_relationships (
    id INT PRIMARY KEY AUTO_INCREMENT,
    follower_id INT,
    following_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Community posts/discussions
CREATE TABLE community_posts (
    id INT PRIMARY KEY AUTO_INCREMENT,
    community_id INT,
    user_id INT,
    title VARCHAR(200),
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

------------------------------------------------------------
-- 🔗 PERSON 4: Integrations & Analytics
------------------------------------------------------------

-- Third-party integrations
CREATE TABLE external_integrations (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    service_name VARCHAR(100) NOT NULL,
    api_key VARCHAR(255),
    last_sync TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Analytics cache
CREATE TABLE analytics_cache (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    cache_date DATE,
    total_co2_saved DECIMAL(15,2),
    total_water_saved DECIMAL(15,2),
    total_energy_saved DECIMAL(15,2),
    total_points INT,
    actions_count INT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- AI suggestions
CREATE TABLE ai_suggestions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    suggestion_text TEXT NOT NULL,
    suggested_actions JSON,
    estimated_impact TEXT,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_completed BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Reports
CREATE TABLE user_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    report_type ENUM('monthly', 'yearly', 'custom'),
    period_start DATE,
    period_end DATE,
    report_data JSON,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- User settings
CREATE TABLE user_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT UNIQUE,
    email_notifications BOOLEAN DEFAULT TRUE,
    weekly_summary BOOLEAN DEFAULT TRUE,
    public_profile BOOLEAN DEFAULT TRUE,
    sdg_interests JSON,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
/*SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS user_settings;
DROP TABLE IF EXISTS user_reports;
DROP TABLE IF EXISTS ai_suggestions;
DROP TABLE IF EXISTS analytics_cache;
DROP TABLE IF EXISTS external_integrations;
DROP TABLE IF EXISTS community_posts;
DROP TABLE IF EXISTS community_challenges;
DROP TABLE IF EXISTS community_members;
DROP TABLE IF EXISTS user_relationships;
DROP TABLE IF EXISTS user_actions;
DROP TABLE IF EXISTS action_sdg_mapping;
DROP TABLE IF EXISTS eco_actions;
DROP TABLE IF EXISTS action_categories;
DROP TABLE IF EXISTS user_challenges;
DROP TABLE IF EXISTS challenges;
DROP TABLE IF EXISTS user_badges;
DROP TABLE IF EXISTS badges;
DROP TABLE IF EXISTS communities;
DROP TABLE IF EXISTS sdgs;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

-- USERS
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('individual','business','community') NOT NULL DEFAULT 'individual',
    avatar_url VARCHAR(255),
    country VARCHAR(50),
    age_group ENUM('under_18','18_25','26_35','36_50','over_50'),
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_points INT NOT NULL DEFAULT 0,
    current_level ENUM('bronze','silver','gold') NOT NULL DEFAULT 'bronze',
    INDEX (country),
    INDEX (age_group)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- BADGES
CREATE TABLE badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    icon_url VARCHAR(255),
    points_required INT DEFAULT 0,
    sdg_category VARCHAR(10),
    UNIQUE KEY ux_badge_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SDGs
CREATE TABLE sdgs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sdg_number INT NOT NULL UNIQUE,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    color_hex VARCHAR(7),
    INDEX (sdg_number)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ACTION CATEGORIES
CREATE TABLE action_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    UNIQUE KEY ux_action_cat_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ECO_ACTIONS
CREATE TABLE eco_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    category_id INT,
    points_value INT NOT NULL DEFAULT 0,
    co2_saved_kg DECIMAL(10,2) DEFAULT 0,
    water_saved_liters DECIMAL(12,2) DEFAULT 0,
    energy_saved_kwh DECIMAL(12,2) DEFAULT 0,
    FOREIGN KEY (category_id) REFERENCES action_categories(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX (category_id),
    UNIQUE KEY ux_action_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- MAPPING ACTION <-> SDG (many-to-many)
CREATE TABLE action_sdg_mapping (
    id INT AUTO_INCREMENT PRIMARY KEY,
    action_id INT NOT NULL,
    sdg_id INT NOT NULL,
    impact_weight DECIMAL(3,2) NOT NULL DEFAULT 1.00,
    FOREIGN KEY (action_id) REFERENCES eco_actions(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (sdg_id) REFERENCES sdgs(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_action_sdg (action_id, sdg_id),
    INDEX (sdg_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- CHALLENGES
CREATE TABLE challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    start_date DATE,
    end_date DATE,
    target_points INT DEFAULT 0,
    reward_points INT DEFAULT 0,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    INDEX (is_active),
    INDEX (start_date),
    INDEX (end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- COMMUNITIES
CREATE TABLE communities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(200) NOT NULL,
    description TEXT,
    type ENUM('school','business','neighborhood','ngo') DEFAULT 'neighborhood',
    country VARCHAR(50),
    city VARCHAR(100),
    latitude DECIMAL(10,8),
    longitude DECIMAL(11,8),
    created_by INT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    total_members INT NOT NULL DEFAULT 0,
    total_points INT NOT NULL DEFAULT 0,
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL ON UPDATE CASCADE,
    UNIQUE KEY ux_community_name (name),
    INDEX (country),
    INDEX (city)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- COMMUNITY CHALLENGES
CREATE TABLE community_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    community_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    target_type ENUM('co2_saved','water_saved','points','actions_count') NOT NULL,
    target_value DECIMAL(15,2),
    current_value DECIMAL(15,2) NOT NULL DEFAULT 0,
    start_date DATE,
    end_date DATE,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX (community_id),
    INDEX (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER BADGES (when user earns a badge)
CREATE TABLE user_badges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    badge_id INT NOT NULL,
    earned_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (badge_id) REFERENCES badges(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_user_badge (user_id, badge_id),
    INDEX (earned_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER CHALLENGES (per-user participation in challenges)
CREATE TABLE user_challenges (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    challenge_id INT NOT NULL,
    points_earned INT NOT NULL DEFAULT 0,
    completed_at TIMESTAMP NULL,
    joined_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (challenge_id) REFERENCES challenges(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_user_challenge (user_id, challenge_id),
    INDEX (joined_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER ACTIONS (records of actions users did; action_id optional for custom actions)
CREATE TABLE user_actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    action_id INT,
    custom_action_name VARCHAR(200),
    quantity DECIMAL(10,2) NOT NULL DEFAULT 1.00,
    action_date TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    points_earned INT NOT NULL DEFAULT 0,
    co2_saved DECIMAL(12,2) DEFAULT 0,
    water_saved DECIMAL(12,2) DEFAULT 0,
    energy_saved DECIMAL(12,2) DEFAULT 0,
    notes TEXT,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (action_id) REFERENCES eco_actions(id) ON DELETE SET NULL ON UPDATE CASCADE,
    INDEX (action_date),
    INDEX (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER RELATIONSHIPS (followers)
CREATE TABLE user_relationships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    follower_id INT NOT NULL,
    following_id INT NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_follower_following (follower_id, following_id),
    INDEX (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- COMMUNITY MEMBERS (memberships)
CREATE TABLE community_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    community_id INT NOT NULL,
    role ENUM('member','admin') NOT NULL DEFAULT 'member',
    joined_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_community_member (user_id, community_id),
    INDEX (community_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- COMMUNITY POSTS
CREATE TABLE community_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    community_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(200),
    content TEXT,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (community_id) REFERENCES communities(id) ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX (created_at),
    FULLTEXT KEY ft_post_content (title, content)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- EXTERNAL INTEGRATIONS (API keys per user)
CREATE TABLE external_integrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    service_name VARCHAR(100) NOT NULL,
    api_key VARCHAR(255),
    last_sync TIMESTAMP NULL,
    is_active BOOLEAN NOT NULL DEFAULT TRUE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_user_service (user_id, service_name),
    INDEX (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ANALYTICS CACHE (precomputed per-user daily/period)
CREATE TABLE analytics_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    cache_date DATE NOT NULL,
    total_co2_saved DECIMAL(15,2) DEFAULT 0,
    total_water_saved DECIMAL(15,2) DEFAULT 0,
    total_energy_saved DECIMAL(15,2) DEFAULT 0,
    total_points INT DEFAULT 0,
    actions_count INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY ux_user_cachedate (user_id, cache_date),
    INDEX (cache_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- AI SUGGESTIONS (generated per user)
CREATE TABLE ai_suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    suggestion_text TEXT NOT NULL,
    suggested_actions JSON,
    estimated_impact TEXT,
    generated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_completed BOOLEAN NOT NULL DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX (generated_at),
    INDEX (is_completed)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER REPORTS
CREATE TABLE user_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    report_type ENUM('monthly','yearly','custom') NOT NULL,
    period_start DATE,
    period_end DATE,
    report_data JSON,
    generated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE,
    INDEX (generated_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- USER SETTINGS
CREATE TABLE user_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    email_notifications BOOLEAN NOT NULL DEFAULT TRUE,
    weekly_summary BOOLEAN NOT NULL DEFAULT TRUE,
    public_profile BOOLEAN NOT NULL DEFAULT TRUE,
    sdg_interests JSON,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
*/