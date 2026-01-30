<?php
/** @var array $items */
$qualities = [
    'useless' => ['name' => 'Бесполезный', 'color' => '#6b6b6b'],
    'common' => ['name' => 'Обычный', 'color' => '#9d9d9d'],
    'uncommon' => ['name' => 'Необычный', 'color' => '#1eff00'],
    'rare' => ['name' => 'Редкий', 'color' => '#0070dd'],
    'unique' => ['name' => 'Уникальный', 'color' => '#a335ee'],
    'epic' => ['name' => 'Эпический', 'color' => '#ff8000'],
    'legendary' => ['name' => 'Легендарный', 'color' => '#ffd700'],
    'relic' => ['name' => 'Реликвия', 'color' => '#e6cc80'],
    'age_of_wonders' => ['name' => 'Эпохи чудес', 'color' => '#ff69b4'],
    'age_of_tales' => ['name' => 'Эпохи сказаний', 'color' => '#ff4500'],
    'age_of_legends' => ['name' => 'Эпохи легенд', 'color' => '#dc143c'],
    'age_of_myths' => ['name' => 'Эпохи мифов', 'color' => '#8b0000'],
    'age_of_twelve' => ['name' => 'Эпохи Двенадцати', 'color' => '#ff0000'],
];

$itemTypeNames = [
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
    'quest' => 'Квестовые',
    'misc' => 'Разное',
];
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Предметы — Wiki Админка</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Open Sans', sans-serif; background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%); min-height: 100vh; color: #e8e8e8; }
        .container { max-width: 1200px; margin: 0 auto; padding: 20px; }
        
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header h1 { font-family: 'Cinzel', serif; color: #f1c40f; }
        
        .nav-tabs { display: flex; gap: 10px; margin-bottom: 20px; }
        .nav-tab { padding: 12px 24px; background: rgba(255,255,255,0.05); border-radius: 8px 8px 0 0; text-decoration: none; color: #aaa; }
        .nav-tab.active, .nav-tab:hover { background: rgba(241,196,15,0.2); color: #f1c40f; }
        
        .section { background: rgba(255,255,255,0.05); border-radius: 12px; padding: 24px; }
        .section-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .section-header h2 { color: #f1c40f; font-family: 'Cinzel', serif; }
        
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; cursor: pointer; border: none; }
        .btn-primary { background: #f1c40f; color: #1a1a2e; }
        .btn-secondary { background: rgba(255,255,255,0.1); color: #fff; }
        .btn-danger { background: #e74c3c; color: #fff; }
        .btn-sm { padding: 6px 12px; font-size: 13px; }
        
        .alert { padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .alert-success { background: rgba(46, 204, 113, 0.2); color: #2ecc71; }
        
        .items-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 16px; }
        .item-card { background: rgba(255,255,255,0.05); border-radius: 10px; padding: 16px; display: flex; gap: 12px; transition: transform 0.2s; }
        .item-card:hover { transform: translateY(-2px); background: rgba(255,255,255,0.08); }
        .item-icon { width: 56px; height: 56px; border-radius: 8px; background: rgba(255,255,255,0.1); display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .item-icon img { width: 100%; height: 100%; object-fit: cover; border-radius: 8px; }
        .item-info { flex: 1; min-width: 0; }
        .item-name { font-weight: 600; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .item-id { font-size: 11px; color: #666; margin-bottom: 6px; }
        .item-badges { display: flex; gap: 4px; flex-wrap: wrap; margin-bottom: 4px; }
        .item-badge { font-size: 10px; padding: 3px 8px; border-radius: 4px; display: inline-block; }
        .item-actions { display: flex; flex-direction: column; gap: 6px; }
        
        .search-box { margin-bottom: 20px; display: flex; gap: 12px; flex-wrap: wrap; }
        .search-box input { flex: 1; min-width: 250px; padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; }
        .search-box select { padding: 12px; background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.2); border-radius: 8px; color: #fff; min-width: 150px; }
        
        .stats-bar { display: flex; gap: 20px; margin-bottom: 20px; padding: 16px; background: rgba(241,196,15,0.1); border-radius: 8px; }
        .stat-item { text-align: center; }
        .stat-value { font-size: 28px; font-weight: 700; color: #f1c40f; }
        .stat-label { font-size: 12px; color: #aaa; }
        
        @media(max-width:768px) { 
            .items-grid { grid-template-columns: 1fr; }
            .search-box { flex-direction: column; }
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>🎒 База предметов</h1>
        <a href="/wiki/admin/items/create" class="btn btn-primary">+ Добавить предмет</a>
    </div>
    
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="alert alert-success"><?= $_SESSION['flash_success']; unset($_SESSION['flash_success']); ?></div>
    <?php endif; ?>
    
    <div class="nav-tabs">
        <a href="/wiki/admin" class="nav-tab">📝 Статьи</a>
        <a href="/wiki/admin/categories" class="nav-tab">📁 Категории</a>
        <a href="/wiki/admin/items" class="nav-tab active">🎒 Предметы</a>
    </div>
    
    <div class="section">
        <div class="stats-bar">
            <div class="stat-item">
                <div class="stat-value"><?= count($items) ?></div>
                <div class="stat-label">Всего предметов</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?= count(array_filter($items, fn($i) => ($i['item_type'] ?? 'misc') === 'weapon')) ?></div>
                <div class="stat-label">Оружия</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?= count(array_filter($items, fn($i) => ($i['item_type'] ?? 'misc') === 'armor')) ?></div>
                <div class="stat-label">Доспехов</div>
            </div>
            <div class="stat-item">
                <div class="stat-value"><?= count(array_filter($items, fn($i) => ($i['is_personal'] ?? 0) == 1)) ?></div>
                <div class="stat-label">Персональных</div>
            </div>
        </div>
        
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Поиск по названию или ID..." oninput="filterItems()">
            <select id="typeFilter" onchange="filterItems()">
                <option value="">Все типы</option>
                <?php foreach ($itemTypeNames as $k => $v): ?>
                <option value="<?= $k ?>"><?= $v ?></option>
                <?php endforeach; ?>
            </select>
            <select id="qualityFilter" onchange="filterItems()">
                <option value="">Все качества</option>
                <?php foreach ($qualities as $k => $q): ?>
                <option value="<?= $k ?>"><?= $q['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div class="items-grid" id="itemsGrid">
            <?php foreach ($items as $item): ?>
            <?php 
                $q = $qualities[$item['quality'] ?? 'common'] ?? $qualities['common']; 
                $itemTypeName = $itemTypeNames[$item['item_type'] ?? 'misc'] ?? 'Разное';
                $searchData = strtolower(($item['name'] ?? '') . ' ' . ($item['item_id'] ?? ''));
            ?>
            <div class="item-card" 
                 data-search="<?= htmlspecialchars($searchData) ?>"
                 data-type="<?= htmlspecialchars($item['item_type'] ?? 'misc') ?>"
                 data-quality="<?= htmlspecialchars($item['quality'] ?? 'common') ?>">
                <div class="item-icon">
                    <?php if (!empty($item['icon_path'])): ?>
                        <img src="<?= htmlspecialchars($item['icon_path']) ?>" alt="">
                    <?php else: ?>
                        📦
                    <?php endif; ?>
                </div>
                <div class="item-info">
                    <div class="item-name" style="color: <?= $q['color'] ?>"><?= htmlspecialchars($item['name'] ?? 'Без названия') ?></div>
                    <div class="item-id">ID: <?= htmlspecialchars($item['item_id'] ?? 'unknown') ?></div>
                    <div class="item-badges">
                        <span class="item-badge" style="background: <?= $q['color'] ?>; color: <?= in_array($item['quality'] ?? 'common', ['uncommon', 'legendary']) ? '#000' : '#fff' ?>"><?= $q['name'] ?></span>
                        <span class="item-badge" style="background: rgba(255,255,255,0.1); color: #aaa"><?= $itemTypeName ?></span>
                        <?php if (($item['is_personal'] ?? 0) == 1): ?>
                        <span class="item-badge" style="background: rgba(241,196,15,0.3); color: #f1c40f">Персональный</span>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="item-actions">
                    <a href="/wiki/admin/items/<?= $item['id'] ?? 0 ?>/edit" class="btn btn-secondary btn-sm">✏️</a>
                    <form method="POST" action="/wiki/admin/items/<?= $item['id'] ?? 0 ?>/delete" onsubmit="return confirm('Удалить?')">
                        <button type="submit" class="btn btn-danger btn-sm">🗑️</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
            <?php if (empty($items)): ?>
            <div style="grid-column: 1/-1; text-align: center; color: #666; padding: 40px;">
                Предметов пока нет. <a href="/wiki/admin/items/create" style="color:#f1c40f">Добавить первый?</a>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
function filterItems() {
    const query = document.getElementById('searchInput').value.toLowerCase();
    const typeFilter = document.getElementById('typeFilter').value;
    const qualityFilter = document.getElementById('qualityFilter').value;
    
    document.querySelectorAll('.item-card').forEach(card => {
        const text = card.dataset.search;
        const type = card.dataset.type;
        const quality = card.dataset.quality;
        
        const matchesSearch = text.includes(query);
        const matchesType = !typeFilter || type === typeFilter;
        const matchesQuality = !qualityFilter || quality === qualityFilter;
        
        card.style.display = (matchesSearch && matchesType && matchesQuality) ? '' : 'none';
    });
}
</script>
</body>
</html>
