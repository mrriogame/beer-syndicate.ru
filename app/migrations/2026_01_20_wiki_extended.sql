-- Категории Wiki (вместо хардкода в PHP)
CREATE TABLE IF NOT EXISTS wiki_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) NOT NULL UNIQUE,
    name VARCHAR(100) NOT NULL,
    icon VARCHAR(10) DEFAULT '📁',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Подкатегории Wiki
CREATE TABLE IF NOT EXISTS wiki_subcategories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    category_id INT NOT NULL,
    slug VARCHAR(50) NOT NULL,
    name VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (category_id) REFERENCES wiki_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_cat_sub (category_id, slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- База данных предметов
CREATE TABLE IF NOT EXISTS wiki_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    item_id VARCHAR(50) NOT NULL UNIQUE COMMENT 'ID предмета (вводится вручную)',
    name VARCHAR(255) NOT NULL,
    icon_path VARCHAR(255) DEFAULT NULL,
    quality ENUM('common', 'uncommon', 'rare', 'heroic', 'unique', 'celestial', 'divine', 'epic', 'legendary', 'mythic') DEFAULT 'common',
    level INT DEFAULT NULL,
    stats TEXT DEFAULT NULL COMMENT 'Характеристики',
    pack_size INT DEFAULT NULL COMMENT 'Размер упаковки',
    is_disassemblable TINYINT(1) DEFAULT 0 COMMENT 'Разбирается',
    description TEXT DEFAULT NULL,
    obtaining TEXT DEFAULT NULL COMMENT 'Получение',
    usage_info TEXT DEFAULT NULL COMMENT 'Использование',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_item_id (item_id),
    INDEX idx_quality (quality),
    FULLTEXT idx_search (name, description)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Миграция существующих категорий из хардкода
INSERT INTO wiki_categories (slug, name, icon, sort_order) VALUES
('quests', 'Задания', '📜', 1),
('recipes', 'Рецепты', '📖', 2),
('materials', 'Материалы', '🪨', 3),
('items', 'Предметы', '🎒', 4),
('accessories', 'Украшения', '💍', 5),
('armor', 'Доспехи', '🛡️', 6),
('weapons', 'Оружие', '⚔️', 7),
('database', 'База данных', '🗃️', 8),
('calculator', 'Калькулятор умений', '🧮', 99)
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Заданий
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order) 
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'west' as slug, 'Западный континент' as name, 1 as sort_order UNION ALL
    SELECT 'east', 'Восточный континент', 2 UNION ALL
    SELECT 'north', 'Северный континент', 3 UNION ALL
    SELECT 'sea', 'Моря и острова', 4 UNION ALL
    SELECT 'dungeons', 'Подземелья', 5 UNION ALL
    SELECT 'story', 'Сюжет', 6 UNION ALL
    SELECT 'daily', 'Ежедневные', 7 UNION ALL
    SELECT 'weekly', 'Еженедельные', 8 UNION ALL
    SELECT 'other', 'Другое', 9
) s WHERE c.slug = 'quests'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Рецептов
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'alchemy' as slug, 'Алхимия' as name, 1 as sort_order UNION ALL
    SELECT 'husbandry', 'Животноводство', 2 UNION ALL
    SELECT 'logging', 'Заготовка древесины', 3 UNION ALL
    SELECT 'farming', 'Земледелие', 4 UNION ALL
    SELECT 'machining', 'Инженерное дело', 5 UNION ALL
    SELECT 'printing', 'Книгопечатание', 6 UNION ALL
    SELECT 'leatherwork', 'Кожевничество', 7 UNION ALL
    SELECT 'metalwork', 'Кузнечное дело', 8 UNION ALL
    SELECT 'cooking', 'Кулинария', 9 UNION ALL
    SELECT 'artistry', 'Музицирование', 10 UNION ALL
    SELECT 'carpentry', 'Обработка древесины', 11 UNION ALL
    SELECT 'masonry', 'Обработка камня', 12 UNION ALL
    SELECT 'weaponry', 'Оружейное дело', 13 UNION ALL
    SELECT 'special', 'Особые предметы', 14 UNION ALL
    SELECT 'tailoring', 'Портняжное дело', 15 UNION ALL
    SELECT 'handicrafts', 'Ремесло декоратора', 16 UNION ALL
    SELECT 'construction', 'Строительство', 17 UNION ALL
    SELECT 'commerce', 'Торговля', 18 UNION ALL
    SELECT 'gathering', 'Травничество', 19
) s WHERE c.slug = 'recipes'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Материалов
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'raw' as slug, 'Сырьё' as name, 1 as sort_order UNION ALL
    SELECT 'processed', 'Обработанные', 2 UNION ALL
    SELECT 'parts', 'Запчасти', 3 UNION ALL
    SELECT 'archeum', 'Акхиум', 4
) s WHERE c.slug = 'materials'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Предметов
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'consumable' as slug, 'Расходуемые' as name, 1 as sort_order UNION ALL
    SELECT 'transport', 'Транспорт', 2 UNION ALL
    SELECT 'furniture', 'Предметы для дома', 3 UNION ALL
    SELECT 'costume', 'Костюм', 4 UNION ALL
    SELECT 'glider', 'Глайдер', 5 UNION ALL
    SELECT 'pet', 'Питомец', 6 UNION ALL
    SELECT 'pet_equip', 'Экипировка питомцев', 7 UNION ALL
    SELECT 'book', 'Книга', 8 UNION ALL
    SELECT 'crate', 'Ящик', 9 UNION ALL
    SELECT 'blueprint', 'Чертёж', 10 UNION ALL
    SELECT 'cargo', 'Груз', 11 UNION ALL
    SELECT 'regional', 'Региональный товар', 12 UNION ALL
    SELECT 'evidence', 'Улика', 13 UNION ALL
    SELECT 'coin', 'Монета', 14 UNION ALL
    SELECT 'rod', 'Удочка', 15 UNION ALL
    SELECT 'misc', 'Мелочи', 16 UNION ALL
    SELECT 'other', 'Прочее', 17
) s WHERE c.slug = 'items'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Украшений
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'necklace' as slug, 'Ожерелье' as name, 1 as sort_order UNION ALL
    SELECT 'ring', 'Кольцо', 2 UNION ALL
    SELECT 'earring', 'Серьга', 3
) s WHERE c.slug = 'accessories'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Доспехов
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'cloth' as slug, 'Ткань' as name, 1 as sort_order UNION ALL
    SELECT 'leather', 'Кожа', 2 UNION ALL
    SELECT 'plate', 'Латы', 3
) s WHERE c.slug = 'armor'
ON DUPLICATE KEY UPDATE name = VALUES(name);

-- Подкатегории для Оружия
INSERT INTO wiki_subcategories (category_id, slug, name, sort_order)
SELECT c.id, s.slug, s.name, s.sort_order FROM wiki_categories c
CROSS JOIN (
    SELECT 'sword' as slug, 'Меч' as name, 1 as sort_order UNION ALL
    SELECT 'katana', 'Катана', 2 UNION ALL
    SELECT 'axe', 'Топор', 3 UNION ALL
    SELECT 'bow', 'Лук', 4 UNION ALL
    SELECT 'staff', 'Посох', 5 UNION ALL
    SELECT 'scepter', 'Жезл', 6 UNION ALL
    SELECT 'dagger', 'Кинжал', 7 UNION ALL
    SELECT 'shield', 'Щит', 8
) s WHERE c.slug = 'weapons'
ON DUPLICATE KEY UPDATE name = VALUES(name);
