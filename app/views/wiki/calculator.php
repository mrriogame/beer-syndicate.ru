<?php
/** @var array $category */
/** @var array $categories */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Калькулятор умений — ArcheAge Wiki</title>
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
    
    /* Calculator Page */
    .calc-page {
        max-width: 1400px;
        margin: 0 auto;
        padding: 30px 24px;
    }
    
    .calc-header {
        text-align: center;
        margin-bottom: 30px;
    }
    
    .calc-title {
        font-family: 'Cinzel', serif;
        font-size: 32px;
        color: #fff;
        margin-bottom: 10px;
    }
    
    .calc-title span {
        color: #9b59b6;
    }
    
    .calc-desc {
        color: #888;
        font-size: 15px;
    }
    
    .calc-notice {
        background: linear-gradient(135deg, rgba(142,68,173,0.2), rgba(142,68,173,0.05));
        border: 1px solid rgba(142,68,173,0.3);
        border-radius: 12px;
        padding: 16px 20px;
        margin-bottom: 24px;
        display: flex;
        align-items: center;
        gap: 14px;
    }
    
    .calc-notice-icon {
        font-size: 28px;
    }
    
    .calc-notice-text {
        font-size: 14px;
        color: #bbb;
    }
    
    .calc-notice-text strong {
        color: #fff;
    }
    
    /* Calculator Frame */
    .calc-frame-wrap {
        background: #0a0a14;
        border: 1px solid rgba(255,255,255,0.1);
        border-radius: 16px;
        overflow: hidden;
        position: relative;
    }
    
    .calc-frame {
        width: 100%;
        height: 800px;
        border: none;
    }
    
    .calc-loading {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        text-align: center;
        color: #666;
    }
    
    .calc-loading-spinner {
        width: 50px;
        height: 50px;
        border: 3px solid rgba(142,68,173,0.2);
        border-top-color: #9b59b6;
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin: 0 auto 16px;
    }
    
    @keyframes spin {
        to { transform: rotate(360deg); }
    }
    
    /* Alternative link */
    .calc-alt {
        text-align: center;
        margin-top: 20px;
        padding: 16px;
        background: rgba(255,255,255,0.02);
        border-radius: 10px;
    }
    
    .calc-alt a {
        color: #9b59b6;
        text-decoration: none;
        font-weight: 600;
    }
    
    .calc-alt a:hover {
        text-decoration: underline;
    }
    
    /* Sidebar for categories */
    .calc-layout {
        display: grid;
        grid-template-columns: 250px 1fr;
        gap: 24px;
    }
    
    .calc-sidebar {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 16px;
        padding: 20px;
        height: fit-content;
    }
    
    .calc-sidebar-title {
        font-family: 'Cinzel', serif;
        font-size: 14px;
        color: #f1c40f;
        margin-bottom: 16px;
        padding-bottom: 10px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
    }
    
    .calc-sidebar-link {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        color: #888;
        text-decoration: none;
        border-radius: 8px;
        font-size: 13px;
        margin-bottom: 4px;
    }
    
    .calc-sidebar-link:hover {
        background: rgba(241,196,15,0.1);
        color: #f1c40f;
    }
    
    .calc-sidebar-link.active {
        background: rgba(142,68,173,0.15);
        color: #9b59b6;
    }
    
    @media (max-width: 900px) {
        .calc-layout {
            grid-template-columns: 1fr;
        }
        
        .calc-sidebar {
            display: none;
        }
        
        .calc-frame {
            height: 600px;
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

<div class="calc-page">
    <div class="calc-header">
        <h1 class="calc-title">🧮 Калькулятор <span>Умений</span></h1>
        <p class="calc-desc">Создавайте и планируйте билды для своего персонажа</p>
    </div>
    
    <div class="calc-layout">
        <aside class="calc-sidebar">
            <div class="calc-sidebar-title">📂 Wiki разделы</div>
            <?php foreach ($categories as $slug => $cat): ?>
            <a href="/wiki/<?= $slug ?>" class="calc-sidebar-link <?= $slug === 'calculator' ? 'active' : '' ?>">
                <?= $cat['icon'] ?> <?= htmlspecialchars($cat['name']) ?>
            </a>
            <?php endforeach; ?>
        </aside>
        
        <main>
            <div class="calc-notice">
                <div class="calc-notice-icon">ℹ️</div>
                <div class="calc-notice-text">
                    <strong>Калькулятор умений</strong> — используется официальный калькулятор с archeage.ru. 
                    Выбирайте 3 ветки умений и распределяйте очки навыков.
                </div>
            </div>
            
            <div class="calc-frame-wrap">
                <div class="calc-loading" id="calcLoading">
                    <div class="calc-loading-spinner"></div>
                    <p>Загрузка калькулятора...</p>
                </div>
                <iframe 
                    src="https://archeage.ru/calculator/" 
                    class="calc-frame" 
                    id="calcFrame"
                    onload="document.getElementById('calcLoading').style.display='none';"
                    sandbox="allow-scripts allow-same-origin allow-forms"
                ></iframe>
            </div>
            
            <div class="calc-alt">
                <p>Если калькулятор не загружается, откройте его напрямую: 
                    <a href="https://archeage.ru/calculator/" target="_blank">archeage.ru/calculator ↗</a>
                </p>
            </div>
        </main>
    </div>
</div>

</body>
</html>
