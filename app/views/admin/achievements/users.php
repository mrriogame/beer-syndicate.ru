<?php
/** @var array $users */
/** @var array $achievements */
$currentPage = 'achievements';
?>
<section class="admin-panel">
    <!-- Шапка админки -->
    <div class="admin-header">
        <div class="admin-header-title">
            Панель администратора
            <span class="admin-badge admin-badge--dev">DEV</span>
            <span class="admin-badge admin-badge--version">v1.0</span>
        </div>
        <div class="admin-header-subtitle">
            Управление сайтом гильдии «Пивной Синдикат»
        </div>
        
        <nav class="admin-nav">
            <a href="/admin" class="admin-nav-link">
                <span class="admin-nav-link-icon">📋</span> Заявки
            </a>
            <a href="/admin/users" class="admin-nav-link">
                <span class="admin-nav-link-icon">👥</span> Пользователи
            </a>
            <a href="/admin/achievements" class="admin-nav-link active">
                <span class="admin-nav-link-icon">🏆</span> Достижения
            </a>
            <a href="/admin/currency" class="admin-nav-link">
                <span class="admin-nav-link-icon">🍺</span> Валюта
            </a>
            <a href="/admin/exchange" class="admin-nav-link">
                <span class="admin-nav-link-icon">💱</span> Обменник
            </a>
            <a href="/admin/contribution" class="admin-nav-link">
                <span class="admin-nav-link-icon">🏅</span> Вклад
            </a>
            <a href="/admin/guides" class="admin-nav-link">
                <span class="admin-nav-link-icon">📚</span> Гайды
            </a>
            <a href="/admin/shop-history" class="admin-nav-link">
                <span class="admin-nav-link-icon">🛒</span> История магазина
            </a>
            <a href="/admin/item-catalog" class="admin-nav-link">
                <span class="admin-nav-link-icon">📦</span> Каталог предметов
            </a>
        </nav>
    </div>

    <!-- Назначение достижения -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>🎁</span> Выдать достижение
        </h2>
        
        <form method="post" action="/admin/achievements/assign" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <?= \App\Core\Csrf::field() ?>
            <div style="flex:1 1 200px;">
                <label class="auth-label">
                    Пользователь
                    <select name="user_id" class="auth-input">
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int)$u['id'] ?>">
                                <?= htmlspecialchars($u['nickname'] ?: $u['email']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div style="flex:1 1 250px;">
                <label class="auth-label">
                    Достижение
                    <select name="achievement_id" class="auth-input">
                        <?php foreach ($achievements as $ach): ?>
                            <?php
                            $qualityEmoji = ['common' => '⚪', 'rare' => '🔵', 'epic' => '🟣', 'legendary' => '🟡'];
                            $emoji = $qualityEmoji[$ach['quality']] ?? '⚪';
                            ?>
                            <option value="<?= (int)$ach['id'] ?>">
                                <?= $emoji ?> <?= htmlspecialchars($ach['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <button type="submit" class="admin-btn admin-btn--success">🎁 Выдать</button>
        </form>
    </div>

    <!-- Отобрать достижение -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>🗑</span> Забрать достижение
        </h2>
        
        <form method="post" action="/admin/achievements/revoke" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <?= \App\Core\Csrf::field() ?>
            <div style="flex:1 1 200px;">
                <label class="auth-label">
                    Пользователь
                    <select name="user_id" class="auth-input">
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int)$u['id'] ?>">
                                <?= htmlspecialchars($u['nickname'] ?: $u['email']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div style="flex:1 1 250px;">
                <label class="auth-label">
                    Достижение
                    <select name="achievement_id" class="auth-input">
                        <?php foreach ($achievements as $ach): ?>
                            <?php
                            $qualityEmoji = ['common' => '⚪', 'rare' => '🔵', 'epic' => '🟣', 'legendary' => '🟡'];
                            $emoji = $qualityEmoji[$ach['quality']] ?? '⚪';
                            ?>
                            <option value="<?= (int)$ach['id'] ?>">
                                <?= $emoji ?> <?= htmlspecialchars($ach['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <button type="submit" class="admin-btn admin-btn--danger">🗑 Забрать</button>
        </form>
    </div>

    <!-- Кнопка назад -->
    <div style="margin-top:20px;">
        <a href="/admin/achievements" class="admin-btn admin-btn--secondary">← Назад к списку достижений</a>
    </div>
</section>
