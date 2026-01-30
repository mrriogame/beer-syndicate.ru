<?php
/** @var array $categories @var bool $isAdmin */
$isAdmin = $isAdmin ?? false;
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArcheAge Wiki — Beer Syndicate</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600;700&family=Open+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        font-family: 'Open Sans', sans-serif;
        background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f0f23 100%);
        min-height: 100vh;
        color: #e0e0e0;
    }
    
    /* Header Wiki */
    .wiki-header {
        background: linear-gradient(180deg, rgba(0,0,0,0.8) 0%, transparent 100%);
        padding: 20px 0;
        position: sticky;
        top: 0;
        z-index: 100;
        backdrop-filter: blur(10px);
    }
    
    .wiki-header-inner {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    .wiki-logo {
        display: flex;
        align-items: center;
        gap: 16px;
        text-decoration: none;
    }
    
    .wiki-logo-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #f1c40f, #e67e22);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    
    .wiki-logo-text {
        font-family: 'Cinzel', serif;
        font-size: 28px;
        font-weight: 700;
        color: #f1c40f;
        text-shadow: 0 2px 10px rgba(241,196,15,0.3);
    }
    
    .wiki-logo-sub {
        font-size: 12px;
        color: #888;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    
    .wiki-beta {
        background: linear-gradient(135deg, #e74c3c, #c0392b);
        color: #fff;
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 1px;
        animation: pulse-beta 2s infinite;
    }
    
    @keyframes pulse-beta {
        0%, 100% { box-shadow: 0 0 0 0 rgba(231,76,60,0.4); }
        50% { box-shadow: 0 0 0 10px rgba(231,76,60,0); }
    }
    
    .wiki-nav {
        display: flex;
        gap: 8px;
    }
    
    .wiki-nav a {
        color: #aaa;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.2s;
    }
    
    .wiki-nav a:hover {
        color: #f1c40f;
        background: rgba(241,196,15,0.1);
    }
    
    /* Hero Section */
    .wiki-hero {
        text-align: center;
        padding: 60px 24px 80px;
        background: radial-gradient(ellipse at center top, rgba(241,196,15,0.1) 0%, transparent 60%);
    }
    
    .wiki-hero h1 {
        font-family: 'Cinzel', serif;
        font-size: 48px;
        color: #fff;
        margin-bottom: 16px;
        text-shadow: 0 4px 20px rgba(0,0,0,0.5);
    }
    
    .wiki-hero h1 span {
        color: #f1c40f;
    }
    
    .wiki-hero p {
        font-size: 18px;
        color: #888;
        max-width: 600px;
        margin: 0 auto 30px;
    }
    
    .wiki-search {
        max-width: 500px;
        margin: 0 auto;
        position: relative;
    }
    
    .wiki-search input {
        width: 100%;
        padding: 16px 24px 16px 50px;
        background: rgba(255,255,255,0.05);
        border: 2px solid rgba(241,196,15,0.3);
        border-radius: 50px;
        font-size: 16px;
        color: #fff;
        transition: all 0.3s;
    }
    
    .wiki-search input:focus {
        outline: none;
        border-color: #f1c40f;
        background: rgba(255,255,255,0.1);
        box-shadow: 0 0 30px rgba(241,196,15,0.2);
    }
    
    .wiki-search input::placeholder {
        color: #666;
    }
    
    .wiki-search-icon {
        position: absolute;
        left: 20px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 18px;
        color: #666;
    }
    
    /* Categories Grid */
    .wiki-content {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px 60px;
    }
    
    .wiki-section-title {
        font-family: 'Cinzel', serif;
        font-size: 24px;
        color: #f1c40f;
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .wiki-section-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: linear-gradient(90deg, rgba(241,196,15,0.5), transparent);
    }
    
    .wiki-categories {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 24px;
    }
    
    .wiki-category-card {
        background: linear-gradient(135deg, rgba(255,255,255,0.05) 0%, rgba(255,255,255,0.02) 100%);
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        padding: 24px;
        transition: all 0.3s;
        cursor: pointer;
        text-decoration: none;
        display: block;
    }
    
    .wiki-category-card:hover {
        transform: translateY(-4px);
        border-color: rgba(241,196,15,0.5);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3), 0 0 30px rgba(241,196,15,0.1);
    }
    
    .wiki-category-header {
        display: flex;
        align-items: center;
        gap: 16px;
        margin-bottom: 16px;
    }
    
    .wiki-category-icon {
        width: 56px;
        height: 56px;
        background: linear-gradient(135deg, rgba(241,196,15,0.2), rgba(241,196,15,0.05));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
    }
    
    .wiki-category-name {
        font-family: 'Cinzel', serif;
        font-size: 20px;
        color: #fff;
        font-weight: 600;
    }
    
    .wiki-category-count {
        font-size: 12px;
        color: #666;
    }
    
    .wiki-subcategories {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }
    
    .wiki-subcategory-tag {
        background: rgba(255,255,255,0.05);
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        color: #888;
        transition: all 0.2s;
    }
    
    .wiki-category-card:hover .wiki-subcategory-tag {
        background: rgba(241,196,15,0.1);
        color: #f1c40f;
    }
    
    /* Calculator Card Special */
    .wiki-category-card.calculator {
        background: linear-gradient(135deg, rgba(142,68,173,0.2) 0%, rgba(142,68,173,0.05) 100%);
        border-color: rgba(142,68,173,0.3);
    }
    
    .wiki-category-card.calculator:hover {
        border-color: rgba(142,68,173,0.6);
        box-shadow: 0 20px 40px rgba(0,0,0,0.3), 0 0 30px rgba(142,68,173,0.2);
    }
    
    .wiki-category-card.calculator .wiki-category-icon {
        background: linear-gradient(135deg, rgba(142,68,173,0.3), rgba(142,68,173,0.1));
    }
    
    /* Footer */
    .wiki-footer {
        text-align: center;
        padding: 30px;
        border-top: 1px solid rgba(255,255,255,0.05);
        color: #555;
        font-size: 13px;
    }
    
    .wiki-footer a {
        color: #f1c40f;
        text-decoration: none;
    }
    
    /* Mobile */
    @media (max-width: 768px) {
        .wiki-header-inner {
            flex-direction: column;
            gap: 16px;
        }
        
        .wiki-hero h1 {
            font-size: 32px;
        }
        
        .wiki-categories {
            grid-template-columns: 1fr;
        }
        
        .wiki-nav {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
    </style>
</head>
<body>

<header class="wiki-header">
    <div class="wiki-header-inner">
        <a href="/wiki" class="wiki-logo">
            <div class="wiki-logo-icon">📚</div>
            <div>
                <div class="wiki-logo-text">ArcheAge Wiki</div>
                <div class="wiki-logo-sub">Beer Syndicate</div>
            </div>
        </a>
        <span class="wiki-beta">BETA</span>
        <nav class="wiki-nav">
            <a href="/">🍺 На сайт</a>
            <a href="/wiki">📚 Главная</a>
            <a href="/wiki/database">🗃️ База данных</a>
            <a href="/wiki/calculator">🧮 Калькулятор</a>
            <?php if ($isAdmin): ?>
            <a href="/wiki/admin" style="color:#f1c40f">⚙️ Админка</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<section class="wiki-hero">
    <h1>ArcheAge <span>Wiki</span></h1>
    <p>Энциклопедия знаний по игре ArcheAge. Квесты, рецепты, предметы, доспехи и всё что нужно знать!</p>
    
    <div class="wiki-search">
        <span class="wiki-search-icon">🔍</span>
        <input type="text" placeholder="Поиск по Wiki..." id="wikiSearch">
    </div>
</section>

<main class="wiki-content">
    <h2 class="wiki-section-title">📂 Категории</h2>
    
    <div class="wiki-categories">
        <?php foreach ($categories as $slug => $cat): ?>
        <a href="/wiki/<?= $slug ?>" class="wiki-category-card <?= $slug === 'calculator' ? 'calculator' : '' ?>">
            <div class="wiki-category-header">
                <div class="wiki-category-icon"><?= $cat['icon'] ?></div>
                <div>
                    <div class="wiki-category-name"><?= htmlspecialchars($cat['name']) ?></div>
                    <?php if (!empty($cat['subcategories'])): ?>
                    <div class="wiki-category-count"><?= count($cat['subcategories']) ?> разделов</div>
                    <?php endif; ?>
                </div>
            </div>
            <?php if (!empty($cat['subcategories'])): ?>
            <div class="wiki-subcategories">
                <?php $shown = 0; foreach ($cat['subcategories'] as $subSlug => $subName): ?>
                    <?php if ($shown++ >= 5) break; ?>
                    <span class="wiki-subcategory-tag"><?= htmlspecialchars($subName) ?></span>
                <?php endforeach; ?>
                <?php if (count($cat['subcategories']) > 5): ?>
                    <span class="wiki-subcategory-tag">+<?= count($cat['subcategories']) - 5 ?></span>
                <?php endif; ?>
            </div>
            <?php else: ?>
            <p style="color: #666; font-size: 14px;">Интерактивный калькулятор билдов и умений</p>
            <?php endif; ?>
        </a>
        <?php endforeach; ?>
    </div>
</main>

<footer class="wiki-footer">
    <p>ArcheAge Wiki — часть проекта <a href="/">Beer Syndicate</a></p>
    <p style="margin-top: 8px;">© 2026 • Создано игроками для игроков</p>
</footer>

<script>
document.getElementById('wikiSearch')?.addEventListener('keyup', function(e) {
    if (e.key === 'Enter' && this.value.trim()) {
        window.location.href = '/wiki/search?q=' + encodeURIComponent(this.value.trim());
    }
});
</script>

</body>
</html>
