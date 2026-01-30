<?php
/** @var array $category */
/** @var string $categorySlug */
/** @var array $categories */
/** @var array $articles */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($category['name']) ?> — ArcheAge Wiki</title>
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
    
    .wiki-header {
        background: rgba(0,0,0,0.6);
        padding: 16px 0;
        position: sticky;
        top: 0;
        z-index: 100;
        backdrop-filter: blur(10px);
        border-bottom: 1px solid rgba(255,255,255,0.05);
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
        gap: 12px;
        text-decoration: none;
    }
    
    .wiki-logo-icon {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, #f1c40f, #e67e22);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 22px;
    }
    
    .wiki-logo-text {
        font-family: 'Cinzel', serif;
        font-size: 22px;
        font-weight: 700;
        color: #f1c40f;
    }
    
    .wiki-beta {
        background: #e74c3c;
        color: #fff;
        padding: 4px 10px;
        border-radius: 12px;
        font-size: 10px;
        font-weight: 700;
    }
    
    .wiki-nav a {
        color: #888;
        text-decoration: none;
        padding: 8px 14px;
        border-radius: 6px;
        font-size: 13px;
    }
    
    .wiki-nav a:hover { color: #f1c40f; }
    
    /* Layout */
    .wiki-layout {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px 24px;
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 30px;
    }
    
    /* Sidebar */
    .wiki-sidebar {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 16px;
        padding: 20px;
        height: fit-content;
        position: sticky;
        top: 90px;
    }
    
    .wiki-sidebar-title {
        font-family: 'Cinzel', serif;
        font-size: 14px;
        color: #f1c40f;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .wiki-sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #aaa;
        text-decoration: none;
        border-radius: 8px;
        font-size: 14px;
        margin-bottom: 4px;
        transition: all 0.2s;
    }
    
    .wiki-sidebar-link:hover {
        background: rgba(241,196,15,0.1);
        color: #f1c40f;
    }
    
    .wiki-sidebar-link.active {
        background: rgba(241,196,15,0.15);
        color: #f1c40f;
    }
    
    .wiki-sidebar-icon { font-size: 18px; }
    
    /* Main Content */
    .wiki-main {
        min-height: 60vh;
    }
    
    .wiki-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #666;
        margin-bottom: 20px;
    }
    
    .wiki-breadcrumb a {
        color: #888;
        text-decoration: none;
    }
    
    .wiki-breadcrumb a:hover { color: #f1c40f; }
    
    .wiki-page-header {
        display: flex;
        align-items: center;
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .wiki-page-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, rgba(241,196,15,0.2), rgba(241,196,15,0.05));
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 36px;
    }
    
    .wiki-page-title {
        font-family: 'Cinzel', serif;
        font-size: 32px;
        color: #fff;
    }
    
    .wiki-page-desc {
        color: #666;
        font-size: 14px;
        margin-top: 4px;
    }
    
    /* Subcategories Grid */
    .wiki-subcats {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 16px;
        margin-bottom: 40px;
    }
    
    .wiki-subcat-card {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 12px;
        padding: 20px;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .wiki-subcat-card:hover {
        border-color: rgba(241,196,15,0.4);
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    }
    
    .wiki-subcat-name {
        font-weight: 600;
        color: #fff;
        margin-bottom: 6px;
    }
    
    .wiki-subcat-count {
        font-size: 12px;
        color: #666;
    }
    
    /* Articles List */
    .wiki-articles-title {
        font-family: 'Cinzel', serif;
        font-size: 18px;
        color: #f1c40f;
        margin-bottom: 16px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .wiki-articles-title::after {
        content: '';
        flex: 1;
        height: 1px;
        background: rgba(241,196,15,0.2);
    }
    
    .wiki-articles-empty {
        text-align: center;
        padding: 60px 20px;
        color: #555;
    }
    
    .wiki-articles-empty-icon {
        font-size: 48px;
        margin-bottom: 16px;
        opacity: 0.5;
    }
    
    .wiki-article-row {
        display: flex;
        align-items: center;
        gap: 16px;
        padding: 14px 16px;
        background: rgba(255,255,255,0.02);
        border-radius: 10px;
        margin-bottom: 8px;
        text-decoration: none;
        transition: all 0.2s;
    }
    
    .wiki-article-row:hover {
        background: rgba(241,196,15,0.08);
    }
    
    .wiki-article-icon {
        width: 40px;
        height: 40px;
        background: rgba(255,255,255,0.05);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    
    .wiki-article-title {
        color: #fff;
        font-weight: 500;
    }
    
    .wiki-article-meta {
        font-size: 12px;
        color: #666;
    }
    
    @media (max-width: 900px) {
        .wiki-layout {
            grid-template-columns: 1fr;
        }
        
        .wiki-sidebar {
            position: static;
        }
    }
    </style>
</head>
<body>

<header class="wiki-header">
    <div class="wiki-header-inner">
        <a href="/wiki" class="wiki-logo">
            <div class="wiki-logo-icon">📚</div>
            <span class="wiki-logo-text">ArcheAge Wiki</span>
        </a>
        <span class="wiki-beta">BETA</span>
        <nav class="wiki-nav">
            <a href="/">🍺 На сайт</a>
            <a href="/wiki">📚 Wiki</a>
        </nav>
    </div>
</header>

<div class="wiki-layout">
    <aside class="wiki-sidebar">
        <div class="wiki-sidebar-title">📂 Категории</div>
        <?php foreach ($categories as $slug => $cat): ?>
        <a href="/wiki/<?= $slug ?>" class="wiki-sidebar-link <?= $slug === $categorySlug ? 'active' : '' ?>">
            <span class="wiki-sidebar-icon"><?= $cat['icon'] ?></span>
            <?= htmlspecialchars($cat['name']) ?>
        </a>
        <?php endforeach; ?>
    </aside>
    
    <main class="wiki-main">
        <div class="wiki-breadcrumb">
            <a href="/wiki">Wiki</a>
            <span>›</span>
            <span><?= htmlspecialchars($category['name']) ?></span>
        </div>
        
        <div class="wiki-page-header">
            <div class="wiki-page-icon"><?= $category['icon'] ?></div>
            <div>
                <h1 class="wiki-page-title"><?= htmlspecialchars($category['name']) ?></h1>
                <p class="wiki-page-desc"><?= count($category['subcategories']) ?> разделов</p>
            </div>
        </div>
        
        <?php if (!empty($category['subcategories'])): ?>
        <div class="wiki-subcats">
            <?php foreach ($category['subcategories'] as $subSlug => $subName): ?>
            <a href="/wiki/<?= $categorySlug ?>/<?= $subSlug ?>" class="wiki-subcat-card">
                <div class="wiki-subcat-name"><?= htmlspecialchars($subName) ?></div>
                <div class="wiki-subcat-count">0 статей</div>
            </a>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <div class="wiki-articles-title">📄 Все статьи</div>
        
        <?php if (empty($articles)): ?>
        <div class="wiki-articles-empty">
            <div class="wiki-articles-empty-icon">📭</div>
            <p>Пока нет статей в этой категории</p>
            <p style="font-size: 13px; margin-top: 8px;">Скоро здесь появится контент!</p>
        </div>
        <?php else: ?>
            <?php foreach ($articles as $article): ?>
            <a href="/wiki/article/<?= $article['id'] ?>" class="wiki-article-row">
                <div class="wiki-article-icon">📄</div>
                <div>
                    <div class="wiki-article-title"><?= htmlspecialchars($article['title']) ?></div>
                    <div class="wiki-article-meta"><?= $article['views'] ?> просмотров</div>
                </div>
            </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </main>
</div>

</body>
</html>
