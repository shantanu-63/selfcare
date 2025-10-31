-- Self-Care Website Database
-- Created for XAMPP MySQL

CREATE DATABASE IF NOT EXISTS selfcare;
USE selfcare;

-- Users table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    join_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    streak INT DEFAULT 0,
    profile_image VARCHAR(255) DEFAULT 'default.jpg'
);

-- Habits table
CREATE TABLE IF NOT EXISTS habits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    habit_name VARCHAR(50) NOT NULL,
    status TINYINT(1) DEFAULT 0,
    date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_habit (user_id, habit_name, date)
);

-- Mood tracker table
CREATE TABLE IF NOT EXISTS mood_tracker (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    mood VARCHAR(20) NOT NULL,
    note TEXT,
    date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_mood (user_id, date)
);

-- Admin table
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Articles table
CREATE TABLE IF NOT EXISTS articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    author VARCHAR(100) DEFAULT 'Admin',
    date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    category VARCHAR(50) DEFAULT 'General'
);

-- Password reset tokens table
CREATE TABLE IF NOT EXISTS password_resets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(100) NOT NULL,
    token VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME NOT NULL
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Gratitude journal table
CREATE TABLE IF NOT EXISTS gratitude_journal (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    entry TEXT NOT NULL,
    date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_gratitude (user_id, date)
);

-- Insert sample articles
INSERT INTO articles (title, content, author, category) VALUES
('The Power of Morning Routines', 'Starting your day with intention can transform your entire life. A morning routine helps you take control of your day before the day takes control of you. Consider incorporating meditation, journaling, and light exercise into your morning ritual.', 'Dr. Sarah Mitchell', 'Wellness'),
('Hydration and Mental Clarity', 'Water is essential for optimal brain function. Even mild dehydration can affect your mood, energy levels, and cognitive performance. Aim for 8 glasses of water daily and notice the difference in your mental clarity.', 'James Peterson', 'Health'),
('Meditation for Beginners', 'Meditation doesn''t have to be complicated. Start with just 5 minutes a day of focused breathing. Find a quiet space, close your eyes, and simply observe your breath. That''s it - you''re meditating!', 'Lisa Chen', 'Mindfulness');
