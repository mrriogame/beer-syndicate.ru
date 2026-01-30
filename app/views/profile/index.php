<?php
/** @var array $user */
/** @var array $pinned */
/** @var array $posts */
/** @var array $commentsByPost */
/** @var bool $isOwner */

$avatar = $user['avatar_path'] ?? '';
$guildRole = $user['guild_role'] ?? '';
$beer = (int)($user['beer_liters'] ?? 0);

// Получаем курс обмена для отображения голды
$exchangeRate = 10;
try {
    $db = \App\Core\DB::getConnection();
    $stmt = $db->prepare('SELECT setting_value FROM guild_settings WHERE setting_key = "exchange_rate"');
    $stmt->execute();
    $result = $stmt->fetch(\PDO::FETCH_ASSOC);
    if ($result) $exchangeRate = (int)$result['setting_value'];
} catch (\Throwable $e) {}
$goldEquivalent = floor($beer / $exchangeRate);

// Конфиг ролей для иконок
$roleIcons = [
    'Пивной Барон' => '👑',
    'Пивозавр' => '🦖',
    'Подпивас' => '🍻',
    'Алкаш' => '🍺',
    'Пивусик' => '🍼',
    'Гость гильдии' => '🎫',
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
                <form class="profile-avatar-upload-form" method="post" action="/profile/avatar-upload" enctype="multipart/form-data">
                    <label class="profile-avatar-upload-btn">
                        📷
                        <input type="file" name="avatar" accept="image/*" style="display:none" onchange="this.form.submit()">
                    </label>
                </form>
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
    <div class="profile-info-grid">
        <div class="profile-info-card profile-info-card--beer">
            <div class="profile-info-icon">🍺</div>
            <div class="profile-info-content">
                <div class="profile-info-value"><?= number_format($beer, 0, '', ' ') ?> л</div>
                <div class="profile-info-label">Пиво</div>
                <div class="profile-info-sub">≈ <?= number_format($goldEquivalent, 0, '', ' ') ?> 💰</div>
            </div>
        </div>
        
        <div class="profile-info-card profile-info-card--email">
            <div class="profile-info-icon">📧</div>
            <div class="profile-info-content">
                <div class="profile-info-value profile-info-value--small"><?= htmlspecialchars($user['email']) ?></div>
                <div class="profile-info-label">Email</div>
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
            <a href="/achievements" class="profile-info-link">Все →</a>
        </div>
    </div>

    <?php
    // Проверяем активный займ
    $activeLoan = null;
    try {
        $db = \App\Core\DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM loans WHERE user_id = ? AND status = 'approved' LIMIT 1");
        $stmt->execute([$user['id']]);
        $activeLoan = $stmt->fetch(\PDO::FETCH_ASSOC);
    } catch (\Throwable $e) {}
    ?>
    
    <?php if ($activeLoan): ?>
    <div class="profile-loan-alert">
        <div class="profile-loan-alert-header">
            <span class="profile-loan-alert-icon">⚠️</span>
            <span class="profile-loan-alert-title">У вас есть долг перед гильдией</span>
        </div>
        <div class="profile-loan-alert-body">
            <div class="profile-loan-alert-row">
                <span>Сумма:</span>
                <strong><?= number_format($activeLoan['amount'], 0, '', ' ') ?> голды</strong>
            </div>
            <div class="profile-loan-alert-row">
                <span>Вернуть до:</span>
                <strong class="<?= strtotime($activeLoan['return_date']) < time() ? 'profile-loan-overdue' : '' ?>">
                    <?= date('d.m.Y', strtotime($activeLoan['return_date'])) ?>
                    <?php if (strtotime($activeLoan['return_date']) < time()): ?>
                        <span class="profile-loan-overdue-badge">Просрочен!</span>
                    <?php endif; ?>
                </strong>
            </div>
        </div>
        <a href="/bank" class="profile-loan-alert-link">Подробнее в банке →</a>
    </div>
    
    <style>
    .profile-loan-alert {
        background: linear-gradient(135deg, rgba(231,76,60,0.15), rgba(231,76,60,0.05));
        border: 2px solid #e74c3c;
        border-radius: 16px;
        padding: 20px;
        margin-bottom: 24px;
    }
    .profile-loan-alert-header {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 16px;
    }
    .profile-loan-alert-icon {
        font-size: 24px;
    }
    .profile-loan-alert-title {
        font-size: 18px;
        font-weight: 600;
        color: #e74c3c;
    }
    .profile-loan-alert-body {
        background: rgba(0,0,0,0.1);
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 12px;
    }
    .profile-loan-alert-row {
        display: flex;
        justify-content: space-between;
        padding: 6px 0;
    }
    .profile-loan-alert-row span {
        color: var(--text-secondary);
    }
    .profile-loan-alert-row strong {
        color: var(--text-primary);
    }
    .profile-loan-overdue {
        color: #e74c3c !important;
    }
    .profile-loan-overdue-badge {
        background: #e74c3c;
        color: #fff;
        padding: 2px 8px;
        border-radius: 10px;
        font-size: 11px;
        margin-left: 8px;
    }
    .profile-loan-alert-link {
        color: #e74c3c;
        font-weight: 500;
    }
    </style>
    <?php endif; ?>

    <!-- Кнопка игры -->
    <style>
    .profile-game-section {
        margin: 0 0 30px 0;
    }
    
    .profile-game-card {
        display: flex;
        align-items: center;
        gap: 20px;
        padding: 25px 30px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 20px;
        text-decoration: none;
        color: white;
        transition: all 0.3s ease;
        box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
    }
    
    .profile-game-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(102, 126, 234, 0.5);
    }
    
    .profile-game-icon {
        font-size: 64px;
        flex-shrink: 0;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .profile-game-content {
        flex: 1;
    }
    
    .profile-game-title {
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }
    
    .profile-game-description {
        font-size: 15px;
        opacity: 0.9;
        line-height: 1.5;
    }
    
    .profile-game-arrow {
        font-size: 32px;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }
    
    .profile-game-card:hover .profile-game-arrow {
        transform: translateX(10px);
    }
    
    @media (max-width: 768px) {
        .profile-game-card {
            flex-direction: column;
            text-align: center;
            padding: 20px;
        }
        
        .profile-game-icon {
            font-size: 48px;
        }
        
        .profile-game-title {
            font-size: 20px;
        }
        
        .profile-game-description {
            font-size: 14px;
        }
        
        .profile-game-arrow {
            display: none;
        }
    }
    </style>
    
    <div class="profile-game-section">
        <a href="/game" class="profile-game-card">
            <div class="profile-game-icon">🎮</div>
            <div class="profile-game-content">
                <div class="profile-game-title">Мини-игра "Тамагочи RPG" <span style="opacity:0.7;font-size:14px;font-weight:400;">• Пре-альфа v0.1</span></div>
                <div class="profile-game-description">
                    Создай своего персонажа, исследуй подземелья и прокачивай снаряжение!
                </div>
            </div>
            <div class="profile-game-arrow">→</div>
        </a>
    </div>


    <!-- Стена -->
    <div class="profile-section">
        <div class="profile-section-header">
            <h2 class="profile-section-title">📝 Стена</h2>
            <button type="button" class="profile-create-post-btn" onclick="openPostModal()">
                ✏️ Создать пост
            </button>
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
                        $isPostOwner = $postOwnerId === (int)$user['id'];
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
                            <?php if ($isPostOwner): ?>
                                <div class="wall-post-actions-menu">
                                    <button type="button" class="wall-post-menu-btn" onclick="togglePostMenu(this)">⋮</button>
                                    <div class="wall-post-menu">
                                        <a href="/wall/<?= (int)$post['id'] ?>/edit" class="wall-post-menu-item">✏️ Редактировать</a>
                                        <form action="/wall/<?= (int)$post['id'] ?>/delete" method="post" 
                                              onsubmit="return confirm('Удалить этот пост?');">
                                            <?= \App\Core\Csrf::field() ?>
                                            <button type="submit" class="wall-post-menu-item wall-post-menu-item--danger">🗑 Удалить</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endif; ?>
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
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <!-- Магазин -->
    <div class="profile-section">
        <div class="profile-section-header">
            <h2 class="profile-section-title">🛒 Магазин</h2>
        </div>
        <div class="profile-shop-grid">
            <a href="/shop" class="profile-shop-btn">🏪 Открыть</a>
            <a href="/shop/add" class="profile-shop-btn">➕ Добавить</a>
            <a href="/shop/my-items" class="profile-shop-btn">📦 Мои</a>
            <a href="/shop/my-sales" class="profile-shop-btn">💰 Продано</a>
            <a href="/shop/my-purchases" class="profile-shop-btn">🛍 Куплено</a>
        </div>
    </div>
</section>

<!-- Модальное окно создания поста -->
<div class="post-modal" id="postModal">
    <div class="post-modal-overlay" onclick="closePostModal()"></div>
    <div class="post-modal-content">
        <div class="post-modal-header">
            <h3>✏️ Новый пост</h3>
            <button type="button" class="post-modal-close" onclick="closePostModal()">✕</button>
        </div>
        <form id="wall_form" action="/wall/add" method="post">
            <?= \App\Core\Csrf::field() ?>
            <div class="post-modal-body">
                <div class="post-modal-toolbar">
                    <button type="button" onclick="postFormat('bold')"><b>B</b></button>
                    <button type="button" onclick="postFormat('italic')"><i>I</i></button>
                    <button type="button" onclick="postFormat('underline')"><u>U</u></button>
                    <button type="button" onclick="postFormat('strikeThrough')"><s>S</s></button>
                    <button type="button" onclick="postInsertLink()">🔗</button>
                </div>
                <div id="post_editor" class="post-modal-editor" contenteditable="true"></div>
                <textarea id="post_text" name="text" hidden></textarea>
            </div>
            <div class="post-modal-footer">
                <span class="post-modal-hint">Стоимость: 1 🍺</span>
                <button type="submit" class="post-modal-submit">Опубликовать</button>
            </div>
        </form>
    </div>
</div>

<script>
function openPostModal() {
    document.getElementById('postModal').classList.add('active');
    document.body.style.overflow = 'hidden';
    setTimeout(() => document.getElementById('post_editor').focus(), 100);
}

function closePostModal() {
    document.getElementById('postModal').classList.remove('active');
    document.body.style.overflow = '';
}

function postFormat(command) {
    document.execCommand(command, false, null);
    document.getElementById('post_editor').focus();
}

function postInsertLink() {
    const url = prompt('Введите ссылку (https://...)');
    if (url) {
        document.execCommand('createLink', false, url);
    }
}

document.getElementById('wall_form')?.addEventListener('submit', function() {
    document.getElementById('post_text').value = document.getElementById('post_editor').innerHTML.trim();
});

function togglePostMenu(btn) {
    const menu = btn.nextElementSibling;
    menu.classList.toggle('active');
    document.addEventListener('click', function closeMenu(e) {
        if (!btn.contains(e.target) && !menu.contains(e.target)) {
            menu.classList.remove('active');
            document.removeEventListener('click', closeMenu);
        }
    });
}

function toggleComments(btn) {
    const comments = btn.closest('.wall-post-card').querySelector('.wall-post-comments');
    comments.classList.toggle('wall-post-comments--visible');
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closePostModal();
});
</script>
