<?php
/** @var array $requests */
/** @var array $stats */

// Определяем текущую страницу для подсветки в навигации
$currentPage = 'requests';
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
        
        <!-- Навигация -->
        <nav class="admin-nav">
            <a href="/admin" class="admin-nav-link <?= $currentPage === 'requests' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">📋</span> Заявки
            </a>
            <a href="/admin/users" class="admin-nav-link <?= $currentPage === 'users' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">👥</span> Пользователи
            </a>
            <a href="/admin/achievements" class="admin-nav-link <?= $currentPage === 'achievements' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">🏆</span> Достижения
            </a>
            <a href="/admin/currency" class="admin-nav-link <?= $currentPage === 'currency' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">🍺</span> Валюта
            </a>
            <a href="/admin/exchange" class="admin-nav-link <?= $currentPage === 'exchange' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">💱</span> Обменник
            </a>
            <a href="/admin/contribution" class="admin-nav-link <?= $currentPage === 'contribution' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">🏅</span> Вклад
            </a>
            <a href="/admin/guides" class="admin-nav-link">
                <span class="admin-nav-link-icon">📚</span> Гайды
            </a>
            <a href="/admin/shop-history" class="admin-nav-link <?= $currentPage === 'shop-history' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">🛒</span> История магазина
            </a>
            <a href="/admin/item-catalog" class="admin-nav-link <?= $currentPage === 'item-catalog' ? 'active' : '' ?>">
                <span class="admin-nav-link-icon">📦</span> Каталог предметов
            </a>
        </nav>
    </div>

    <!-- Статистика -->
    <?php if (!empty($stats)): ?>
    <div class="admin-stats">
        <div class="admin-stat-card">
            <div class="admin-stat-value"><?= (int)($stats['pending_requests'] ?? 0) ?></div>
            <div class="admin-stat-label">Заявок на рассмотрении</div>
        </div>
        <div class="admin-stat-card admin-stat-card--green">
            <div class="admin-stat-value"><?= (int)($stats['total_users'] ?? 0) ?></div>
            <div class="admin-stat-label">Всего пользователей</div>
        </div>
        <div class="admin-stat-card admin-stat-card--orange">
            <div class="admin-stat-value"><?= (int)($stats['total_achievements'] ?? 0) ?></div>
            <div class="admin-stat-label">Достижений</div>
        </div>
        <div class="admin-stat-card admin-stat-card--blue">
            <div class="admin-stat-value"><?= (int)($stats['shop_items'] ?? 0) ?></div>
            <div class="admin-stat-label">Товаров в магазине</div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Заявки на регистрацию -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>📋</span> Заявки на регистрацию
        </h2>
        
        <?php if (empty($requests)): ?>
            <p style="color:#666; font-size:14px;">Нет новых заявок на регистрацию.</p>
        <?php else: ?>
            <?php foreach ($requests as $req): ?>
                <div class="admin-request-card">
                    <div class="admin-request-info">
                        <div class="admin-request-field">
                            <strong>Email:</strong> <?= htmlspecialchars($req['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </div>
                        <div class="admin-request-field">
                            <strong>Ник:</strong> <?= htmlspecialchars($req['ingame_nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </div>
                        <?php if (!empty($req['telegram'])): ?>
                            <div class="admin-request-field">
                                <strong>Telegram:</strong> <?= htmlspecialchars($req['telegram'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($req['discord'])): ?>
                            <div class="admin-request-field">
                                <strong>Discord:</strong> <?= htmlspecialchars($req['discord'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                            </div>
                        <?php endif; ?>
                        <div class="admin-request-field">
                            <strong>Отправлено:</strong> <?= htmlspecialchars($req['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </div>
                    </div>
                    
                    <div class="admin-request-actions">
                        <form method="post" action="/admin/approve" style="display:inline;">
                            <?= \App\Core\Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                            <button type="submit" class="admin-btn admin-btn--success">✓ Одобрить</button>
                        </form>
                        
                        <form method="post" action="/admin/reject" style="display:inline-flex; align-items:center; gap:8px;">
                            <?= \App\Core\Csrf::field() ?>
                            <input type="hidden" name="id" value="<?= (int)$req['id'] ?>">
                            <input type="text" name="comment" class="auth-input" 
                                   placeholder="Причина отказа (необязательно)"
                                   style="width:200px; padding:6px 10px; font-size:12px;">
                            <button type="submit" class="admin-btn admin-btn--danger">✕ Отклонить</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
