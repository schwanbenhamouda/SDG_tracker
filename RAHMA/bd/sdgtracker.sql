CREATE DATABASE IF NOT EXISTS sdgtracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sdgtracker;

-- USERS
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('individual','business','community','admin') DEFAULT 'individual',
    avatar_url VARCHAR(255),
    country VARCHAR(50),
    age_group ENUM('under_18','18_25','26_35','36_50','over_50'),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    total_points INT DEFAULT 0,
    current_level ENUM('bronze','silver','gold') DEFAULT 'bronze'
);

-- ACTIONS (your Person 4 "Action Management" example)
CREATE TABLE IF NOT EXISTS actions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    category VARCHAR(80),
    points INT DEFAULT 10,
    date_added TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- EXTERNAL INTEGRATIONS (Person 4)
CREATE TABLE IF NOT EXISTS external_integrations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    service_name VARCHAR(100) NOT NULL,
    api_key TEXT,
    last_sync TIMESTAMP NULL,
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- ANALYTICS CACHE
CREATE TABLE IF NOT EXISTS analytics_cache (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    cache_date DATE,
    total_co2_saved DECIMAL(15,2) DEFAULT 0,
    total_water_saved DECIMAL(15,2) DEFAULT 0,
    total_energy_saved DECIMAL(15,2) DEFAULT 0,
    total_points INT DEFAULT 0,
    actions_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- AI SUGGESTIONS
CREATE TABLE IF NOT EXISTS ai_suggestions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    suggestion_text TEXT NOT NULL,
    suggested_actions JSON,
    estimated_impact VARCHAR(255),
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    is_completed BOOLEAN DEFAULT FALSE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- USER REPORTS
CREATE TABLE IF NOT EXISTS user_reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    report_type ENUM('monthly','yearly','custom'),
    period_start DATE,
    period_end DATE,
    report_data JSON,
    generated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- SAMPLE ADMIN USER (password: admin123) - hashed with password_hash('admin123', PASSWORD_DEFAULT)
INSERT INTO users (username, email, password_hash, role) VALUES
('admin', 'admin@example.com', '$2y$10$Q1Sg5q8g4Jc6nq6sQk8S6u1f9D1x9bE6w0kq9g2R6kqf8cGZ5K1kW', 'admin');

-- sample actions
INSERT INTO actions (title, description, category, points) VALUES
('Recycle Plastic', 'Sort and recycle plastic at local center.', 'Waste', 20),
('Shorter Shower', 'Reduce shower time by 5 minutes.', 'Water', 15),
('Bike to Work', 'Use bicycle for commute instead of car.', 'Transport', 50);
