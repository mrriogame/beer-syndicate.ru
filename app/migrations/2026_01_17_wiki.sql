-- Таблица статей Wiki
CREATE TABLE IF NOT EXISTS wiki_articles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    
    -- Основные поля
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    content LONGTEXT,
    
    -- Категоризация
    category VARCHAR(50) NOT NULL,
    subcategory VARCHAR(50) DEFAULT NULL,
    
    -- Мета-информация для предметов/рецептов
    meta_data JSON DEFAULT NULL,
    
    -- Изображение
    image_path VARCHAR(255) DEFAULT NULL,
    
    -- Автор и статус
    author_id INT DEFAULT NULL,
    is_published TINYINT(1) DEFAULT 0,
    views INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_subcategory (subcategory),
    INDEX idx_slug (slug),
    FULLTEXT idx_search (title, content)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Примеры статей
INSERT INTO wiki_articles (title, slug, content, category, subcategory, is_published) VALUES
('Квест "Первые шаги"', 'first-steps', '<p>Описание квеста...</p>', 'quests', 'west', 1),
('Зелье здоровья', 'health-potion', '<p>Рецепт зелья здоровья...</p>', 'recipes', 'alchemy', 1),
('Железная руда', 'iron-ore', '<p>Описание материала...</p>', 'materials', 'raw', 1);
