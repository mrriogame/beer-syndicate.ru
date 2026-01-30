<?php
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

    <!-- Действия -->
    <div class="admin-section">
        <div style="display:flex;flex-wrap:wrap;gap:10px;">
            <a href="/admin/achievements/create" class="admin-btn admin-btn--primary">➕ Создать достижение</a>
            <a href="/admin/achievements/users" class="admin-btn admin-btn--secondary">🎁 Выдать / Забрать</a>
            <a href="/admin/achievements/overview" class="admin-btn admin-btn--secondary">👥 Кто что имеет</a>
        </div>
    </div>

    <!-- Список достижений -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>🏆</span> Все достижения (<?= count($achievements) ?>)
        </h2>
        
        <?php if (empty($achievements)): ?>
            <p style="color:#666;">Достижения ещё не созданы.</p>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Иконка</th>
                            <th>Название</th>
                            <th>Качество</th>
                            <th>Описание</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($achievements as $ach): ?>
                            <tr>
                                <td><?= (int)$ach['id'] ?></td>
                                <td>
                                    <img src="<?= htmlspecialchars($ach['icon_path']) ?>" 
                                         alt="" style="width:40px;height:40px;border-radius:8px;object-fit:cover;">
                                </td>
                                <td><strong><?= htmlspecialchars($ach['name']) ?></strong></td>
                                <td>
                                    <?php
                                    $qualityColors = [
                                        'common' => '#888',
                                        'rare' => '#4facfe',
                                        'epic' => '#b44cff',
                                        'legendary' => '#ffba3b'
                                    ];
                                    $color = $qualityColors[$ach['quality']] ?? '#888';
                                    ?>
                                    <span style="color:<?= $color ?>;font-weight:600;">
                                        <?= htmlspecialchars(ucfirst($ach['quality'])) ?>
                                    </span>
                                </td>
                                <td style="max-width:200px;font-size:12px;color:#666;">
                                    <?= htmlspecialchars(mb_strimwidth($ach['description'], 0, 60, '…')) ?>
                                </td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <a href="/admin/achievements/edit?id=<?= (int)$ach['id'] ?>" 
                                           class="admin-btn admin-btn--secondary">✏️ Изменить</a>
                                        <form method="post" action="/admin/achievements/delete" style="display:inline;"
                                              onsubmit="return confirm('Удалить достижение? Оно исчезнет у всех пользователей.');">
                                            <?= \App\Core\Csrf::field() ?>
                                            <input type="hidden" name="id" value="<?= (int)$ach['id'] ?>">
                                            <button type="submit" class="admin-btn admin-btn--danger">🗑</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
