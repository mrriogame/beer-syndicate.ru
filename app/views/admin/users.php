<?php
use App\Config;

/** @var array $users */
/** @var string $q */
/** @var string $role */

$currentPage = 'users';

// Список допустимых ролей в гильдии
$guildRoles = [
    ''                               => '— нет роли —',
    'Пивной Барон (Глава Ги)'        => 'Пивной Барон (Глава Ги)',
    'Пивозавр (Офицеры)'             => 'Пивозавр (Офицеры)',
    'Подпивас'                       => 'Подпивас',
    'Алкаш'                          => 'Алкаш',
    'Пивусик'                        => 'Пивусик',
    'Гость гильдии'                  => 'Гость гильдии',
    'Тестер'                         => 'Тестер (скрытый)',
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
            <a href="/admin/users" class="admin-nav-link active">
                <span class="admin-nav-link-icon">👥</span> Пользователи
            </a>
            <a href="/admin/achievements" class="admin-nav-link">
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

    <!-- Фильтр -->
    <div class="admin-section">
        <form method="get" action="/admin/users" style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <div style="flex:1 1 240px;">
                <label class="auth-label">
                    🔍 Поиск (ник / email / роль)
                    <input type="text" name="q" class="auth-input"
                           value="<?= htmlspecialchars($q ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                           placeholder="Введите запрос...">
                </label>
            </div>
            <div>
                <label class="auth-label">
                    Роль на сайте
                    <select name="role" class="auth-input">
                        <option value="">Любая</option>
                        <option value="user" <?= ($role ?? '') === 'user' ? 'selected' : '' ?>>Пользователь</option>
                        <option value="admin" <?= ($role ?? '') === 'admin' ? 'selected' : '' ?>>Администратор</option>
                    </select>
                </label>
            </div>
            <button type="submit" class="admin-btn admin-btn--primary">Найти</button>
        </form>
    </div>

    <!-- Список пользователей -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>👥</span> Пользователи (<?= count($users) ?>)
        </h2>
        
        <?php if (empty($users)): ?>
            <p style="color:#666;">Пользователи не найдены.</p>
        <?php else: ?>
            <?php foreach ($users as $u): ?>
                <div class="admin-request-card" style="border-left-color: <?= $u['role'] === 'admin' ? '#e94560' : '#667eea' ?>;">
                    <form method="post" action="/admin/user/update">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                        
                        <div style="display:flex;flex-wrap:wrap;gap:12px;margin-bottom:12px;">
                            <div style="flex:1 1 180px;">
                                <label class="auth-label" style="font-size:12px;">
                                    Ник
                                    <input type="text" name="nickname" class="auth-input"
                                           value="<?= htmlspecialchars($u['nickname'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                </label>
                            </div>
                            <div style="flex:1 1 200px;">
                                <label class="auth-label" style="font-size:12px;">
                                    Роль в гильдии
                                    <select name="guild_role" class="auth-input">
                                        <?php foreach ($guildRoles as $value => $label): ?>
                                            <option value="<?= htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                                <?= ($u['guild_role'] ?? '') === $value ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </label>
                            </div>
                            <div style="flex:0 0 150px;">
                                <label class="auth-label" style="font-size:12px;">
                                    Роль на сайте
                                    <select name="role" class="auth-input">
                                        <option value="user" <?= $u['role'] === 'user' ? 'selected' : '' ?>>Пользователь</option>
                                        <option value="admin" <?= $u['role'] === 'admin' ? 'selected' : '' ?>>Администратор</option>
                                    </select>
                                </label>
                            </div>
                        </div>
                        
                        <div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;font-size:13px;color:#666;">
                            <div><strong>Email:</strong> <?= htmlspecialchars($u['email'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                            <div><strong>ID:</strong> <?= (int)$u['id'] ?></div>
                            <div><strong>Регистрация:</strong> <?= htmlspecialchars($u['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                            
                            <div style="margin-left:auto;display:flex;gap:8px;">
                                <button type="submit" class="admin-btn admin-btn--success">💾 Сохранить</button>
                            </div>
                        </div>
                    </form>
                    
                    <form method="post" action="/admin/user/delete" style="margin-top:8px;"
                          onsubmit="return confirm('Удалить пользователя <?= htmlspecialchars($u['nickname'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>?');">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="id" value="<?= (int)$u['id'] ?>">
                        <button type="submit" class="admin-btn admin-btn--danger">🗑 Удалить пользователя</button>
                    </form>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</section>
