<?php
/** @var array $edit */
?>
<section class="admin-preview-page">
    <div class="admin-preview-header">
        <h1>✏️ Сравнение изменений</h1>
        <div class="admin-preview-actions">
            <form method="post" action="/admin/guides/edit/<?= (int)$edit['id'] ?>/approve" style="display:inline;">
                <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="admin-btn admin-btn--success">✓ Применить изменения</button>
            </form>
            <a href="/admin/guides" class="admin-btn">← Назад</a>
        </div>
    </div>

    <div class="admin-preview-info">
        <div class="admin-preview-info-item">
            <span>👤 Автор изменений:</span>
            <strong><?= htmlspecialchars($edit['nickname']) ?></strong>
        </div>
        <div class="admin-preview-info-item">
            <span>📅 Дата:</span>
            <strong><?= date('d.m.Y H:i', strtotime($edit['created_at'])) ?></strong>
        </div>
    </div>

    <div class="admin-diff-container">
        <div class="admin-diff-column">
            <h3>📄 Оригинал</h3>
            <div class="admin-diff-item">
                <label>Название:</label>
                <div><?= htmlspecialchars($edit['original_title']) ?></div>
            </div>
            <div class="admin-diff-item">
                <label>Категория:</label>
                <div><?= htmlspecialchars($edit['original_category']) ?></div>
            </div>
            <div class="admin-diff-item">
                <label>Описание:</label>
                <div><?= htmlspecialchars($edit['original_description'] ?: '—') ?></div>
            </div>
            <div class="admin-diff-item admin-diff-item--content">
                <label>Контент:</label>
                <div class="admin-diff-content"><?= $edit['original_content'] ?></div>
            </div>
        </div>
        
        <div class="admin-diff-column admin-diff-column--new">
            <h3>✨ Новая версия</h3>
            <div class="admin-diff-item <?= $edit['title'] !== $edit['original_title'] ? 'admin-diff-changed' : '' ?>">
                <label>Название:</label>
                <div><?= htmlspecialchars($edit['title']) ?></div>
            </div>
            <div class="admin-diff-item <?= $edit['category'] !== $edit['original_category'] ? 'admin-diff-changed' : '' ?>">
                <label>Категория:</label>
                <div><?= htmlspecialchars($edit['category']) ?></div>
            </div>
            <div class="admin-diff-item <?= $edit['description'] !== $edit['original_description'] ? 'admin-diff-changed' : '' ?>">
                <label>Описание:</label>
                <div><?= htmlspecialchars($edit['description'] ?: '—') ?></div>
            </div>
            <div class="admin-diff-item admin-diff-item--content <?= $edit['content'] !== $edit['original_content'] ? 'admin-diff-changed' : '' ?>">
                <label>Контент:</label>
                <div class="admin-diff-content"><?= $edit['content'] ?></div>
            </div>
        </div>
    </div>

    <div class="admin-preview-footer">
        <form method="post" action="/admin/guides/edit/<?= (int)$edit['id'] ?>/approve" style="display:inline;">
            <?= \App\Core\Csrf::field() ?>
            <button type="submit" class="admin-btn admin-btn--success">✓ Применить изменения</button>
        </form>
        
        <form method="post" action="/admin/guides/edit/<?= (int)$edit['id'] ?>/reject" style="display:inline;">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="reason" placeholder="Причина отклонения" class="admin-input" style="width:300px;">
            <button type="submit" class="admin-btn admin-btn--danger">✕ Отклонить</button>
        </form>
    </div>
</section>

<style>
.admin-diff-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

.admin-diff-column {
    background: #fff;
    border-radius: 12px;
    border: 1px solid #e8d5a3;
    padding: 20px;
}

.admin-diff-column h3 {
    margin: 0 0 16px;
    font-size: 18px;
    color: #3b2611;
}

.admin-diff-column--new {
    background: #f0fff0;
    border-color: #27ae60;
}

.admin-diff-item {
    margin-bottom: 16px;
    padding: 12px;
    background: #f8f4e8;
    border-radius: 8px;
}

.admin-diff-item label {
    display: block;
    font-size: 12px;
    color: #888;
    margin-bottom: 4px;
    text-transform: uppercase;
}

.admin-diff-changed {
    background: #fff3cd;
    border: 2px solid #f39c12;
}

.admin-diff-item--content {
    max-height: 400px;
    overflow-y: auto;
}

.admin-diff-content {
    font-size: 14px;
    line-height: 1.6;
}

.admin-diff-content img {
    max-width: 100%;
}

@media (max-width: 800px) {
    .admin-diff-container {
        grid-template-columns: 1fr;
    }
}
</style>
