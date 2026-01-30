-- Таблица событий/ивентов
DROP TABLE IF EXISTS game_events;

CREATE TABLE IF NOT EXISTS game_events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    
    -- Категория: battle (сражения), battlefield (поля боя), raid (рейды), mythic (мифические)
    category ENUM('battle', 'battlefield', 'raid', 'mythic') DEFAULT 'battle',
    
    -- Расписание - массив временных слотов
    -- Формат: [{"start": "13:20", "end": "14:00", "days": [1,2,3,4,5,6,7]}, ...]
    schedule JSON NOT NULL,
    
    -- Описание и иконка
    description TEXT DEFAULT NULL,
    icon VARCHAR(10) DEFAULT '⚔️',
    color VARCHAR(7) DEFAULT '#e0a93b',
    
    -- Статус
    is_active TINYINT(1) DEFAULT 1,
    sort_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- =====================================================
-- СРАЖЕНИЯ (по игровому времени - но мы переведём в реальное)
-- =====================================================

INSERT INTO game_events (name, category, schedule, icon, color, sort_order) VALUES
('Наступление кровавой армии', 'battle', 
 '[{"start": "12:00", "end": "18:00", "days": [1,2,3,4,5,6,7], "note": "Игровое время"}]', 
 '🩸', '#e74c3c', 1),

('Призрачный легион', 'battle', 
 '[{"start": "00:00", "end": "06:00", "days": [1,2,3,4,5,6,7], "note": "Игровое время"}]', 
 '👻', '#9b59b6', 2),

('Гроза над морем', 'battle', 
 '[{"start": "06:00", "end": "12:00", "days": [1,2,3,4,5,6,7], "note": "Игровое время"}]', 
 '⛈️', '#3498db', 3),

('Оборона Ифнира', 'battle', 
 '[{"start": "20:00", "end": "22:00", "days": [5,6], "note": "Пт-Сб"}]', 
 '🛡️', '#f39c12', 4),

('Наступление кровавой армии (Изначальный материк)', 'battle', 
 '[{"start": "18:00", "end": "23:59", "days": [1,2,3,4,5,6,7], "note": "Игровое время"}]', 
 '🩸', '#c0392b', 5),

('Наступление армии фантомов', 'battle', 
 '[{"start": "21:00", "end": "21:30", "days": [1,2,3,4,5,6,7]}]', 
 '👻', '#8e44ad', 6),

('Око бури', 'battle', 
 '[{"start": "20:00", "end": "22:00", "days": [2,4,6], "note": "Вт, Чт, Сб"}]', 
 '🌀', '#1abc9c', 7),

('Битва хранителей', 'battle', 
 '[{"start": "19:00", "end": "21:00", "days": [6,7], "note": "Сб, Вс"}]', 
 '⚔️', '#e67e22', 8);

-- =====================================================
-- ПОЛЯ БОЯ ФРАКЦИЙ
-- =====================================================

INSERT INTO game_events (name, category, schedule, icon, color, sort_order) VALUES
('Битва за Даркшир', 'battlefield', 
 '[{"start": "16:00", "end": "17:00", "days": [2,4,6], "note": "Вт, Чт, Сб"},
   {"start": "19:00", "end": "20:00", "days": [1,3,5,7], "note": "Пн, Ср, Пт, Вс"},
   {"start": "22:00", "end": "23:59", "days": [2,4,6], "note": "Вт, Чт, Сб"}]', 
 '🏰', '#e74c3c', 10),

('Битва за Зачарованные пруды', 'battlefield', 
 '[{"start": "14:30", "end": "15:15", "days": [1,2,3,4,5,6,7]},
   {"start": "17:00", "end": "18:00", "days": [1,2,3,4,5,6,7]},
   {"start": "21:00", "end": "21:45", "days": [1,2,3,4,5,6,7]}]', 
 '🌊', '#3498db', 11);

-- =====================================================
-- РЕЙДЫ
-- =====================================================

INSERT INTO game_events (name, category, schedule, icon, color, sort_order) VALUES
('Логово дракона', 'raid', 
 '[{"start": "13:20", "end": "14:00", "days": [1,2,3,4,5,6,7]},
   {"start": "18:20", "end": "19:00", "days": [1,2,3,4,5,6,7]},
   {"start": "21:20", "end": "22:00", "days": [1,2,3,4,5,6,7]}]', 
 '🐉', '#f1c40f', 20),

('Ущелье кровавой росы', 'raid', 
 '[{"start": "12:40", "end": "13:20", "days": [1,2,3,4,5,6,7]},
   {"start": "17:40", "end": "18:20", "days": [1,2,3,4,5,6,7]},
   {"start": "20:40", "end": "21:20", "days": [1,2,3,4,5,6,7]}]', 
 '🩸', '#c0392b', 21);

-- =====================================================
-- МИФИЧЕСКИЕ ПРОТИВНИКИ (заглушка - дополнить позже)
-- =====================================================

INSERT INTO game_events (name, category, schedule, icon, color, sort_order) VALUES
('Мифические противники', 'mythic', 
 '[{"start": "00:00", "end": "23:59", "days": [1,2,3,4,5,6,7], "note": "Расписание уточняется"}]', 
 '💀', '#9b59b6', 30);
