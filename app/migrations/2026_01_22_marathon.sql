-- Таблица прогресса марафона
CREATE TABLE IF NOT EXISTS marathon_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    total_tokens INT DEFAULT 0 COMMENT 'Всего жетонов заработано',
    week_start DATE NOT NULL COMMENT 'Начало текущей недели марафона',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_user_week (user_id, week_start),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Таблица выполненных квестов за день
CREATE TABLE IF NOT EXISTS marathon_completed (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quest_id INT NOT NULL COMMENT 'ID квеста',
    tokens_earned INT NOT NULL COMMENT 'Жетонов получено',
    completed_date DATE NOT NULL COMMENT 'Дата выполнения',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_user_quest_date (user_id, quest_id, completed_date),
    INDEX idx_user_date (user_id, completed_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- История выполнений (для лога)
CREATE TABLE IF NOT EXISTS marathon_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    quest_id INT NOT NULL,
    quest_name VARCHAR(255) NOT NULL,
    tokens INT NOT NULL,
    action ENUM('complete', 'uncomplete') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user (user_id),
    INDEX idx_date (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
