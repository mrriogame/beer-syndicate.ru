<?php
/** @var array $guides */
/** @var array $pendingEdits */

$statusLabels = [
    'draft' => ['label' => 'Черновик', 'class' => 'draft'],
    'pending' => ['label' => 'На модерации', 'class' => 'pending'],
    'approved' => ['label' => 'Опубликован', 'class' => 'approved'],
    'rejected' => ['label' => 'Отклонён', 'class' => 'rejected'],
    'pending_edit' => ['label' => 'Изменения на модерации', 'class' => 'pending'],
];
?>
<section class="my-guides-page">
    <div class="my-guides-header">
        <h1>📝 Мои гайды</h1>
        <a href="/guides/create" class="my-guides-create-btn">✏️ Написать гайд</a>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <?php if (empty($guides)): ?>
        <div class="my-guides-empty">
            <div class="my-guides-empty-icon">📭</div>
            <p>У вас пока нет гайдов</p>
            <a href="/guides/create" class="my-guides-empty-btn">Написать первый гайд</a>
        </div>
    <?php else: ?>
        <div class="my-guides-list">
            <?php foreach ($guides as $guide): ?>
                <?php 
                $status = $statusLabels[$guide['status']] ?? ['label' => $guide['status'], 'class' => ''];
                ?>
                <div class="my-guide-card">
                    <div class="my-guide-card-main">
                        <?php if ($guide['cover_path']): ?>
                            <div class="my-guide-card-cover" style="background-image: url('<?= htmlspecialchars($guide['cover_path']) ?>')"></div>
                        <?php endif; ?>
                        
                        <div class="my-guide-card-info">
                            <div class="my-guide-card-status my-guide-status--<?= $status['class'] ?>">
                                <?= $status['label'] ?>
                            </div>
                            
                            <h2 class="my-guide-card-title"><?= htmlspecialchars($guide['title']) ?></h2>
                            
                            <div class="my-guide-card-meta">
                                <span class="my-guide-card-category">📁 <?= htmlspecialchars($guide['category']) ?></span>
                                <span class="my-guide-card-date">📅 <?= date('d.m.Y', strtotime($guide['created_at'])) ?></span>
                            </div>
                            
                            <?php if ($guide['status'] === 'approved'): ?>
                                <div class="my-guide-card-stats">
                                    <span>👁 <?= (int)$guide['views'] ?></span>
                                    <span>👍 <?= (int)$guide['likes_count'] ?></span>
                                    <span>👎 <?= (int)$guide['dislikes_count'] ?></span>
                                    <span>💬 <?= (int)$guide['comments_count'] ?></span>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($guide['status'] === 'rejected' && $guide['reject_reason']): ?>
                                <div class="my-guide-card-reject">
                                    <strong>❌ Причина отклонения:</strong>
                                    <?= htmlspecialchars($guide['reject_reason']) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="my-guide-card-actions">
                        <?php if ($guide['status'] === 'approved'): ?>
                            <a href="/guides/<?= (int)$guide['id'] ?>" class="my-guide-btn my-guide-btn--view">👁 Просмотр</a>
                        <?php endif; ?>
                        
                        <?php if (in_array($guide['status'], ['approved', 'rejected', 'draft'])): ?>
                            <a href="/guides/<?= (int)$guide['id'] ?>/edit" class="my-guide-btn my-guide-btn--edit">✏️ Редактировать</a>
                        <?php endif; ?>
                        
                        <?php if ($guide['status'] === 'approved'): ?>
                            <button type="button" class="my-guide-btn my-guide-btn--delete" 
                                    onclick="requestDelete(<?= (int)$guide['id'] ?>)">🗑 Запросить удаление</button>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    
    <div class="my-guides-back">
        <a href="/guides">← К списку гайдов</a>
    </div>
</section>

<!-- Модальное окно запроса на удаление -->
<div class="delete-modal" id="deleteModal">
    <div class="delete-modal-content">
        <h3>🗑 Запрос на удаление гайда</h3>
        <p>Гайд будет удалён после одобрения администратором.</p>
        <form method="post" id="deleteForm">
            <?= \App\Core\Csrf::field() ?>
            <textarea name="reason" placeholder="Причина удаления (опционально)" class="delete-modal-textarea"></textarea>
            <div class="delete-modal-actions">
                <button type="submit" class="my-guide-btn my-guide-btn--delete">Отправить запрос</button>
                <button type="button" onclick="closeDeleteModal()" class="my-guide-btn">Отмена</button>
            </div>
        </form>
    </div>
</div>

<script>
function requestDelete(guideId) {
    document.getElementById('deleteForm').action = '/guides/' + guideId + '/delete-request';
    document.getElementById('deleteModal').classList.add('active');
}

function closeDeleteModal() {
    document.getElementById('deleteModal').classList.remove('active');
}

document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) closeDeleteModal();
});
</script>
