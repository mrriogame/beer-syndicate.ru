<?php
/** @var array $user */
/** @var array $pinned */
/** @var array $posts */
/** @var array $commentsByPost */
/** @var bool $isOwner */

$avatar = $user['avatar_path'] ?? '';
$guildRole = $user['guild_role'] ?? '';
$beer = (int)($user['beer_liters'] ?? 0);

// Конфиг ролей для иконок
$roleIcons = [
    'Пивной Барон' => '👑',
    'Пивозавр' => '🦖',
    'Подпивас' => '🍻',
    'Алкаш' => '🍺',
    'Пивусик' => '🍼',
    'Гость гильдии' => '🎫',
    'Тестер' => '🔧',
];
$roleIcon = '🎮';
foreach ($roleIcons as $roleName => $icon) {
    if (stripos($guildRole, $roleName) !== false) {
        $roleIcon = $icon;
        break;
    }
}
?>

<section class="profile-page-new">
    <!-- Шапка профиля -->
    <div class="profile-hero">
        <div class="profile-hero-bg"></div>
        <div class="profile-hero-content">
            <div class="profile-avatar-wrapper">
                <div class="profile-avatar-large">
                    <?php if ($avatar): ?>
                        <img src="<?= htmlspecialchars($avatar) ?>" alt="Аватар">
                    <?php else: ?>
                        <div class="profile-avatar-placeholder-large">👤</div>
                    <?php endif; ?>
                </div>
                <!-- Без кнопки загрузки для чужого профиля -->
            </div>
            
            <div class="profile-hero-info">
                <h1 class="profile-hero-name"><?= htmlspecialchars($user['nickname'] ?: $user['ingame_nick']) ?></h1>
                <?php if ($guildRole): ?>
                    <div class="profile-hero-role">
                        <span class="profile-role-icon"><?= $roleIcon ?></span>
                        <span><?= htmlspecialchars($guildRole) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Инфо-карточки -->
    <div class="profile-info-grid profile-info-grid--public">
        <div class="profile-info-card profile-info-card--beer">
            <div class="profile-info-icon">🍺</div>
            <div class="profile-info-content">
                <div class="profile-info-value"><?= number_format($beer, 0, '', ' ') ?> л</div>
                <div class="profile-info-label">Пиво</div>
            </div>
        </div>
        
        <div class="profile-info-card profile-info-card--achievements">
            <div class="profile-info-icon">🏆</div>
            <div class="profile-info-content">
                <div class="profile-achievements-list">
                    <?php if (empty($pinned)): ?>
                        <span class="profile-achievements-empty">Нет закреплённых</span>
                    <?php else: ?>
                        <?php foreach ($pinned as $ach): ?>
                            <div class="ach-badge ach-badge--<?= htmlspecialchars($ach['quality'] ?? 'common') ?>"
                                 data-ach-name="<?= htmlspecialchars($ach['name'] ?? '') ?>"
                                 data-ach-desc="<?= htmlspecialchars($ach['description'] ?? '') ?>"
                                 data-ach-icon="<?= htmlspecialchars($ach['icon_path'] ?? '') ?>"
                                 data-ach-quality="<?= htmlspecialchars($ach['quality'] ?? 'common') ?>">
                                <img src="<?= htmlspecialchars($ach['icon_path'] ?? '') ?>" alt="<?= htmlspecialchars($ach['name'] ?? '') ?>">
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <div class="profile-info-label">Достижения</div>
            </div>
        </div>
    </div>

    <!-- Стена -->
    <div class="profile-section">
        <div class="profile-section-header">
            <h2 class="profile-section-title">📝 Стена</h2>
        </div>
        
        <div class="profile-wall">
            <?php if (empty($posts)): ?>
                <div class="profile-wall-empty">
                    <div class="profile-wall-empty-icon">📭</div>
                    <p>На стене пока нет записей</p>
                </div>
            <?php else: ?>
                <?php foreach ($posts as $post): ?>
                    <?php
                        $postOwnerId = (int)$post['user_id'];
                        $currentUserId = !empty($_SESSION['user']) ? (int)$_SESSION['user']['id'] : null;
                        $canLike = !empty($currentUserId) && $currentUserId !== $postOwnerId;
                    ?>
                    <div class="wall-post-card">
                        <div class="wall-post-header">
                            <div class="wall-post-author">
                                <?php if ($avatar): ?>
                                    <img src="<?= htmlspecialchars($avatar) ?>" alt="" class="wall-post-avatar">
                                <?php else: ?>
                                    <div class="wall-post-avatar wall-post-avatar--placeholder">👤</div>
                                <?php endif; ?>
                                <div class="wall-post-author-info">
                                    <span class="wall-post-author-name"><?= htmlspecialchars($post['author_nick']) ?></span>
                                    <span class="wall-post-date"><?= date('d.m.Y в H:i', strtotime($post['created_at'])) ?></span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="wall-post-content">
                            <?= \App\Core\HtmlSanitizer::sanitize($post['text']) ?>
                        </div>
                        
                        <div class="wall-post-footer">
                            <div class="wall-post-stats">
                                <?php if (!empty($_SESSION['user'])): ?>
                                    <?php if ($canLike): ?>
                                        <form action="/wall/<?= (int)$post['id'] ?>/like" method="post" style="display:inline;">
                                            <?= \App\Core\Csrf::field() ?>
                                            <button type="submit" class="wall-post-like-btn">
                                                ❤️ <?= (int)$post['likes_count'] ?>
                                            </button>
                                        </form>
                                    <?php else: ?>
                                        <span class="wall-post-like-btn wall-post-like-btn--disabled">
                                            🤍 <?= (int)$post['likes_count'] ?>
                                        </span>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="wall-post-like-btn wall-post-like-btn--disabled">
                                        🤍 <?= (int)$post['likes_count'] ?>
                                    </span>
                                <?php endif; ?>
                                
                                <button type="button" class="wall-post-comment-btn" onclick="toggleComments(this)">
                                    💬 <?= (int)$post['comments_count'] ?>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Комментарии -->
                        <div class="wall-post-comments">
                            <?php if (!empty($commentsByPost[$post['id']])): ?>
                                <?php foreach ($commentsByPost[$post['id']] as $comment): ?>
                                    <div class="wall-comment">
                                        <?php if (!empty($comment['avatar_path'])): ?>
                                            <img src="<?= htmlspecialchars($comment['avatar_path']) ?>" alt="" class="wall-comment-avatar">
                                        <?php else: ?>
                                            <div class="wall-comment-avatar">👤</div>
                                        <?php endif; ?>
                                        <div class="wall-comment-body">
                                            <div class="wall-comment-header">
                                                <span class="wall-comment-author"><?= htmlspecialchars($comment['author_nick']) ?></span>
                                                <span class="wall-comment-date"><?= date('d.m в H:i', strtotime($comment['created_at'])) ?></span>
                                            </div>
                                            <div class="wall-comment-text">
                                                <?= nl2br(htmlspecialchars($comment['text'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            
                            <?php if (!empty($_SESSION['user'])): ?>
                                <form action="/wall/<?= (int)$post['id'] ?>" method="post" class="wall-comment-form">
                                    <?= \App\Core\Csrf::field() ?>
                                    <input type="text" name="text" placeholder="Написать комментарий..." class="wall-comment-input">
                                    <button type="submit" class="wall-comment-submit">➤</button>
                                </form>
                            <?php else: ?>
                                <p class="wall-comment-login-hint">Войдите, чтобы комментировать</p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
function toggleComments(btn) {
    const comments = btn.closest('.wall-post-card').querySelector('.wall-post-comments');
    comments.classList.toggle('wall-post-comments--visible');
}
</script>
