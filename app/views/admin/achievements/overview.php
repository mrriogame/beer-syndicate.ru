<?php
/** @var array $usersWithAchievements */
$currentPage = 'achievements';

$qualityColors = [
    'common' => '#888',
    'rare' => '#4facfe',
    'epic' => '#b44cff',
    'legendary' => '#ffba3b'
];

$qualityEmoji = [
    'common' => '⚪',
    'rare' => '🔵',
    'epic' => '🟣',
    'legendary' => '🟡'
];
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

    <!-- Кнопка назад -->
    <div class="admin-section">
        <a href="/admin/achievements" class="admin-btn admin-btn--secondary">← Назад к достижениям</a>
    </div>

    <!-- Обзор достижений -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>👥</span> Достижения пользователей
        </h2>
        
        <?php if (empty($usersWithAchievements)): ?>
            <p style="color:#666;">Пока никому не выданы достижения.</p>
        <?php else: ?>
            <div class="admin-achievements-overview">
                <?php foreach ($usersWithAchievements as $userData): ?>
                    <div class="admin-user-achievements-card">
                        <div class="admin-user-achievements-header">
                            <?php if ($userData['avatar_path']): ?>
                                <img src="<?= htmlspecialchars($userData['avatar_path']) ?>" 
                                     alt="" class="admin-user-avatar">
                            <?php else: ?>
                                <div class="admin-user-avatar admin-user-avatar--placeholder">👤</div>
                            <?php endif; ?>
                            <div class="admin-user-info">
                                <div class="admin-user-name">
                                    <?= htmlspecialchars($userData['nickname'] ?: $userData['email']) ?>
                                </div>
                                <div class="admin-user-stats">
                                    🏆 <?= count($userData['achievements']) ?> достижений
                                </div>
                            </div>
                        </div>
                        
                        <div class="admin-user-achievements-list">
                            <?php foreach ($userData['achievements'] as $ach): ?>
                                <div class="admin-achievement-item" 
                                     style="border-left-color: <?= $qualityColors[$ach['quality']] ?? '#888' ?>;">
                                    <img src="<?= htmlspecialchars($ach['icon_path']) ?>" 
                                         alt="" class="admin-achievement-icon">
                                    <div class="admin-achievement-info">
                                        <div class="admin-achievement-name">
                                            <?= $qualityEmoji[$ach['quality']] ?? '⚪' ?>
                                            <?= htmlspecialchars($ach['name']) ?>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-achievements-overview {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.admin-user-achievements-card {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e8d5a3;
    overflow: hidden;
}

.admin-user-achievements-header {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 16px;
    background: linear-gradient(135deg, #f8f4e8 0%, #fff8e7 100%);
    border-bottom: 1px solid #e8d5a3;
}

.admin-user-avatar {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    object-fit: cover;
    border: 2px solid #e0a93b;
}

.admin-user-avatar--placeholder {
    background: #e8d5a3;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
}

.admin-user-info {
    flex: 1;
}

.admin-user-name {
    font-size: 16px;
    font-weight: 700;
    color: #3b2611;
}

.admin-user-stats {
    font-size: 13px;
    color: #888;
    margin-top: 2px;
}

.admin-user-achievements-list {
    padding: 12px 16px;
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
}

.admin-achievement-item {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 12px;
    background: #fdfbf7;
    border-radius: 8px;
    border: 1px solid #f0e6d0;
    border-left: 3px solid #888;
}

.admin-achievement-icon {
    width: 32px;
    height: 32px;
    border-radius: 6px;
    object-fit: cover;
}

.admin-achievement-info {
    display: flex;
    flex-direction: column;
}

.admin-achievement-name {
    font-size: 13px;
    font-weight: 600;
    color: #3b2611;
}

.admin-achievement-date {
    font-size: 11px;
    color: #999;
}
</style>
