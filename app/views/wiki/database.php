<?php
/** @var array $categories @var array $items @var bool $isAdmin */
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
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>База данных — ArcheAge Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Open Sans',sans-serif;background:linear-gradient(180deg,#1a1a2e 0%,#16213e 50%,#0f0f23 100%);min-height:100vh;color:#e8e8e8}
        .wiki-header{background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 0;border-bottom:2px solid #f1c40f}
        .container{max-width:1200px;margin:0 auto;padding:0 20px}
        .header-inner{display:flex;justify-content:space-between;align-items:center}
        .logo{font-family:'Cinzel',serif;font-size:24px;color:#f1c40f;text-decoration:none}
        .logo span{color:#fff}
        .nav{display:flex;gap:20px}
        .nav a{color:#ccc;text-decoration:none;padding:8px 16px;border-radius:20px;transition:all 0.2s}
        .nav a:hover,.nav a.active{background:rgba(241,196,15,0.2);color:#f1c40f}
        
        .page-title{text-align:center;padding:40px 0;font-family:'Cinzel',serif;font-size:32px;color:#f1c40f}
        
        .filters{background:rgba(255,255,255,0.05);padding:20px;border-radius:12px;margin-bottom:30px;display:flex;gap:16px;flex-wrap:wrap;align-items:end}
        .filter-group{flex:1;min-width:200px}
        .filter-group label{display:block;margin-bottom:6px;color:#aaa;font-size:13px}
        .filter-group input,.filter-group select{width:100%;padding:12px;background:rgba(255,255,255,0.1);border:1px solid rgba(255,255,255,0.2);border-radius:8px;color:#fff}
        .btn{padding:12px 24px;background:#f1c40f;color:#1a1a2e;border:none;border-radius:8px;font-weight:600;cursor:pointer}
        
        .items-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:16px}
        .item-card{background:rgba(255,255,255,0.05);border-radius:12px;padding:16px;display:flex;gap:16px;cursor:pointer;transition:all 0.2s}
        .item-card:hover{background:rgba(255,255,255,0.1);transform:translateY(-2px)}
        .item-icon{width:64px;height:64px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2px solid rgba(255,255,255,0.2)}
        .item-icon img{width:100%;height:100%;object-fit:cover;border-radius:6px}
        .item-info{flex:1;min-width:0}
        .item-name{font-weight:600;margin-bottom:4px}
        .item-id{font-size:11px;color:#666;margin-bottom:6px}
        .item-quality{font-size:11px;padding:3px 8px;border-radius:4px;display:inline-block}
        .item-level{font-size:12px;color:#aaa;margin-left:8px}
        
        /* МОДАЛЬНОЕ ОКНО В СТИЛЕ ИГРЫ */
        .modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background:rgba(0,0,0,0.9);z-index:1000;align-items:center;justify-content:center;padding:20px}
        .modal.active{display:flex}
        .modal-content{background:linear-gradient(180deg,#0d1219 0%,#050810 100%);border:3px solid;border-radius:16px;max-width:600px;width:100%;max-height:90vh;overflow-y:auto;position:relative;box-shadow:0 20px 60px rgba(0,0,0,0.9)}
        .modal-close{position:absolute;top:12px;right:12px;background:rgba(255,255,255,0.1);border:none;color:#fff;width:32px;height:32px;border-radius:50%;cursor:pointer;font-size:20px;z-index:10}
        .modal-close:hover{background:rgba(255,255,255,0.2)}
        .modal-header{padding:24px;border-bottom:2px solid rgba(255,255,255,0.1);display:flex;gap:16px;align-items:flex-start}
        .modal-icon{width:96px;height:96px;background:rgba(0,0,0,0.6);border:3px solid;border-radius:12px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
        .modal-icon img{width:100%;height:100%;object-fit:cover;border-radius:9px}
        .modal-header-info{flex:1}
        .modal-title{font-size:20px;font-weight:700;margin-bottom:6px}
        .modal-subtitle{font-size:12px;color:#888;margin-bottom:10px}
        .modal-badges{display:flex;gap:8px;flex-wrap:wrap}
        .modal-badge{padding:4px 12px;border-radius:6px;font-size:11px;font-weight:600}
        .modal-body{padding:20px}
        .stats-section{background:rgba(0,0,0,0.3);border:1px solid rgba(255,255,255,0.05);border-radius:8px;padding:16px;margin-bottom:16px}
        .stats-title{color:#f1c40f;font-size:13px;font-weight:700;margin-bottom:12px}
        .stat-row{display:flex;justify-content:space-between;padding:5px 0;font-size:13px;border-bottom:1px solid rgba(255,255,255,0.03)}
        .stat-row:last-child{border-bottom:none}
        .stat-label{color:#aaa}
        .stat-value{color:#fff;font-weight:600}
        .stat-value.positive{color:#2ecc71}
        .stat-value.gold{color:#f1c40f}
        .description-section{background:rgba(0,0,0,0.2);border-left:3px solid #f1c40f;padding:12px;margin-bottom:16px;border-radius:0 8px 8px 0}
        .description-title{color:#f1c40f;font-size:13px;font-weight:700;margin-bottom:8px}
        .description-text{font-size:13px;line-height:1.6;color:#ccc}
        .personal-badge{background:rgba(231,76,60,0.2);border:1px solid #e74c3c;color:#e74c3c;padding:8px 16px;border-radius:6px;text-align:center;font-weight:600;margin-bottom:16px;font-size:12px}
        .engraving-slots{display:flex;gap:6px;margin-top:8px}
        .engraving-slot{width:32px;height:32px;background:rgba(0,0,0,0.5);border:2px solid rgba(255,255,255,0.2);border-radius:6px}
        
        <?php if ($isAdmin): ?>
        .admin-link{position:fixed;bottom:20px;right:20px;background:#f1c40f;color:#1a1a2e;padding:12px 20px;border-radius:30px;text-decoration:none;font-weight:600;box-shadow:0 4px 20px rgba(0,0,0,0.3)}
        <?php endif; ?>
        
        .empty{text-align:center;padding:60px;color:#666}
        
        @media(max-width:600px){
            .filters{flex-direction:column}
            .filter-group{min-width:100%}
            .modal-header{flex-direction:column;align-items:center;text-align:center}
        }
    </style>
</head>
<body>
<header class="wiki-header">
    <div class="container">
        <div class="header-inner">
            <a href="/wiki" class="logo">ArcheAge <span>Wiki</span></a>
            <nav class="nav">
                <a href="/wiki">Главная</a>
                <a href="/wiki/database" class="active">База данных</a>
                <a href="/wiki/calculator">Калькулятор</a>
            </nav>
        </div>
    </div>
</header>

<div class="container">
    <h1 class="page-title">🗃️ База данных предметов</h1>
    
    <form class="filters" method="GET">
        <div class="filter-group">
            <label>Поиск</label>
            <input type="text" name="q" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>" placeholder="Название или ID...">
        </div>
        <div class="filter-group">
            <label>Качество</label>
            <select name="quality">
                <option value="">Все</option>
                <?php foreach ($qualities as $k => $q): ?>
                <option value="<?= $k ?>" <?= ($_GET['quality'] ?? '') === $k ? 'selected' : '' ?>><?= $q['name'] ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn">🔍 Найти</button>
    </form>
    
    <?php if (empty($items)): ?>
    <div class="empty">Предметы не найдены</div>
    <?php else: ?>
    <div class="items-grid">
        <?php foreach ($items as $item): ?>
        <?php $q = $qualities[$item['quality'] ?? 'common'] ?? $qualities['common']; ?>
        <div class="item-card" onclick="showItem(<?= htmlspecialchars(json_encode($item)) ?>)">
            <div class="item-icon" style="border-color:<?= $q['color'] ?>">
                <?php if (!empty($item['icon_path'])): ?>
                <img src="<?= htmlspecialchars($item['icon_path']) ?>" alt="">
                <?php else: ?>📦<?php endif; ?>
            </div>
            <div class="item-info">
                <div class="item-name" style="color:<?= $q['color'] ?>"><?= htmlspecialchars($item['name'] ?? 'Без названия') ?></div>
                <div class="item-id">ID: <?= htmlspecialchars($item['item_id'] ?? 'unknown') ?></div>
                <span class="item-quality" style="background:<?= $q['color'] ?>;color:<?= in_array($item['quality'] ?? 'common',['uncommon','legendary']) ? '#000' : '#fff' ?>"><?= $q['name'] ?></span>
                <?php if (!empty($item['level'])): ?><span class="item-level">Ур. <?= $item['level'] ?></span><?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<?php if ($isAdmin): ?>
<a href="/wiki/admin/items" class="admin-link">⚙️ Управление</a>
<?php endif; ?>

<div class="modal" id="itemModal" onclick="if(event.target===this)closeModal()">
    <div class="modal-content" id="modalContent">
        <button class="modal-close" onclick="closeModal()">×</button>
        <div class="modal-header">
            <div class="modal-icon" id="modalIcon"></div>
            <div class="modal-header-info">
                <div class="modal-title" id="modalTitle"></div>
                <div class="modal-subtitle" id="modalSubtitle"></div>
                <div class="modal-badges" id="modalBadges"></div>
            </div>
        </div>
        <div class="modal-body" id="modalBody"></div>
    </div>
</div>

<script>
const qualities = <?= json_encode($qualities) ?>;

function showItem(item) {
    const q = qualities[item.quality] || qualities.common;
    
    // Устанавливаем цвет границы модального окна
    document.getElementById('modalContent').style.borderColor = q.color;
    
    // Иконка
    const modalIcon = document.getElementById('modalIcon');
    modalIcon.style.borderColor = q.color;
    modalIcon.innerHTML = item.icon_path ? `<img src="${item.icon_path}" alt="">` : '📦';
    
    // Заголовок
    const title = document.getElementById('modalTitle');
    title.textContent = item.name;
    title.style.color = q.color;
    
    // Подзаголовок
    document.getElementById('modalSubtitle').textContent = `ID: ${item.item_id || 'unknown'}`;
    
    // Бейджи
    const textColor = ['uncommon','legendary'].includes(item.quality) ? '#000' : '#fff';
    let badgesHTML = `<span class="modal-badge" style="background:${q.color};color:${textColor}">${q.name}</span>`;
    if (item.level) badgesHTML += `<span class="modal-badge" style="background:rgba(255,255,255,0.1)">Уровень ${item.level}</span>`;
    document.getElementById('modalBadges').innerHTML = badgesHTML;
    
    // Тело модального окна
    let bodyHTML = '';
    
    // Персональный предмет
    if (item.is_personal == 1) {
        bodyHTML += '<div class="personal-badge">Становится персональным при использовании</div>';
    }
    
    // Требуемый уровень
    if (item.required_level) {
        bodyHTML += `
            <div class="stats-section">
                <div class="stats-title">📊 Требуемый уровень</div>
                <div class="stat-row">
                    <span class="stat-label">Требуемый уровень:</span>
                    <span class="stat-value">${item.required_level}</span>
                </div>
            </div>
        `;
    }
    
    // ОРУЖИЕ
    if (item.item_type === 'weapon') {
        let weaponHTML = '<div class="stats-section"><div class="stats-title">⚔️ Оружие</div>';
        
        if (item.damage) weaponHTML += `<div class="stat-row"><span class="stat-label">Урон:</span><span class="stat-value">${item.damage}</span></div>`;
        if (item.agility) weaponHTML += `<div class="stat-row"><span class="stat-label">Сноровка:</span><span class="stat-value">${item.agility}</span></div>`;
        if (item.durability) weaponHTML += `<div class="stat-row"><span class="stat-label">Прочность:</span><span class="stat-value">${item.durability}</span></div>`;
        
        weaponHTML += '</div>';
        bodyHTML += weaponHTML;
        
        // Статы
        if (item.stat_dexterity || item.stat_strength || item.stat_stamina || item.stat_intelligence || item.stat_spirit) {
            let statsHTML = '<div class="stats-section"><div class="stats-title">📈 Статы</div>';
            if (item.stat_dexterity) statsHTML += `<div class="stat-row"><span class="stat-label">Ловкость:</span><span class="stat-value positive">+${item.stat_dexterity}</span></div>`;
            if (item.stat_strength) statsHTML += `<div class="stat-row"><span class="stat-label">Сила:</span><span class="stat-value positive">+${item.stat_strength}</span></div>`;
            if (item.stat_stamina) statsHTML += `<div class="stat-row"><span class="stat-label">Выносливость:</span><span class="stat-value positive">+${item.stat_stamina}</span></div>`;
            if (item.stat_intelligence) statsHTML += `<div class="stat-row"><span class="stat-label">Интеллект:</span><span class="stat-value positive">+${item.stat_intelligence}</span></div>`;
            if (item.stat_spirit) statsHTML += `<div class="stat-row"><span class="stat-label">Сила духа:</span><span class="stat-value positive">+${item.stat_spirit}</span></div>`;
            statsHTML += '</div>';
            bodyHTML += statsHTML;
        }
        
        // XP и синтез
        if (item.weapon_xp || item.synthesis_exp) {
            let xpHTML = '<div class="stats-section"><div class="stats-title">✨ Опыт и синтез</div>';
            if (item.weapon_xp) xpHTML += `<div class="stat-row"><span class="stat-label">XP:</span><span class="stat-value">${item.weapon_xp}</span></div>`;
            if (item.synthesis_exp) xpHTML += `<div class="stat-row"><span class="stat-label">Опыт синтеза:</span><span class="stat-value">${item.synthesis_exp}</span></div>`;
            if (item.synthesis_bonus_exp) xpHTML += `<div class="stat-row"><span class="stat-label">Бонусный опыт:</span><span class="stat-value">${item.synthesis_bonus_exp}%</span></div>`;
            if (item.synthesis_gold_cost) {
                const gold = item.synthesis_gold_cost.split(',');
                xpHTML += `<div class="stat-row"><span class="stat-label">Золото для синтеза:</span><span class="stat-value gold">💰${gold[0]||0} 🥈${gold[1]||0} 🥉${gold[2]||0}</span></div>`;
            }
            if (item.max_synthesis_rank) {
                const maxRank = qualities[item.max_synthesis_rank] || qualities.common;
                xpHTML += `<div class="stat-row"><span class="stat-label">Макс. ранг:</span><span class="stat-value" style="color:${maxRank.color}">${maxRank.name}</span></div>`;
            }
            xpHTML += '</div>';
            bodyHTML += xpHTML;
        }
        
        // Гравировки
        if (item.engraving_slots) {
            let slots = '';
            for (let i = 0; i < parseInt(item.engraving_slots); i++) slots += '<div class="engraving-slot"></div>';
            bodyHTML += `<div class="stats-section"><div class="stats-title">💎 Ячейки для гравировки: ${item.engraving_slots}</div><div class="engraving-slots">${slots}</div></div>`;
        }
        
        // Эффекты синтеза
        if (item.synthesis_effects) {
            bodyHTML += `<div class="description-section"><div class="description-title">✨ Эффекты синтеза</div><div class="description-text">В качестве вспомогательного материала при синтезе можно использовать высокоуровневое снаряжение такого же либо лучшего качества, а также трофейное снаряжение мифических противников.</div></div>`;
        }
    }
    
    // ДОСПЕХИ
    if (item.item_type === 'armor') {
        let armorHTML = '<div class="stats-section"><div class="stats-title">🛡️ Доспех</div>';
        if (item.defense) armorHTML += `<div class="stat-row"><span class="stat-label">Защита:</span><span class="stat-value">${item.defense}</span></div>`;
        if (item.resistance) armorHTML += `<div class="stat-row"><span class="stat-label">Сопротивление:</span><span class="stat-value">${item.resistance}</span></div>`;
        if (item.durability) armorHTML += `<div class="stat-row"><span class="stat-label">Прочность:</span><span class="stat-value">${item.durability}</span></div>`;
        armorHTML += '</div>';
        bodyHTML += armorHTML;
        
        if (item.set_effects) {
            bodyHTML += `<div class="description-section"><div class="description-title">✨ Эффекты комплекта</div><div class="description-text">${item.set_effects}</div></div>`;
        }
    }
    
    // Использование
    if (item.usage_info) {
        bodyHTML += `<div class="description-section"><div class="description-title">⚡ Использование</div><div class="description-text">${item.usage_info}</div></div>`;
    }
    
    // Дополнительный эффект
    if (item.additional_effect) {
        bodyHTML += `<div class="description-section"><div class="description-title">💫 Дополнительный эффект</div><div class="description-text">${item.additional_effect}</div></div>`;
    }
    
    // Описание
    if (item.description) {
        bodyHTML += `<div class="description-section"><div class="description-title">📝 Описание</div><div class="description-text">${item.description}</div></div>`;
    }
    
    // Получение
    if (item.obtaining) {
        bodyHTML += `<div class="description-section"><div class="description-title">🎁 Получение</div><div class="description-text">${item.obtaining}</div></div>`;
    }
    
    // Старые поля для совместимости
    if (item.stats) {
        bodyHTML += `<div class="stats-section"><div class="stats-title">📊 Характеристики</div><div class="description-text">${item.stats.replace(/\n/g,'<br>')}</div></div>`;
    }
    
    document.getElementById('modalBody').innerHTML = bodyHTML;
    document.getElementById('itemModal').classList.add('active');
}

function closeModal() {
    document.getElementById('itemModal').classList.remove('active');
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
