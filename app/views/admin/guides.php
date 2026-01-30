<?php
/** @var array $pendingGuides */
/** @var array $pendingEdits */
/** @var array $deleteRequests */
/** @var array $allGuides */

$currentPage = 'guides';
?>
<section class="admin-panel">
    <div class="admin-header">
        <div class="admin-header-title">
            Панель администратора
            <span class="admin-badge admin-badge--dev">DEV</span>
        </div>
        <div class="admin-header-subtitle">Управление гайдами</div>
        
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
            <a href="/admin/guides" class="admin-nav-link active">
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

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Новые гайды на модерации -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>📝</span> Новые гайды на модерации 
            <?php if (count($pendingGuides) > 0): ?>
                <span class="admin-badge admin-badge--warning"><?= count($pendingGuides) ?></span>
            <?php endif; ?>
        </h2>
        
        <?php if (empty($pendingGuides)): ?>
            <p style="color:#666;">Нет гайдов на модерации.</p>
        <?php else: ?>
            <div class="admin-guides-list">
                <?php foreach ($pendingGuides as $guide): ?>
                    <div class="admin-guide-item">
                        <div class="admin-guide-info">
                            <div class="admin-guide-title"><?= htmlspecialchars($guide['title']) ?></div>
                            <div class="admin-guide-meta">
                                <span>👤 <?= htmlspecialchars($guide['nickname']) ?></span>
                                <span>📁 <?= htmlspecialchars($guide['category']) ?></span>
                                <span>📅 <?= date('d.m.Y H:i', strtotime($guide['created_at'])) ?></span>
                            </div>
                        </div>
                        <div class="admin-guide-actions">
                            <a href="/admin/guides/<?= (int)$guide['id'] ?>/preview" class="admin-btn">👁 Просмотр</a>
                            <form method="post" action="/admin/guides/<?= (int)$guide['id'] ?>/approve" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="admin-btn admin-btn--success">✓ Одобрить</button>
                            </form>
                            <button type="button" class="admin-btn admin-btn--danger" 
                                    onclick="rejectGuide(<?= (int)$guide['id'] ?>)">✕ Отклонить</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Редактирования на модерации -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>✏️</span> Изменения на модерации
            <?php if (count($pendingEdits) > 0): ?>
                <span class="admin-badge admin-badge--warning"><?= count($pendingEdits) ?></span>
            <?php endif; ?>
        </h2>
        
        <?php if (empty($pendingEdits)): ?>
            <p style="color:#666;">Нет изменений на модерации.</p>
        <?php else: ?>
            <div class="admin-guides-list">
                <?php foreach ($pendingEdits as $edit): ?>
                    <div class="admin-guide-item">
                        <div class="admin-guide-info">
                            <div class="admin-guide-title"><?= htmlspecialchars($edit['original_title']) ?></div>
                            <div class="admin-guide-meta">
                                <span>👤 <?= htmlspecialchars($edit['nickname']) ?></span>
                                <span>📅 <?= date('d.m.Y H:i', strtotime($edit['created_at'])) ?></span>
                            </div>
                        </div>
                        <div class="admin-guide-actions">
                            <a href="/admin/guides/edit/<?= (int)$edit['id'] ?>/preview" class="admin-btn">👁 Сравнить</a>
                            <form method="post" action="/admin/guides/edit/<?= (int)$edit['id'] ?>/approve" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="admin-btn admin-btn--success">✓ Применить</button>
                            </form>
                            <button type="button" class="admin-btn admin-btn--danger" 
                                    onclick="rejectEdit(<?= (int)$edit['id'] ?>)">✕ Отклонить</button>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Запросы на удаление -->
    <div class="admin-section">
        <h2 class="admin-section-title">
            <span>🗑</span> Запросы на удаление
            <?php if (count($deleteRequests) > 0): ?>
                <span class="admin-badge admin-badge--warning"><?= count($deleteRequests) ?></span>
            <?php endif; ?>
        </h2>
        
        <?php if (empty($deleteRequests)): ?>
            <p style="color:#666;">Нет запросов на удаление.</p>
        <?php else: ?>
            <div class="admin-guides-list">
                <?php foreach ($deleteRequests as $req): ?>
                    <div class="admin-guide-item">
                        <div class="admin-guide-info">
                            <div class="admin-guide-title"><?= htmlspecialchars($req['title']) ?></div>
                            <div class="admin-guide-meta">
                                <span>👤 <?= htmlspecialchars($req['nickname']) ?></span>
                                <?php if ($req['reason']): ?>
                                    <span>💬 <?= htmlspecialchars($req['reason']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="admin-guide-actions">
                            <form method="post" action="/admin/guides/delete-request/<?= (int)$req['id'] ?>/approve" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="admin-btn admin-btn--danger" onclick="return confirm('Удалить гайд?')">🗑 Удалить</button>
                            </form>
                            <form method="post" action="/admin/guides/delete-request/<?= (int)$req['id'] ?>/reject" style="display:inline;">
                                <?= \App\Core\Csrf::field() ?>
                                <button type="submit" class="admin-btn">✕ Отклонить запрос</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- Все гайды -->
    <div class="admin-section">
        <h2 class="admin-section-title"><span>📚</span> Все гайды</h2>
        
        <?php if (empty($allGuides)): ?>
            <p style="color:#666;">Гайдов пока нет.</p>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Название</th>
                            <th>Автор</th>
                            <th>Категория</th>
                            <th>Статус</th>
                            <th>Статистика</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allGuides as $guide): ?>
                            <tr>
                                <td><?= (int)$guide['id'] ?></td>
                                <td><?= htmlspecialchars(mb_substr($guide['title'], 0, 40)) ?><?= mb_strlen($guide['title']) > 40 ? '...' : '' ?></td>
                                <td><?= htmlspecialchars($guide['nickname']) ?></td>
                                <td><?= htmlspecialchars($guide['category']) ?></td>
                                <td>
                                    <?php
                                    $statusColors = [
                                        'approved' => '#27ae60',
                                        'pending' => '#f39c12',
                                        'rejected' => '#e74c3c',
                                        'pending_edit' => '#3498db',
                                    ];
                                    $statusLabels = [
                                        'approved' => '✓ Опубликован',
                                        'pending' => '⏳ На модерации',
                                        'rejected' => '✕ Отклонён',
                                        'pending_edit' => '✏️ Редактируется',
                                    ];
                                    ?>
                                    <span style="color:<?= $statusColors[$guide['status']] ?? '#666' ?>">
                                        <?= $statusLabels[$guide['status']] ?? $guide['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    👁<?= (int)$guide['views'] ?> 
                                    👍<?= (int)$guide['likes_count'] ?> 
                                    💬<?= (int)$guide['comments_count'] ?>
                                </td>
                                <td>
                                    <div style="display:flex;gap:4px;flex-wrap:wrap;">
                                        <?php if ($guide['status'] === 'approved'): ?>
                                            <a href="/guides/<?= (int)$guide['id'] ?>" class="admin-btn" target="_blank">👁</a>
                                        <?php endif; ?>
                                        <a href="/guides/<?= (int)$guide['id'] ?>/edit" class="admin-btn">✏️</a>
                                        <form method="post" action="/admin/guides/<?= (int)$guide['id'] ?>/delete" style="display:inline;">
                                            <?= \App\Core\Csrf::field() ?>
                                            <button type="submit" class="admin-btn admin-btn--danger" onclick="return confirm('Удалить гайд?')">🗑</button>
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

<!-- Модальное окно отклонения -->
<div class="reject-modal" id="rejectModal">
    <div class="reject-modal-content">
        <h3>❌ Отклонить</h3>
        <form method="post" id="rejectForm">
            <?= \App\Core\Csrf::field() ?>
            <textarea name="reason" placeholder="Причина отклонения" class="reject-modal-textarea" required></textarea>
            <div class="reject-modal-actions">
                <button type="submit" class="admin-btn admin-btn--danger">Отклонить</button>
                <button type="button" onclick="closeRejectModal()" class="admin-btn">Отмена</button>
            </div>
        </form>
    </div>
</div>

<style>
.admin-guides-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.admin-guide-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 16px;
    background: #fdfbf7;
    border-radius: 10px;
    border: 1px solid #e8d5a3;
    flex-wrap: wrap;
    gap: 12px;
}

.admin-guide-info {
    flex: 1;
}

.admin-guide-title {
    font-weight: 600;
    color: #3b2611;
    margin-bottom: 4px;
}

.admin-guide-meta {
    display: flex;
    gap: 16px;
    font-size: 13px;
    color: #888;
    flex-wrap: wrap;
}

.admin-guide-actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.reject-modal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.7);
    z-index: 9999;
    align-items: center;
    justify-content: center;
}

.reject-modal.active {
    display: flex;
}

.reject-modal-content {
    background: #fff;
    border-radius: 16px;
    padding: 30px;
    width: 90%;
    max-width: 400px;
}

.reject-modal-content h3 {
    margin: 0 0 16px;
}

.reject-modal-textarea {
    width: 100%;
    padding: 12px;
    border: 1px solid #ddd;
    border-radius: 8px;
    min-height: 100px;
    margin-bottom: 16px;
    resize: vertical;
}

.reject-modal-actions {
    display: flex;
    gap: 10px;
}
</style>

<script>
let rejectType = '';
let rejectId = 0;

function rejectGuide(id) {
    rejectType = 'guide';
    rejectId = id;
    document.getElementById('rejectForm').action = '/admin/guides/' + id + '/reject';
    document.getElementById('rejectModal').classList.add('active');
}

function rejectEdit(id) {
    rejectType = 'edit';
    rejectId = id;
    document.getElementById('rejectForm').action = '/admin/guides/edit/' + id + '/reject';
    document.getElementById('rejectModal').classList.add('active');
}

function closeRejectModal() {
    document.getElementById('rejectModal').classList.remove('active');
}

document.getElementById('rejectModal').addEventListener('click', function(e) {
    if (e.target === this) closeRejectModal();
});
</script>
