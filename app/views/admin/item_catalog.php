<?php
/** @var array $items */
$currentPage = 'item-catalog';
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
            <a href="/admin/item-catalog" class="admin-nav-link active">
                <span class="admin-nav-link-icon">📦</span> Каталог предметов
            </a>
        </nav>
    </div>

    <!-- Добавление предмета -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>➕</span> Добавить предмет
        </h2>
        
        <form method="post" action="/admin/item-catalog/add" enctype="multipart/form-data"
              style="display:flex;flex-wrap:wrap;gap:12px;align-items:flex-end;">
            <?= \App\Core\Csrf::field() ?>
            <div style="flex:1 1 250px;">
                <label class="auth-label">
                    Название предмета
                    <input type="text" name="name" class="auth-input" required placeholder="Например: Эпический меч">
                </label>
            </div>
            <div style="flex:0 0 200px;">
                <label class="auth-label">
                    Картинка
                    <input type="file" name="image" accept="image/*" class="auth-input" style="padding:4px;">
                </label>
            </div>
            <button type="submit" class="admin-btn admin-btn--success">➕ Добавить</button>
        </form>
    </div>

    <!-- Список предметов -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>📦</span> Каталог предметов (<?= count($items) ?>)
        </h2>
        
        <?php if (empty($items)): ?>
            <p style="color:#666;">Каталог пуст. Добавьте первый предмет выше.</p>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th style="width:50px;">ID</th>
                            <th style="width:60px;">Фото</th>
                            <th>Название</th>
                            <th style="width:200px;">Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= (int)$it['id'] ?></td>
                                <td>
                                    <?php if (!empty($it['image_path'])): ?>
                                        <img src="<?= htmlspecialchars($it['image_path'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                             alt="" style="width:40px;height:40px;border-radius:6px;object-fit:cover;">
                                    <?php else: ?>
                                        <div style="width:40px;height:40px;border-radius:6px;background:#ddd;display:flex;align-items:center;justify-content:center;color:#999;">?</div>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <form method="post" action="/admin/item-catalog/update" enctype="multipart/form-data"
                                          style="display:flex;gap:8px;align-items:center;">
                                        <?= \App\Core\Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                        <input type="text" name="name" class="auth-input" style="flex:1;"
                                               value="<?= htmlspecialchars($it['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                                        <input type="file" name="image" accept="image/*" style="width:120px;font-size:11px;">
                                        <button type="submit" class="admin-btn admin-btn--secondary">💾</button>
                                    </form>
                                </td>
                                <td>
                                    <form method="post" action="/admin/item-catalog/delete"
                                          onsubmit="return confirm('Удалить предмет из каталога?');">
                                        <?= \App\Core\Csrf::field() ?>
                                        <input type="hidden" name="id" value="<?= (int)$it['id'] ?>">
                                        <button type="submit" class="admin-btn admin-btn--danger">🗑 Удалить</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
