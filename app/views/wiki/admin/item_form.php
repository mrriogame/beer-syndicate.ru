<?php
/** @var array|null $item */
$isEdit = !empty($item);

// Обновлённые качества (13 уровней)
$qualities = [
    'useless' => 'Бесполезный предмет',
    'common' => 'Обычный предмет',
    'uncommon' => 'Необычный предмет',
    'rare' => 'Редкий предмет',
    'unique' => 'Уникальный предмет',
    'epic' => 'Эпический предмет',
    'legendary' => 'Легендарный предмет',
    'relic' => 'Реликвия',
    'age_of_wonders' => 'Предмет эпохи чудес',
    'age_of_tales' => 'Предмет эпохи сказаний',
    'age_of_legends' => 'Предмет эпохи легенд',
    'age_of_myths' => 'Предмет эпохи мифов',
    'age_of_twelve' => 'Предмет эпохи Двенадцати',
];

// Типы предметов
$itemTypes = [
    'weapon' => 'Оружие',
    'armor' => 'Доспехи',
    'jewelry' => 'Украшения',
    'costume' => 'Костюмы',
    'underwear' => 'Трусы',
    'consumable' => 'Расходываемые',
    'crafting' => 'Ремесло',
    'materials' => 'Материалы',
    'animals' => 'Животные',
    'plants' => 'Растения',
    'household' => 'Домашняя утварь',
    'books' => 'Книги',
    'parts' => 'Запчасти',
    'pets' => 'Питомцы',
    'quest' => 'Квестовые предметы',
    'misc' => 'Разное',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= $isEdit ? 'Редактировать' : 'Новый' ?> предмет — Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Open Sans',sans-serif;background:linear-gradient(135deg,#1a1a2e,#16213e);min-height:100vh;color:#e8e8e8;padding-bottom:60px}
        .container{max-width:900px;margin:0 auto;padding:20px}
        .header{margin-bottom:30px}
        .back-link{color:#f1c40f;text-decoration:none;display:block;margin-bottom:8px}
        .header h1{font-family:'Cinzel',serif;color:#f1c40f}
        .form-section{background:rgba(255,255,255,0.05);border-radius:12px;padding:24px;margin-bottom:20px}
        .form-section h3{color:#f1c40f;margin-bottom:16px;font-family:'Cinzel',serif}
        .form-row{display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px}
        .form-group{margin-bottom:16px}
        .form-group label{display:block;margin-bottom:6px;font-weight:600;color:#aaa;font-size:13px}
        .form-group input,.form-group select,.form-group textarea{width:100%;padding:12px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:8px;color:#fff;font-size:14px}
        .form-group textarea{min-height:80px;resize:vertical}
        .form-group input:focus,.form-group select:focus,.form-group textarea:focus{outline:none;border-color:#f1c40f}
        .form-group small{color:#666;font-size:11px}
        .checkbox-label{display:flex;align-items:center;gap:8px;cursor:pointer}
        .checkbox-label input{width:auto}
        .btn{padding:12px 24px;border-radius:8px;text-decoration:none;font-weight:600;cursor:pointer;border:none}
        .btn-primary{background:#f1c40f;color:#1a1a2e}
        .btn-secondary{background:rgba(255,255,255,0.1);color:#fff}
        .form-actions{display:flex;gap:12px;position:sticky;bottom:20px;background:rgba(26,26,46,0.95);padding:16px;border-radius:12px;box-shadow:0 -4px 20px rgba(0,0,0,0.3)}
        .hint{background:rgba(241,196,15,0.1);border-left:3px solid #f1c40f;padding:12px;border-radius:0 8px 8px 0;margin-bottom:16px;font-size:13px;color:#aaa}
        .icon-preview{width:64px;height:64px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;margin-top:8px;overflow:hidden}
        .icon-preview img{width:100%;height:100%;object-fit:cover}
        .dynamic-fields{display:none}
        .dynamic-fields.active{display:block}
        .alert{padding:12px 16px;border-radius:8px;margin-bottom:20px}
        .alert-error{background:rgba(231,76,60,0.2);color:#e74c3c;border-left:3px solid #e74c3c}
        @media(max-width:600px){.form-row{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <a href="/wiki/admin/items" class="back-link">← Назад</a>
        <h1><?= $isEdit ? '✏️ Редактировать' : '➕ Новый' ?> предмет</h1>
    </div>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="alert alert-error"><?= $_SESSION['flash_error']; unset($_SESSION['flash_error']); ?></div>
    <?php endif; ?>
    
    <form method="POST" action="<?= $isEdit ? "/wiki/admin/items/{$item['id']}/update" : '/wiki/admin/items/store' ?>" enctype="multipart/form-data">
        
        <!-- ОСНОВНОЕ -->
        <div class="form-section">
            <h3>📝 Основное</h3>
            <div class="hint">Обязательно: ID и Название. ID и Название должны быть уникальными.</div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>ID предмета *</label>
                    <input type="text" name="item_id" value="<?= htmlspecialchars($item['item_id'] ?? '') ?>" required placeholder="iron_sword_t1">
                    <small>Уникальный идентификатор</small>
                </div>
                <div class="form-group">
                    <label>Название *</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($item['name'] ?? '') ?>" required placeholder="Железный меч">
                    <small>Уникальное название предмета</small>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Качество</label>
                    <select name="quality">
                        <?php foreach ($qualities as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($item['quality'] ?? 'common') === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label>Уровень предмета</label>
                    <input type="number" name="level" value="<?= $item['level'] ?? '' ?>" placeholder="1">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Иконка</label>
                    <input type="file" name="icon" accept="image/*">
                    <?php if (!empty($item['icon_path'])): ?>
                    <div class="icon-preview"><img src="<?= htmlspecialchars($item['icon_path']) ?>" alt=""></div>
                    <?php endif; ?>
                </div>
                <div class="form-group">
                    <label class="checkbox-label" style="padding-top:12px">
                        <input type="checkbox" name="is_personal" <?= ($item['is_personal'] ?? 0) ? 'checked' : '' ?>>
                        <span>Персональный предмет</span>
                    </label>
                    <small>Если включено, будет отображаться "Персональный предмет"</small>
                </div>
            </div>
            
            <div class="form-group">
                <label>Тип предмета *</label>
                <select name="item_type" id="itemType" onchange="updateDynamicFields()" required>
                    <option value="">-- Выберите тип --</option>
                    <?php foreach ($itemTypes as $k => $v): ?>
                    <option value="<?= $k ?>" <?= ($item['item_type'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>
        
        <!-- ОБЩИЕ ПОЛЯ (для всех типов) -->
        <div class="form-section">
            <h3>📄 Общая информация</h3>
            <div class="form-group">
                <label>Описание</label>
                <textarea name="description" placeholder="Описание предмета..."><?= htmlspecialchars($item['description'] ?? '') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Получение</label>
                    <textarea name="obtaining" placeholder="Как получить предмет..."><?= htmlspecialchars($item['obtaining'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Использование</label>
                    <textarea name="usage_info" placeholder="Для чего используется..."><?= htmlspecialchars($item['usage_info'] ?? '') ?></textarea>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Дополнительный эффект</label>
                    <textarea name="additional_effect" placeholder="Дополнительные эффекты..."><?= htmlspecialchars($item['additional_effect'] ?? '') ?></textarea>
                </div>
                <div class="form-group">
                    <label>Требуемый уровень</label>
                    <input type="number" name="required_level" value="<?= $item['required_level'] ?? '' ?>" placeholder="1">
                </div>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ОРУЖИЯ -->
        <div class="form-section dynamic-fields" id="fields-weapon">
            <h3>⚔️ Характеристики оружия</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label>XP</label>
                    <input type="text" name="weapon_xp" value="<?= htmlspecialchars($item['weapon_xp'] ?? '') ?>" placeholder="0/1000">
                </div>
                <div class="form-group">
                    <label>Опыт синтеза</label>
                    <input type="number" name="synthesis_exp" value="<?= $item['synthesis_exp'] ?? '' ?>" placeholder="1000">
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Бонусный опыт синтеза (%)</label>
                    <input type="number" step="0.01" name="synthesis_bonus_exp" value="<?= $item['synthesis_bonus_exp'] ?? '' ?>" placeholder="10.5">
                </div>
                <div class="form-group">
                    <label>Золото для синтеза (золото,серебро,медь)</label>
                    <input type="text" name="synthesis_gold_cost" value="<?= htmlspecialchars($item['synthesis_gold_cost'] ?? '') ?>" placeholder="10,50,99">
                    <small>Формат: золото,серебро,медь</small>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Тип орудия</label>
                    <select name="weapon_type" id="weaponType" onchange="updateWeaponSubtype()">
                        <option value="">-- Выберите --</option>
                        <option value="one_handed" <?= ($item['weapon_type'] ?? '') === 'one_handed' ? 'selected' : '' ?>>Одноручное оружие</option>
                        <option value="two_handed" <?= ($item['weapon_type'] ?? '') === 'two_handed' ? 'selected' : '' ?>>Двухручное оружие</option>
                        <option value="instrument" <?= ($item['weapon_type'] ?? '') === 'instrument' ? 'selected' : '' ?>>Музыкальный инструмент</option>
                        <option value="bow" <?= ($item['weapon_type'] ?? '') === 'bow' ? 'selected' : '' ?>>Лук</option>
                        <option value="rifle" <?= ($item['weapon_type'] ?? '') === 'rifle' ? 'selected' : '' ?>>Винтовка</option>
                    </select>
                </div>
                <div class="form-group" id="weaponSubtypeGroup" style="display:none">
                    <label>Подтип одноручного</label>
                    <select name="weapon_subtype">
                        <option value="">-- Выберите --</option>
                        <option value="dagger" <?= ($item['weapon_subtype'] ?? '') === 'dagger' ? 'selected' : '' ?>>Кинжал</option>
                        <option value="sword" <?= ($item['weapon_subtype'] ?? '') === 'sword' ? 'selected' : '' ?>>Меч</option>
                        <option value="blade" <?= ($item['weapon_subtype'] ?? '') === 'blade' ? 'selected' : '' ?>>Клинок</option>
                        <option value="axe" <?= ($item['weapon_subtype'] ?? '') === 'axe' ? 'selected' : '' ?>>Топор</option>
                        <option value="crushing" <?= ($item['weapon_subtype'] ?? '') === 'crushing' ? 'selected' : '' ?>>Дробящее</option>
                        <option value="staff" <?= ($item['weapon_subtype'] ?? '') === 'staff' ? 'selected' : '' ?>>Посох</option>
                        <option value="polearm" <?= ($item['weapon_subtype'] ?? '') === 'polearm' ? 'selected' : '' ?>>Древковое</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Сноровка</label>
                    <input type="number" step="0.1" name="agility" value="<?= $item['agility'] ?? '' ?>" placeholder="1.5">
                </div>
                <div class="form-group">
                    <label>Прочность</label>
                    <input type="number" name="durability" value="<?= $item['durability'] ?? '' ?>" placeholder="100">
                </div>
            </div>
            
            <div class="form-group">
                <label>Урон</label>
                <input type="number" name="damage" value="<?= $item['damage'] ?? '' ?>" placeholder="50">
            </div>
            
            <h4 style="color:#f1c40f;margin:16px 0 12px">Статы (необязательно)</h4>
            <div class="form-row">
                <div class="form-group">
                    <label>Ловкость</label>
                    <input type="number" name="stat_dexterity" value="<?= $item['stat_dexterity'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Сила</label>
                    <input type="number" name="stat_strength" value="<?= $item['stat_strength'] ?? '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Выносливость</label>
                    <input type="number" name="stat_stamina" value="<?= $item['stat_stamina'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Интеллект</label>
                    <input type="number" name="stat_intelligence" value="<?= $item['stat_intelligence'] ?? '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Сила духа</label>
                    <input type="number" name="stat_spirit" value="<?= $item['stat_spirit'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Максимальный ранг синтеза</label>
                    <select name="max_synthesis_rank">
                        <option value="">-- Выберите --</option>
                        <?php foreach ($qualities as $k => $v): ?>
                        <option value="<?= $k ?>" <?= ($item['max_synthesis_rank'] ?? '') === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Ячейки для гравировки</label>
                    <input type="number" name="engraving_slots" value="<?= $item['engraving_slots'] ?? '' ?>" placeholder="3">
                </div>
                <div class="form-group">
                    <label>Эффекты синтеза (количество)</label>
                    <input type="number" name="synthesis_effects" value="<?= $item['synthesis_effects'] ?? '' ?>" placeholder="2">
                </div>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ДОСПЕХОВ -->
        <div class="form-section dynamic-fields" id="fields-armor">
            <h3>🛡️ Характеристики доспеха</h3>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Тип доспеха</label>
                    <select name="armor_type">
                        <option value="">-- Выберите --</option>
                        <option value="light" <?= ($item['armor_type'] ?? '') === 'light' ? 'selected' : '' ?>>Лёгкий</option>
                        <option value="medium" <?= ($item['armor_type'] ?? '') === 'medium' ? 'selected' : '' ?>>Средний</option>
                        <option value="heavy" <?= ($item['armor_type'] ?? '') === 'heavy' ? 'selected' : '' ?>>Тяжёлый</option>
                        <option value="cloak" <?= ($item['armor_type'] ?? '') === 'cloak' ? 'selected' : '' ?>>Плащ</option>
                        <option value="shield" <?= ($item['armor_type'] ?? '') === 'shield' ? 'selected' : '' ?>>Щит</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Слот</label>
                    <select name="armor_slot">
                        <option value="">-- Выберите --</option>
                        <option value="helmet" <?= ($item['armor_slot'] ?? '') === 'helmet' ? 'selected' : '' ?>>Шлем</option>
                        <option value="chest" <?= ($item['armor_slot'] ?? '') === 'chest' ? 'selected' : '' ?>>Нагрудник</option>
                        <option value="belt" <?= ($item['armor_slot'] ?? '') === 'belt' ? 'selected' : '' ?>>Пояс</option>
                        <option value="bracers" <?= ($item['armor_slot'] ?? '') === 'bracers' ? 'selected' : '' ?>>Наручи</option>
                        <option value="gloves" <?= ($item['armor_slot'] ?? '') === 'gloves' ? 'selected' : '' ?>>Перчатки</option>
                        <option value="boots" <?= ($item['armor_slot'] ?? '') === 'boots' ? 'selected' : '' ?>>Обувь</option>
                        <option value="cloak" <?= ($item['armor_slot'] ?? '') === 'cloak' ? 'selected' : '' ?>>Плащ</option>
                        <option value="shield" <?= ($item['armor_slot'] ?? '') === 'shield' ? 'selected' : '' ?>>Щит</option>
                    </select>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label>Защита</label>
                    <input type="number" name="defense" value="<?= $item['defense'] ?? '' ?>" placeholder="100">
                </div>
                <div class="form-group">
                    <label>Сопротивление</label>
                    <input type="number" name="resistance" value="<?= $item['resistance'] ?? '' ?>" placeholder="50">
                </div>
            </div>
            
            <div class="form-group">
                <label>Эффекты комплекта</label>
                <textarea name="set_effects" placeholder="Описание эффектов комплекта..."><?= htmlspecialchars($item['set_effects'] ?? '') ?></textarea>
            </div>
            
            <!-- Те же поля что у оружия -->
            <div class="form-row">
                <div class="form-group">
                    <label>Опыт синтеза</label>
                    <input type="number" name="synthesis_exp" value="<?= $item['synthesis_exp'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Бонусный опыт синтеза (%)</label>
                    <input type="number" step="0.01" name="synthesis_bonus_exp" value="<?= $item['synthesis_bonus_exp'] ?? '' ?>">
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label>Прочность</label>
                    <input type="number" name="durability" value="<?= $item['durability'] ?? '' ?>">
                </div>
                <div class="form-group">
                    <label>Ячейки для гравировки</label>
                    <input type="number" name="engraving_slots" value="<?= $item['engraving_slots'] ?? '' ?>">
                </div>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ УКРАШЕНИЙ -->
        <div class="form-section dynamic-fields" id="fields-jewelry">
            <h3>💍 Характеристики украшения</h3>
            <div class="form-group">
                <label>Тип украшения</label>
                <select name="jewelry_type">
                    <option value="">-- Выберите --</option>
                    <option value="earring" <?= ($item['jewelry_type'] ?? '') === 'earring' ? 'selected' : '' ?>>Серьга</option>
                    <option value="ring" <?= ($item['jewelry_type'] ?? '') === 'ring' ? 'selected' : '' ?>>Кольцо</option>
                    <option value="necklace" <?= ($item['jewelry_type'] ?? '') === 'necklace' ? 'selected' : '' ?>>Ожерелье</option>
                </select>
            </div>
            <div class="hint">Подробные характеристики будут добавлены позже</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ КОСТЮМОВ -->
        <div class="form-section dynamic-fields" id="fields-costume">
            <h3>👔 Костюмы</h3>
            <div class="hint">Подробные характеристики будут добавлены позже</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ТРУСОВ -->
        <div class="form-section dynamic-fields" id="fields-underwear">
            <h3>🩲 Трусы</h3>
            <div class="hint">Подробные характеристики будут добавлены позже</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ РАСХОДЫВАЕМЫХ -->
        <div class="form-section dynamic-fields" id="fields-consumable">
            <h3>🧪 Расходываемые</h3>
            <div class="form-group">
                <label>Тип расходуемого</label>
                <select name="consumable_type">
                    <option value="">-- Выберите --</option>
                    <option value="potion" <?= ($item['consumable_type'] ?? '') === 'potion' ? 'selected' : '' ?>>Зелья</option>
                    <option value="food" <?= ($item['consumable_type'] ?? '') === 'food' ? 'selected' : '' ?>>Пища</option>
                    <option value="drink" <?= ($item['consumable_type'] ?? '') === 'drink' ? 'selected' : '' ?>>Напитки</option>
                    <option value="craft" <?= ($item['consumable_type'] ?? '') === 'craft' ? 'selected' : '' ?>>Ремесло</option>
                    <option value="siege" <?= ($item['consumable_type'] ?? '') === 'siege' ? 'selected' : '' ?>>Осадные орудия</option>
                    <option value="ammo" <?= ($item['consumable_type'] ?? '') === 'ammo' ? 'selected' : '' ?>>Снаряды</option>
                    <option value="moon_engraving" <?= ($item['consumable_type'] ?? '') === 'moon_engraving' ? 'selected' : '' ?>>Лунные гравы</option>
                    <option value="engraving" <?= ($item['consumable_type'] ?? '') === 'engraving' ? 'selected' : '' ?>>Гравировки</option>
                    <option value="blueprint" <?= ($item['consumable_type'] ?? '') === 'blueprint' ? 'selected' : '' ?>>Чертежи</option>
                    <option value="chemical" <?= ($item['consumable_type'] ?? '') === 'chemical' ? 'selected' : '' ?>>Химические вещества</option>
                </select>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ РЕМЕСЛА -->
        <div class="form-section dynamic-fields" id="fields-crafting">
            <h3>🔨 Ремесло</h3>
            <div class="form-row">
                <div class="form-group">
                    <label>Тип ремесла</label>
                    <select name="crafting_type" id="craftingType" onchange="updateCraftingSubtype()">
                        <option value="">-- Выберите --</option>
                        <option value="reagent" <?= ($item['crafting_type'] ?? '') === 'reagent' ? 'selected' : '' ?>>Реагенты</option>
                        <option value="raw_material" <?= ($item['crafting_type'] ?? '') === 'raw_material' ? 'selected' : '' ?>>Сырьё</option>
                    </select>
                </div>
                <div class="form-group" id="rawMaterialSubtypeGroup" style="display:none">
                    <label>Подтип сырья</label>
                    <select name="raw_material_subtype">
                        <option value="">-- Выберите --</option>
                        <option value="ore" <?= ($item['raw_material_subtype'] ?? '') === 'ore' ? 'selected' : '' ?>>Руда</option>
                        <option value="wood" <?= ($item['raw_material_subtype'] ?? '') === 'wood' ? 'selected' : '' ?>>Древесина</option>
                        <option value="stone" <?= ($item['raw_material_subtype'] ?? '') === 'stone' ? 'selected' : '' ?>>Камень</option>
                        <option value="hide" <?= ($item['raw_material_subtype'] ?? '') === 'hide' ? 'selected' : '' ?>>Шкуры</option>
                        <option value="fiber" <?= ($item['raw_material_subtype'] ?? '') === 'fiber' ? 'selected' : '' ?>>Волокно</option>
                        <option value="parts" <?= ($item['raw_material_subtype'] ?? '') === 'parts' ? 'selected' : '' ?>>Детали</option>
                        <option value="meat" <?= ($item['raw_material_subtype'] ?? '') === 'meat' ? 'selected' : '' ?>>Мясо</option>
                        <option value="seafood" <?= ($item['raw_material_subtype'] ?? '') === 'seafood' ? 'selected' : '' ?>>Дары моря</option>
                        <option value="grain" <?= ($item['raw_material_subtype'] ?? '') === 'grain' ? 'selected' : '' ?>>Злаки</option>
                        <option value="vegetables" <?= ($item['raw_material_subtype'] ?? '') === 'vegetables' ? 'selected' : '' ?>>Овощи</option>
                        <option value="fruits" <?= ($item['raw_material_subtype'] ?? '') === 'fruits' ? 'selected' : '' ?>>Плоды</option>
                        <option value="spices" <?= ($item['raw_material_subtype'] ?? '') === 'spices' ? 'selected' : '' ?>>Специи</option>
                        <option value="alchemical" <?= ($item['raw_material_subtype'] ?? '') === 'alchemical' ? 'selected' : '' ?>>Алхимические ингредиенты</option>
                        <option value="flowers" <?= ($item['raw_material_subtype'] ?? '') === 'flowers' ? 'selected' : '' ?>>Цветы</option>
                        <option value="fertilizer" <?= ($item['raw_material_subtype'] ?? '') === 'fertilizer' ? 'selected' : '' ?>>Удобрения</option>
                        <option value="gems" <?= ($item['raw_material_subtype'] ?? '') === 'gems' ? 'selected' : '' ?>>Самоцветы</option>
                    </select>
                </div>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ МАТЕРИАЛОВ -->
        <div class="form-section dynamic-fields" id="fields-materials">
            <h3>📦 Материалы</h3>
            <div class="form-group">
                <label>Подтип материалов</label>
                <select name="material_subtype">
                    <option value="">-- Выберите --</option>
                    <option value="paper" <?= ($item['material_subtype'] ?? '') === 'paper' ? 'selected' : '' ?>>Бумага</option>
                    <option value="ingots" <?= ($item['material_subtype'] ?? '') === 'ingots' ? 'selected' : '' ?>>Слитки</option>
                    <option value="lumber" <?= ($item['material_subtype'] ?? '') === 'lumber' ? 'selected' : '' ?>>Древесина</option>
                    <option value="stone" <?= ($item['material_subtype'] ?? '') === 'stone' ? 'selected' : '' ?>>Камень</option>
                    <option value="leather" <?= ($item['material_subtype'] ?? '') === 'leather' ? 'selected' : '' ?>>Кожа</option>
                    <option value="fabric" <?= ($item['material_subtype'] ?? '') === 'fabric' ? 'selected' : '' ?>>Ткань</option>
                    <option value="parts" <?= ($item['material_subtype'] ?? '') === 'parts' ? 'selected' : '' ?>>Запчасти</option>
                    <option value="flasks" <?= ($item['material_subtype'] ?? '') === 'flasks' ? 'selected' : '' ?>>Флаконы</option>
                    <option value="rubber" <?= ($item['material_subtype'] ?? '') === 'rubber' ? 'selected' : '' ?>>Каучук</option>
                    <option value="precious_metals" <?= ($item['material_subtype'] ?? '') === 'precious_metals' ? 'selected' : '' ?>>Драгоценные металлы</option>
                    <option value="reagents" <?= ($item['material_subtype'] ?? '') === 'reagents' ? 'selected' : '' ?>>Реактивы</option>
                    <option value="rarities" <?= ($item['material_subtype'] ?? '') === 'rarities' ? 'selected' : '' ?>>Редкости</option>
                    <option value="dyes" <?= ($item['material_subtype'] ?? '') === 'dyes' ? 'selected' : '' ?>>Красители</option>
                    <option value="cooking_oils" <?= ($item['material_subtype'] ?? '') === 'cooking_oils' ? 'selected' : '' ?>>Пищевые масла</option>
                    <option value="seasonings" <?= ($item['material_subtype'] ?? '') === 'seasonings' ? 'selected' : '' ?>>Приправы</option>
                </select>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ЖИВОТНЫХ -->
        <div class="form-section dynamic-fields" id="fields-animals">
            <h3>🐄 Животные</h3>
            <div class="hint">Все поля по стандарту</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ РАСТЕНИЙ -->
        <div class="form-section dynamic-fields" id="fields-plants">
            <h3>🌱 Растения</h3>
            <div class="form-group">
                <label>Тип растения</label>
                <select name="plant_type">
                    <option value="">-- Выберите --</option>
                    <option value="seedling" <?= ($item['plant_type'] ?? '') === 'seedling' ? 'selected' : '' ?>>Саженцы</option>
                    <option value="seed" <?= ($item['plant_type'] ?? '') === 'seed' ? 'selected' : '' ?>>Семена</option>
                </select>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ДОМАШНЕЙ УТВАРИ -->
        <div class="form-section dynamic-fields" id="fields-household">
            <h3>🏠 Домашняя утварь</h3>
            <div class="hint">Все поля по стандарту</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ КНИГ -->
        <div class="form-section dynamic-fields" id="fields-books">
            <h3>📚 Книги</h3>
            <div class="hint">Все поля по стандарту</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ЗАПЧАСТЕЙ -->
        <div class="form-section dynamic-fields" id="fields-parts">
            <h3>🔧 Запчасти</h3>
            <div class="form-group">
                <label>Тип запчастей</label>
                <select name="parts_type">
                    <option value="">-- Выберите --</option>
                    <option value="transport" <?= ($item['parts_type'] ?? '') === 'transport' ? 'selected' : '' ?>>Транспорт</option>
                    <option value="ships" <?= ($item['parts_type'] ?? '') === 'ships' ? 'selected' : '' ?>>Суда</option>
                    <option value="gliders" <?= ($item['parts_type'] ?? '') === 'gliders' ? 'selected' : '' ?>>Глайдеры</option>
                    <option value="siege" <?= ($item['parts_type'] ?? '') === 'siege' ? 'selected' : '' ?>>Осадные орудия</option>
                </select>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ ПИТОМЦЕВ -->
        <div class="form-section dynamic-fields" id="fields-pets">
            <h3>🐾 Питомцы</h3>
            <div class="form-group">
                <label>Тип питомца</label>
                <select name="pet_type">
                    <option value="">-- Выберите --</option>
                    <option value="mount" <?= ($item['pet_type'] ?? '') === 'mount' ? 'selected' : '' ?>>Ездовые</option>
                    <option value="battle" <?= ($item['pet_type'] ?? '') === 'battle' ? 'selected' : '' ?>>Боевые</option>
                    <option value="equipment" <?= ($item['pet_type'] ?? '') === 'equipment' ? 'selected' : '' ?>>Снаряжение</option>
                </select>
            </div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ КВЕСТОВЫХ -->
        <div class="form-section dynamic-fields" id="fields-quest">
            <h3>📜 Квестовые предметы</h3>
            <div class="hint">Все поля по стандарту</div>
        </div>
        
        <!-- ДИНАМИЧЕСКИЕ ПОЛЯ ДЛЯ РАЗНОГО -->
        <div class="form-section dynamic-fields" id="fields-misc">
            <h3>🎲 Разное</h3>
            <div class="hint">Все поля по стандарту</div>
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? '💾 Сохранить изменения' : '✅ Создать предмет' ?></button>
            <a href="/wiki/admin/items" class="btn btn-secondary">Отмена</a>
        </div>
    </form>
</div>

<script>
// Обновление динамических полей при смене типа предмета
function updateDynamicFields() {
    const itemType = document.getElementById('itemType').value;
    
    // Скрываем все динамические поля
    document.querySelectorAll('.dynamic-fields').forEach(el => {
        el.classList.remove('active');
    });
    
    // Показываем нужные поля
    if (itemType) {
        const targetFields = document.getElementById('fields-' + itemType);
        if (targetFields) {
            targetFields.classList.add('active');
        }
    }
}

// Обновление подтипа оружия
function updateWeaponSubtype() {
    const weaponType = document.getElementById('weaponType').value;
    const subtypeGroup = document.getElementById('weaponSubtypeGroup');
    subtypeGroup.style.display = weaponType === 'one_handed' ? 'block' : 'none';
}

// Обновление подтипа сырья
function updateCraftingSubtype() {
    const craftingType = document.getElementById('craftingType').value;
    const subtypeGroup = document.getElementById('rawMaterialSubtypeGroup');
    subtypeGroup.style.display = craftingType === 'raw_material' ? 'block' : 'none';
}

// Инициализация при загрузке страницы
document.addEventListener('DOMContentLoaded', function() {
    updateDynamicFields();
    updateWeaponSubtype();
    updateCraftingSubtype();
});
</script>
</body>
</html>
