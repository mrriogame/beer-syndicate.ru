<?php
/** @var array $users */
$currentPage = 'currency';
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
            <a href="/admin/achievements" class="admin-nav-link">
                <span class="admin-nav-link-icon">🏆</span> Достижения
            </a>
            <a href="/admin/currency" class="admin-nav-link active">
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

    <!-- Начисление валюты -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>💰</span> Начислить / снять литры пива
        </h2>
        
        <form method="post" action="/admin/currency" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <?= \App\Core\Csrf::field() ?>
            <div style="flex:1 1 250px;">
                <label class="auth-label">
                    Пользователь
                    <select name="user_id" class="auth-input">
                        <?php foreach ($users as $u): ?>
                            <option value="<?= (int)$u['id'] ?>">
                                <?= htmlspecialchars($u['nickname'] ?: $u['email']) ?> — <?= (int)$u['beer_liters'] ?> 🍺
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
            </div>
            <div style="flex:0 0 150px;">
                <label class="auth-label">
                    Количество (+/-)
                    <input type="number" name="delta" class="auth-input" value="10" style="text-align:center;">
                </label>
            </div>
            <button type="submit" class="admin-btn admin-btn--success">💰 Применить</button>
        </form>
    </div>

    <!-- Таблица балансов -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>🍺</span> Балансы пользователей
        </h2>
        
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Пользователь</th>
                        <th>Email</th>
                        <th>Баланс</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($users as $u): ?>
                        <tr>
                            <td><?= (int)$u['id'] ?></td>
                            <td><strong><?= htmlspecialchars($u['nickname'] ?: '—') ?></strong></td>
                            <td style="color:#666;"><?= htmlspecialchars($u['email']) ?></td>
                            <td>
                                <span style="font-weight:700;font-size:16px;color:#e94560;">
                                    <?= (int)$u['beer_liters'] ?> 🍺
                                </span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
