-- Таблица займов
CREATE TABLE IF NOT EXISTS loans (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    amount INT UNSIGNED NOT NULL COMMENT 'Сумма займа в голде',
    reason TEXT NOT NULL COMMENT 'Причина займа',
    return_date DATE NOT NULL COMMENT 'Дата возврата',
    status ENUM('pending', 'approved', 'rejected', 'returned') DEFAULT 'pending',
    admin_comment TEXT NULL COMMENT 'Комментарий админа',
    approved_at DATETIME NULL,
    approved_by INT UNSIGNED NULL COMMENT 'ID админа который одобрил',
    returned_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    INDEX idx_return_date (return_date),
    CONSTRAINT fk_loans_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_loans_admin FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- История займов (для архива)
CREATE TABLE IF NOT EXISTS loans_history (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    loan_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    user_nickname VARCHAR(100) NOT NULL,
    amount INT UNSIGNED NOT NULL,
    reason TEXT NOT NULL,
    return_date DATE NOT NULL,
    actual_return_date DATE NULL,
    approved_by_nickname VARCHAR(100) NULL,
    created_at DATETIME NOT NULL,
    returned_at DATETIME NULL,
    
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
