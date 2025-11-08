-- Database: abantika_auth
-- Table structure for users

CREATE DATABASE IF NOT EXISTS abantika_auth;
USE abantika_auth;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Sample data (optional)
-- INSERT INTO users (username, email, password) VALUES 
-- ('admin', 'admin@example.com', '$2y$10$examplehashedpassword'),
-- ('user1', 'user1@example.com', '$2y$10$examplehashedpassword');