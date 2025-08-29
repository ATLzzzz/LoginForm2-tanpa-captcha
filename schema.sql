-- Simple users table
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Sample user (password: password123)
INSERT INTO users (username, password_hash)
VALUES ('demo', '$2y$10$VplpJpZc8nXe9aAE1R0fTeMMcbDjx4ul73FQtPPb9Gv697CFnvYv6')
ON DUPLICATE KEY UPDATE username = username;
