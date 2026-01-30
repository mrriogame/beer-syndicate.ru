-- =====================================================
-- Миграция: Система новостей
-- Дата: 2026-01-05
-- =====================================================

-- Таблица новостей
CREATE TABLE IF NOT EXISTS news (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    author_id INT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT NOT NULL,
    preview_text VARCHAR(500) DEFAULT NULL,
    cover_image VARCHAR(255) DEFAULT NULL,
    views_count INT UNSIGNED DEFAULT 0,
    is_published TINYINT(1) DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_slug (slug),
    INDEX idx_created (created_at),
    INDEX idx_published (is_published),
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Лайки новостей
CREATE TABLE IF NOT EXISTS news_likes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    news_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_like (news_id, user_id),
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Комментарии к новостям
CREATE TABLE IF NOT EXISTS news_comments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    news_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    parent_id INT UNSIGNED DEFAULT NULL,
    content TEXT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_news (news_id),
    FOREIGN KEY (news_id) REFERENCES news(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES news_comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Лайки комментариев
CREATE TABLE IF NOT EXISTS news_comment_likes (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    comment_id INT UNSIGNED NOT NULL,
    user_id INT UNSIGNED NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_comment_like (comment_id, user_id),
    FOREIGN KEY (comment_id) REFERENCES news_comments(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Новогодняя рулетка (Beer-Syndicate)

CREATE TABLE IF NOT EXISTS event_roulette_settings (
  event_code VARCHAR(64) NOT NULL PRIMARY KEY,
  is_active TINYINT(1) NOT NULL DEFAULT 0,
  allow_registration TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS event_roulette_participants (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  event_code VARCHAR(64) NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  registered_at DATETIME NOT NULL,
  spins_left TINYINT UNSIGNED NOT NULL DEFAULT 3,
  is_approved TINYINT(1) NOT NULL DEFAULT 0,
  approved_at DATETIME NULL,
  UNIQUE KEY uniq_event_user (event_code, user_id),
  INDEX idx_event (event_code),
  CONSTRAINT fk_event_roulette_participants_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS event_roulette_prizes (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  event_code VARCHAR(64) NOT NULL,
  title VARCHAR(255) NOT NULL,
  description VARCHAR(255) NULL,
  image_path VARCHAR(255) NULL,
  is_limited TINYINT(1) NOT NULL DEFAULT 0,
  limit_total INT UNSIGNED NULL,
  created_at DATETIME NOT NULL,
  INDEX idx_event (event_code)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS event_roulette_assigned_rewards (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  event_code VARCHAR(64) NOT NULL,
  user_id INT UNSIGNED NOT NULL,
  spin_number TINYINT UNSIGNED NOT NULL,
  prize_id INT UNSIGNED NOT NULL,
  is_received TINYINT(1) NOT NULL DEFAULT 0,
  received_at DATETIME NULL,
  UNIQUE KEY uniq_event_user_spin (event_code, user_id, spin_number),
  INDEX idx_event_prize (event_code, prize_id),
  CONSTRAINT fk_event_roulette_rewards_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_event_roulette_rewards_prize FOREIGN KEY (prize_id) REFERENCES event_roulette_prizes(id) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
