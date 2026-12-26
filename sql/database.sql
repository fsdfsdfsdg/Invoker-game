-- База данных для Invoker Speed Game
-- Запусти этот файл в phpMyAdmin (XAMPP)

CREATE DATABASE IF NOT EXISTS invoker_game CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE invoker_game;

-- Пользователи
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Результаты игр
CREATE TABLE IF NOT EXISTS scores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    score INT NOT NULL DEFAULT 0,
    correct_skills INT NOT NULL DEFAULT 0,
    played_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Индексы для рейтинга
CREATE INDEX idx_score ON scores(score DESC);
CREATE INDEX idx_user_score ON scores(user_id, score DESC);