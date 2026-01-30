<?php
/** @var array $guide */
?>
<section class="admin-preview-page">
    <div class="admin-preview-header">
        <h1>👁 Предпросмотр гайда</h1>
        <div class="admin-preview-actions">
            <form method="post" action="/admin/guides/<?= (int)$guide['id'] ?>/approve" style="display:inline;">
                <?= \App\Core\Csrf::field() ?>
                <button type="submit" class="admin-btn admin-btn--success">✓ Одобрить и опубликовать</button>
            </form>
            <a href="/admin/guides" class="admin-btn">← Назад</a>
        </div>
    </div>

    <div class="admin-preview-info">
        <div class="admin-preview-info-item">
            <span>👤 Автор:</span>
            <strong><?= htmlspecialchars($guide['nickname']) ?></strong>
        </div>
        <div class="admin-preview-info-item">
            <span>📁 Категория:</span>
            <strong><?= htmlspecialchars($guide['category']) ?></strong>
        </div>
        <div class="admin-preview-info-item">
            <span>📅 Дата:</span>
            <strong><?= date('d.m.Y H:i', strtotime($guide['created_at'])) ?></strong>
        </div>
    </div>

    <div class="admin-preview-content">
        <?php if ($guide['cover_path']): ?>
            <div class="admin-preview-cover">
                <img src="<?= htmlspecialchars($guide['cover_path']) ?>" alt="Обложка">
            </div>
        <?php endif; ?>
        
        <h2 class="admin-preview-title"><?= htmlspecialchars($guide['title']) ?></h2>
        
        <?php if ($guide['description']): ?>
            <div class="admin-preview-desc"><?= htmlspecialchars($guide['description']) ?></div>
        <?php endif; ?>
        
        <div class="admin-preview-body">
            <?= $guide['content'] ?>
        </div>
    </div>

    <div class="admin-preview-footer">
        <form method="post" action="/admin/guides/<?= (int)$guide['id'] ?>/approve" style="display:inline;">
            <?= \App\Core\Csrf::field() ?>
            <button type="submit" class="admin-btn admin-btn--success">✓ Одобрить и опубликовать</button>
        </form>
        
        <form method="post" action="/admin/guides/<?= (int)$guide['id'] ?>/reject" style="display:inline;" id="rejectForm">
            <?= \App\Core\Csrf::field() ?>
            <input type="text" name="reason" placeholder="Причина отклонения" class="admin-input" style="width:300px;">
            <button type="submit" class="admin-btn admin-btn--danger">✕ Отклонить</button>
        </form>
    </div>
</section>

<style>
.admin-preview-page {
    max-width: 1000px;
    margin: 0 auto;
}

.admin-preview-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 16px;
}

.admin-preview-header h1 {
    margin: 0;
    font-size: 24px;
}

.admin-preview-actions {
    display: flex;
    gap: 12px;
}

.admin-preview-info {
    display: flex;
    gap: 24px;
    padding: 16px 20px;
    background: #f8f4e8;
    border-radius: 12px;
    margin-bottom: 24px;
    flex-wrap: wrap;
}

.admin-preview-info-item {
    font-size: 14px;
}

.admin-preview-info-item span {
    color: #888;
}

.admin-preview-content {
    background: #fff;
    border-radius: 16px;
    border: 1px solid #e8d5a3;
    overflow: hidden;
}

.admin-preview-cover img {
    width: 100%;
    max-height: 300px;
    object-fit: cover;
}

.admin-preview-title {
    font-size: 28px;
    color: #3b2611;
    padding: 24px 24px 0;
    margin: 0;
}

.admin-preview-desc {
    padding: 12px 24px;
    color: #666;
    font-size: 16px;
    border-bottom: 1px solid #e8d5a3;
}

.admin-preview-body {
    padding: 24px;
    line-height: 1.7;
}

.admin-preview-body img {
    max-width: 100%;
    border-radius: 8px;
}

.admin-preview-footer {
    display: flex;
    gap: 12px;
    margin-top: 24px;
    padding: 20px;
    background: #f8f4e8;
    border-radius: 12px;
    flex-wrap: wrap;
    align-items: center;
}

.admin-input {
    padding: 10px 14px;
    border: 1px solid #d4b477;
    border-radius: 8px;
    font-size: 14px;
}
</style>
