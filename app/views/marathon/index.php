<?php
/**
 * Страница Марафона героев - отдельный дизайн без общего layout
 * @var array|null $user @var array $quests @var int $totalTokens 
 * @var array $completedToday @var array $history @var string $weekEnd @var string $weekStart
 */
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Марафон героев — Пивной Синдикат</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    
    body {
        font-family: 'Inter', -apple-system, sans-serif;
        background: #0d0d15;
        min-height: 100vh;
        color: #e0e0e0;
    }
    
    /* Фоновый эффект */
    body::before {
        content: '';
        position: fixed;
        top: 0; left: 0; right: 0; bottom: 0;
        background: 
            radial-gradient(ellipse at 30% 0%, rgba(218,165,32,0.08) 0%, transparent 50%),
            radial-gradient(ellipse at 70% 100%, rgba(139,69,19,0.06) 0%, transparent 50%);
        pointer-events: none;
        z-index: 0;
    }
    
    /* Header */
    .marathon-header {
        position: fixed;
        top: 0; left: 0; right: 0;
        height: 60px;
        background: rgba(13,13,21,0.95);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(218,165,32,0.15);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 32px;
        z-index: 1000;
    }
    
    .marathon-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        text-decoration: none;
    }
    .marathon-logo-icon { font-size: 28px; }
    .marathon-logo-text {
        font-family: 'Cinzel', serif;
        font-size: 20px;
        font-weight: 700;
    }
    .marathon-logo-text span:first-child { color: #fff; }
    .marathon-logo-text span:last-child { color: #daa520; }
    
    .marathon-back {
        color: #daa520;
        text-decoration: none;
        padding: 10px 24px;
        border: 1px solid rgba(218,165,32,0.4);
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s;
    }
    .marathon-back:hover {
        background: rgba(218,165,32,0.1);
        border-color: #daa520;
    }
    
    /* Main */
    .marathon-main {
        position: relative;
        z-index: 1;
        max-width: 1300px;
        margin: 0 auto;
        padding: 80px 24px 40px;
    }
    
    /* Hero */
    .marathon-hero {
        text-align: center;
        padding: 24px 0 16px;
    }
    .marathon-week-badge {
        display: inline-block;
        background: linear-gradient(135deg, rgba(218,165,32,0.2), rgba(139,69,19,0.15));
        border: 1px solid rgba(218,165,32,0.3);
        color: #daa520;
        padding: 8px 20px;
        border-radius: 24px;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 16px;
    }
    .marathon-title {
        font-family: 'Cinzel', serif;
        font-size: 42px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 10px;
    }
    .marathon-title span { color: #daa520; }
    .marathon-subtitle {
        color: #777;
        font-size: 15px;
    }
    
    /* Stats */
    .marathon-stats {
        display: flex;
        justify-content: center;
        gap: 24px;
        margin: 28px 0;
    }
    .marathon-stat {
        background: rgba(255,255,255,0.03);
        border: 1px solid rgba(255,255,255,0.08);
        border-radius: 16px;
        padding: 20px 36px;
        text-align: center;
        min-width: 180px;
    }
    .marathon-stat--tokens {
        background: linear-gradient(135deg, rgba(218,165,32,0.12) 0%, rgba(139,69,19,0.06) 100%);
        border-color: rgba(218,165,32,0.25);
    }
    .marathon-stat--timer {
        background: linear-gradient(135deg, rgba(231,76,60,0.08) 0%, rgba(139,0,0,0.04) 100%);
        border-color: rgba(231,76,60,0.2);
    }
    .marathon-stat-value {
        font-size: 32px;
        font-weight: 700;
    }
    .marathon-stat--tokens .marathon-stat-value { color: #daa520; }
    .marathon-stat--timer .marathon-stat-value { color: #e74c3c; font-size: 26px; }
    .marathon-stat-label {
        font-size: 13px;
        color: #666;
        margin-top: 6px;
    }
    
    /* Login notice */
    .marathon-login {
        text-align: center;
        padding: 24px;
        background: rgba(218,165,32,0.05);
        border: 1px solid rgba(218,165,32,0.15);
        border-radius: 12px;
        margin-bottom: 28px;
    }
    .marathon-login p { color: #888; margin-bottom: 14px; }
    .marathon-login-btn {
        display: inline-block;
        padding: 12px 32px;
        background: linear-gradient(135deg, #daa520, #b8860b);
        color: #000;
        text-decoration: none;
        border-radius: 8px;
        font-weight: 600;
    }
    
    /* Section header */
    .marathon-section-header {
        text-align: center;
        margin-bottom: 20px;
    }
    .marathon-section-title {
        font-family: 'Cinzel', serif;
        font-size: 26px;
        color: #daa520;
    }
    .marathon-section-sub {
        color: #555;
        font-size: 13px;
        margin-top: 6px;
    }
    
    /* Quests Grid - 2 columns */
    .marathon-quests {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 14px;
    }
    
    .marathon-quest {
        background: rgba(255,255,255,0.025);
        border: 1px solid rgba(255,255,255,0.06);
        border-radius: 12px;
        padding: 18px 20px;
        cursor: <?= $user ? 'pointer' : 'default' ?>;
        transition: all 0.2s;
        position: relative;
    }
    .marathon-quest:hover {
        background: rgba(255,255,255,0.04);
        border-color: rgba(218,165,32,0.2);
    }
    .marathon-quest.completed {
        background: rgba(46,204,113,0.06);
        border-color: rgba(46,204,113,0.3);
    }
    .marathon-quest.completed::after {
        content: '✓';
        position: absolute;
        top: 14px; right: 14px;
        width: 26px; height: 26px;
        background: #27ae60;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        font-weight: bold;
        color: #fff;
    }
    
    .marathon-quest-reward {
        display: flex;
        align-items: center;
        gap: 6px;
        margin-bottom: 10px;
    }
    .marathon-quest-reward-label {
        color: #555;
        font-size: 12px;
    }
    .marathon-token {
        width: 22px; height: 22px;
        background: linear-gradient(135deg, #ffd700, #daa520);
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        box-shadow: 0 2px 8px rgba(218,165,32,0.3);
    }
    
    .marathon-quest-text {
        color: #c8c8c8;
        font-size: 14px;
        line-height: 1.55;
        margin-bottom: 12px;
        padding-right: 30px;
    }
    
    .marathon-quest-hint-btn {
        color: #daa520;
        font-size: 12px;
        cursor: pointer;
        opacity: 0.8;
    }
    .marathon-quest-hint-btn:hover { opacity: 1; }
    
    .marathon-quest-hint {
        display: none;
        margin-top: 12px;
        padding: 12px 14px;
        background: rgba(0,0,0,0.25);
        border-left: 3px solid #daa520;
        border-radius: 0 8px 8px 0;
        font-size: 12px;
        color: #999;
        line-height: 1.5;
    }
    .marathon-quest.show-hint .marathon-quest-hint { display: block; }
    
    /* History */
    .marathon-history {
        margin-top: 36px;
        background: rgba(255,255,255,0.02);
        border: 1px solid rgba(255,255,255,0.05);
        border-radius: 16px;
        padding: 24px;
    }
    .marathon-history h3 {
        font-family: 'Cinzel', serif;
        color: #daa520;
        font-size: 20px;
        margin-bottom: 18px;
    }
    .marathon-history-list {
        max-height: 280px;
        overflow-y: auto;
    }
    .marathon-history-item {
        display: flex;
        align-items: center;
        padding: 12px 14px;
        background: rgba(46,204,113,0.04);
        border-left: 3px solid #27ae60;
        border-radius: 0 8px 8px 0;
        margin-bottom: 8px;
    }
    .marathon-history-quest {
        flex: 1;
        font-size: 13px;
        color: #aaa;
    }
    .marathon-history-tokens {
        color: #27ae60;
        font-weight: 600;
        margin: 0 16px;
    }
    .marathon-history-date {
        font-size: 12px;
        color: #555;
    }
    .marathon-history-empty {
        text-align: center;
        color: #444;
        padding: 24px;
    }
    
    /* Responsive */
    @media (max-width: 900px) {
        .marathon-quests { grid-template-columns: 1fr; }
        .marathon-title { font-size: 30px; }
        .marathon-stats { flex-direction: column; align-items: center; }
        .marathon-stat { width: 100%; max-width: 280px; }
        .marathon-main { padding: 70px 16px 32px; }
        .marathon-header { padding: 0 16px; }
    }
    </style>
</head>
<body>

<header class="marathon-header">
    <a href="/marathon" class="marathon-logo">
        <span class="marathon-logo-icon">🏆</span>
        <span class="marathon-logo-text"><span>Марафон</span> <span>героев</span></span>
    </a>
    <a href="/news" class="marathon-back">← На сайт</a>
</header>

<main class="marathon-main">
    <section class="marathon-hero">
        <div class="marathon-week-badge">📅 Неделя 3 из 6</div>
        <h1 class="marathon-title">🏆 Марафон <span>героев</span></h1>
        <p class="marathon-subtitle">Выполняйте задания и зарабатывайте жетоны. Максимум 100 за неделю!</p>
    </section>
    
    <div class="marathon-stats">
        <div class="marathon-stat marathon-stat--tokens">
            <div class="marathon-stat-value" id="totalTokens"><?= $totalTokens ?> / 100</div>
            <div class="marathon-stat-label">🎖️ Жетонов за неделю</div>
        </div>
        <div class="marathon-stat marathon-stat--timer">
            <div class="marathon-stat-value" id="timer">--:--:--</div>
            <div class="marathon-stat-label">⏰ До смены заданий</div>
        </div>
    </div>
    
    <?php if (!$user): ?>
    <div class="marathon-login">
        <p>Чтобы отмечать выполненные квесты, войдите в аккаунт</p>
        <a href="/login" class="marathon-login-btn">Войти</a>
    </div>
    <?php endif; ?>
    
    <div class="marathon-section-header">
        <h2 class="marathon-section-title">📜 Задания</h2>
        <p class="marathon-section-sub">Нажмите на квест, чтобы отметить выполнение. Сброс ежедневно в 00:00 МСК.</p>
    </div>
    
    <div class="marathon-quests">
        <?php foreach ($quests as $id => $quest): ?>
        <div class="marathon-quest <?= in_array($id, $completedToday) ? 'completed' : '' ?>" 
             data-id="<?= $id ?>"
             <?= $user ? 'onclick="toggleQuest(this)"' : '' ?>>
            <div class="marathon-quest-reward">
                <span class="marathon-quest-reward-label">Награда:</span>
                <?php for ($i = 0; $i < $quest['tokens']; $i++): ?>
                <span class="marathon-token">🎖</span>
                <?php endfor; ?>
            </div>
            <div class="marathon-quest-text"><?= htmlspecialchars($quest['name']) ?></div>
            <span class="marathon-quest-hint-btn" onclick="event.stopPropagation(); this.parentElement.classList.toggle('show-hint')">ℹ️ Подсказка</span>
            <div class="marathon-quest-hint">💡 <?= htmlspecialchars($quest['hint']) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if ($user): ?>
    <div class="marathon-history">
        <h3>📋 История выполнений</h3>
        <div class="marathon-history-list" id="historyList">
            <?php if (!empty($history)): ?>
            <?php foreach ($history as $item): ?>
            <div class="marathon-history-item" data-quest-id="<?= $item['quest_id'] ?? '' ?>">
                <span class="marathon-history-quest">✅ <?= htmlspecialchars(mb_substr($item['quest_name'], 0, 55)) ?>...</span>
                <span class="marathon-history-tokens">+<?= $item['tokens'] ?></span>
                <span class="marathon-history-date"><?= date('d.m H:i', strtotime($item['created_at'])) ?></span>
            </div>
            <?php endforeach; ?>
            <?php else: ?>
            <div class="marathon-history-empty">Выполните первый квест — он появится здесь!</div>
            <?php endif; ?>
        </div>
    </div>
    <?php endif; ?>
</main>

<script>
const weekEnd = new Date('<?= $weekEnd ?>');
const isLoggedIn = <?= $user ? 'true' : 'false' ?>;

function updateTimer() {
    const now = new Date();
    const diff = weekEnd - now;
    if (diff <= 0) { document.getElementById('timer').textContent = 'Обновление...'; return; }
    
    const d = Math.floor(diff / 86400000);
    const h = Math.floor((diff % 86400000) / 3600000);
    const m = Math.floor((diff % 3600000) / 60000);
    const s = Math.floor((diff % 60000) / 1000);
    
    let text = d > 0 ? d + 'д ' : '';
    text += String(h).padStart(2,'0') + ':' + String(m).padStart(2,'0') + ':' + String(s).padStart(2,'0');
    document.getElementById('timer').textContent = text;
}
setInterval(updateTimer, 1000);
updateTimer();

function toggleQuest(el) {
    if (!isLoggedIn) return;
    
    const questId = el.dataset.id;
    
    fetch('/marathon/toggle', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'quest_id=' + questId
    })
    .then(r => r.json())
    .then(data => {
        if (data.error) { alert(data.error); return; }
        
        const isCompleted = data.action === 'completed';
        el.classList.toggle('completed', isCompleted);
        document.getElementById('totalTokens').textContent = data.totalTokens + ' / 100';
        
        // Обновляем историю
        const historyList = document.getElementById('historyList');
        if (historyList) {
            if (isCompleted) {
                // Добавляем в начало списка
                const item = document.createElement('div');
                item.className = 'marathon-history-item';
                item.dataset.questId = questId;
                item.innerHTML = `
                    <span class="marathon-history-quest">✅ ${data.questName.substring(0, 55)}...</span>
                    <span class="marathon-history-tokens">+${data.tokens}</span>
                    <span class="marathon-history-date">${data.timestamp}</span>
                `;
                historyList.insertBefore(item, historyList.firstChild);
                
                // Убираем "пусто" если было
                const empty = historyList.querySelector('.marathon-history-empty');
                if (empty) empty.remove();
            } else {
                // Удаляем из списка
                const item = historyList.querySelector(`[data-quest-id="${questId}"]`);
                if (item) item.remove();
                
                // Если список пуст - показываем "пусто"
                if (!historyList.querySelector('.marathon-history-item')) {
                    historyList.innerHTML = '<div class="marathon-history-empty">Выполните первый квест — он появится здесь!</div>';
                }
            }
        }
    });
}
</script>

</body>
</html>
