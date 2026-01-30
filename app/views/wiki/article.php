<?php
/** @var array $article @var array $categories @var array $itemsMap @var bool $isAdmin */
$qualities = [
    'common' => ['name' => 'Обычный', 'color' => '#9d9d9d'],
    'uncommon' => ['name' => 'Необычный', 'color' => '#1eff00'],
    'rare' => ['name' => 'Редкий', 'color' => '#0070dd'],
    'heroic' => ['name' => 'Героический', 'color' => '#a335ee'],
    'unique' => ['name' => 'Уникальный', 'color' => '#ff8000'],
    'celestial' => ['name' => 'Небесный', 'color' => '#e6cc80'],
    'divine' => ['name' => 'Божественный', 'color' => '#ff69b4'],
    'epic' => ['name' => 'Эпический', 'color' => '#ff4500'],
    'legendary' => ['name' => 'Легендарный', 'color' => '#ffd700'],
    'mythic' => ['name' => 'Мифический', 'color' => '#ff0000'],
];

// Преобразуем wiki-item теги в HTML
$content = $article['content'];
$content = preg_replace_callback('/<wiki-item id="([^"]+)">([^<]*)<\/wiki-item>/', function($m) use ($itemsMap, $qualities) {
    $itemId = $m[1];
    $itemName = $m[2];
    if (isset($itemsMap[$itemId])) {
        $item = $itemsMap[$itemId];
        $q = $qualities[$item['quality']] ?? $qualities['common'];
        $icon = $item['icon_path'] ? '<img src="'.htmlspecialchars($item['icon_path']).'" alt="">' : '📦';
        $data = htmlspecialchars(json_encode($item));
        return '<span class="wiki-item" data-item=\''.$data.'\' style="color:'.$q['color'].'">'.$icon.' '.$itemName.'</span>';
    }
    return $itemName;
}, $content);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($article['title']) ?> — ArcheAge Wiki</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Open+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box;margin:0;padding:0}
        body{font-family:'Open Sans',sans-serif;background:linear-gradient(180deg,#1a1a2e 0%,#16213e 50%,#0f0f23 100%);min-height:100vh;color:#e8e8e8}
        .wiki-header{background:linear-gradient(135deg,#1a1a2e,#16213e);padding:20px 0;border-bottom:2px solid #f1c40f}
        .container{max-width:1000px;margin:0 auto;padding:0 20px}
        .header-inner{display:flex;justify-content:space-between;align-items:center}
        .logo{font-family:'Cinzel',serif;font-size:24px;color:#f1c40f;text-decoration:none}
        .logo span{color:#fff}
        .nav{display:flex;gap:20px}
        .nav a{color:#ccc;text-decoration:none;padding:8px 16px;border-radius:20px;transition:all 0.2s}
        .nav a:hover{background:rgba(241,196,15,0.2);color:#f1c40f}
        
        .breadcrumbs{padding:20px 0;color:#888;font-size:14px}
        .breadcrumbs a{color:#f1c40f;text-decoration:none}
        
        .article{background:rgba(255,255,255,0.05);border-radius:16px;padding:32px;margin-bottom:30px}
        .article-header{margin-bottom:24px;border-bottom:1px solid rgba(255,255,255,0.1);padding-bottom:20px}
        .article-title{font-family:'Cinzel',serif;font-size:28px;color:#f1c40f;margin-bottom:8px}
        .article-meta{color:#888;font-size:13px}
        .article-content{line-height:1.8;font-size:15px}
        .article-content h2{font-family:'Cinzel',serif;color:#f1c40f;margin:24px 0 12px;font-size:22px}
        .article-content h3{color:#e8e8e8;margin:20px 0 10px;font-size:18px}
        .article-content p{margin-bottom:16px}
        .article-content img{max-width:100%;border-radius:8px;margin:16px 0}
        .article-content a{color:#f1c40f}
        
        .wiki-item{display:inline-flex;align-items:center;gap:4px;padding:2px 8px;background:rgba(255,255,255,0.1);border-radius:4px;cursor:pointer;font-weight:500;transition:all 0.2s}
        .wiki-item:hover{background:rgba(241,196,15,0.2)}
        .wiki-item img{width:18px;height:18px;border-radius:3px}
        
        .item-tooltip{position:fixed;background:#1a1a2e;border:1px solid #f1c40f;border-radius:12px;padding:16px;max-width:300px;z-index:1000;display:none;box-shadow:0 8px 30px rgba(0,0,0,0.5)}
        .item-tooltip.show{display:block}
        .item-tooltip-header{display:flex;gap:12px;margin-bottom:12px}
        .item-tooltip-icon{width:48px;height:48px;border-radius:8px;background:rgba(255,255,255,0.1);display:flex;align-items:center;justify-content:center}
        .item-tooltip-icon img{width:100%;height:100%;object-fit:cover;border-radius:8px}
        .item-tooltip-name{font-weight:600}
        .item-tooltip-quality{font-size:11px;padding:2px 6px;border-radius:4px;margin-top:4px;display:inline-block}
        .item-tooltip-desc{font-size:13px;color:#ccc;line-height:1.5}
        
        <?php if ($isAdmin): ?>
        .admin-link{position:fixed;bottom:20px;right:20px;background:#f1c40f;color:#1a1a2e;padding:12px 20px;border-radius:30px;text-decoration:none;font-weight:600}
        <?php endif; ?>
    </style>
</head>
<body>
<header class="wiki-header">
    <div class="container">
        <div class="header-inner">
            <a href="/wiki" class="logo">ArcheAge <span>Wiki</span></a>
            <nav class="nav">
                <a href="/wiki">Главная</a>
                <a href="/wiki/database">База данных</a>
                <a href="/wiki/calculator">Калькулятор</a>
            </nav>
        </div>
    </div>
</header>

<div class="container">
    <div class="breadcrumbs">
        <a href="/wiki">Wiki</a>
        <?php if (!empty($article['category']) && isset($categories[$article['category']])): ?>
        → <a href="/wiki/<?= $article['category'] ?>"><?= $categories[$article['category']]['name'] ?></a>
        <?php endif; ?>
        <?php if (!empty($article['subcategory']) && isset($categories[$article['category']]['subcategories'][$article['subcategory']])): ?>
        → <a href="/wiki/<?= $article['category'] ?>/<?= $article['subcategory'] ?>"><?= $categories[$article['category']]['subcategories'][$article['subcategory']] ?></a>
        <?php endif; ?>
        → <?= htmlspecialchars($article['title']) ?>
    </div>
    
    <article class="article">
        <header class="article-header">
            <h1 class="article-title"><?= htmlspecialchars($article['title']) ?></h1>
            <div class="article-meta">
                👁️ <?= $article['views'] ?> просмотров • 
                📅 <?= date('d.m.Y', strtotime($article['created_at'])) ?>
            </div>
        </header>
        <div class="article-content">
            <?= $content ?>
        </div>
    </article>
</div>

<?php if ($isAdmin): ?>
<a href="/wiki/admin/articles/<?= $article['id'] ?>/edit" class="admin-link">✏️ Редактировать</a>
<?php endif; ?>

<div class="item-tooltip" id="itemTooltip"></div>

<script>
const qualities = <?= json_encode($qualities) ?>;
const tooltip = document.getElementById('itemTooltip');

document.querySelectorAll('.wiki-item').forEach(el => {
    el.addEventListener('mouseenter', e => {
        const item = JSON.parse(el.dataset.item);
        const q = qualities[item.quality] || qualities.common;
        tooltip.innerHTML = `
            <div class="item-tooltip-header">
                <div class="item-tooltip-icon">${item.icon_path ? `<img src="${item.icon_path}">` : '📦'}</div>
                <div>
                    <div class="item-tooltip-name" style="color:${q.color}">${item.name}</div>
                    <span class="item-tooltip-quality" style="background:${q.color};color:${['uncommon','celestial','legendary'].includes(item.quality)?'#000':'#fff'}">${q.name}</span>
                </div>
            </div>
            ${item.description ? `<div class="item-tooltip-desc">${item.description}</div>` : ''}
            ${item.stats ? `<div class="item-tooltip-desc" style="margin-top:8px">${item.stats.replace(/\n/g,'<br>')}</div>` : ''}
        `;
        tooltip.classList.add('show');
    });
    
    el.addEventListener('mousemove', e => {
        tooltip.style.left = (e.pageX + 15) + 'px';
        tooltip.style.top = (e.pageY + 15) + 'px';
    });
    
    el.addEventListener('mouseleave', () => {
        tooltip.classList.remove('show');
    });
});
</script>
</body>
</html>
