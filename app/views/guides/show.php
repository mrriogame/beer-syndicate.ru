<?php
/** @var array $guide */
/** @var array $comments */
/** @var string|null $userVote */

$user = $_SESSION['user'] ?? null;
$isAuthor = $user && (int)$user['id'] === (int)$guide['author_user_id'];
?>
<section class="guide-view">
    <!-- Шапка гайда -->
    <div class="guide-header">
        <?php if ($guide['cover_path']): ?>
            <div class="guide-header-cover" style="background-image: url('<?= htmlspecialchars($guide['cover_path']) ?>')"></div>
        <?php endif; ?>
        
        <div class="guide-header-content">
            <div class="guide-header-category"><?= htmlspecialchars($guide['category']) ?></div>
            <h1 class="guide-header-title"><?= htmlspecialchars($guide['title']) ?></h1>
            
            <div class="guide-header-meta">
                <a href="/profile/<?= (int)$guide['author_user_id'] ?>" class="guide-author">
                    <?php if ($guide['avatar_path']): ?>
                        <img src="<?= htmlspecialchars($guide['avatar_path']) ?>" alt="" class="guide-author-avatar">
                    <?php endif; ?>
                    <span><?= htmlspecialchars($guide['nickname']) ?></span>
                </a>
                
                <span class="guide-header-date">
                    📅 <?= date('d.m.Y', strtotime($guide['published_at'])) ?>
                </span>
                
                <span class="guide-header-views">
                    👁 <?= (int)$guide['views'] ?> просмотров
                </span>
            </div>
            
            <?php if ($guide['description']): ?>
                <div class="guide-header-desc"><?= htmlspecialchars($guide['description']) ?></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Контент гайда -->
    <div class="guide-content">
        <article class="guide-article">
            <?= $guide['content'] ?>
        </article>
    </div>

    <!-- Голосование и действия -->
    <div class="guide-actions">
        <div class="guide-votes">
            <?php if ($user && !$isAuthor): ?>
                <form method="post" action="/guides/<?= (int)$guide['id'] ?>/vote" class="guide-vote-form">
                    <?= \App\Core\Csrf::field() ?>
                    <input type="hidden" name="vote" value="like">
                    <button type="submit" class="guide-vote-btn guide-vote-btn--like <?= $userVote === 'like' ? 'active' : '' ?>">
                        👍 <?= (int)$guide['likes_count'] ?>
                    </button>
                </form>
                <form method="post" action="/guides/<?= (int)$guide['id'] ?>/vote" class="guide-vote-form">
                    <?= \App\Core\Csrf::field() ?>
                    <input type="hidden" name="vote" value="dislike">
                    <button type="submit" class="guide-vote-btn guide-vote-btn--dislike <?= $userVote === 'dislike' ? 'active' : '' ?>">
                        👎 <?= (int)$guide['dislikes_count'] ?>
                    </button>
                </form>
            <?php else: ?>
                <span class="guide-vote-btn guide-vote-btn--like">👍 <?= (int)$guide['likes_count'] ?></span>
                <span class="guide-vote-btn guide-vote-btn--dislike">👎 <?= (int)$guide['dislikes_count'] ?></span>
            <?php endif; ?>
        </div>
        
        <div class="guide-action-btns">
            <?php if ($isAuthor): ?>
                <a href="/guides/<?= (int)$guide['id'] ?>/edit" class="guide-action-btn">✏️ Редактировать</a>
            <?php endif; ?>
            <a href="/guides" class="guide-action-btn">← К списку гайдов</a>
        </div>
    </div>

    <!-- Комментарии -->
    <div class="guide-comments" id="comments">
        <h2 class="guide-comments-title">💬 Комментарии (<?= count($comments) ?>)</h2>
        
        <?php if ($user): ?>
            <form method="post" action="/guides/<?= (int)$guide['id'] ?>/comment" class="guide-comment-form">
                <?= \App\Core\Csrf::field() ?>
                <textarea name="comment" placeholder="Написать комментарий..." class="guide-comment-input" required></textarea>
                <button type="submit" class="guide-comment-btn">Отправить</button>
            </form>
        <?php else: ?>
            <p class="guide-comment-login">
                <a href="/login">Войдите</a>, чтобы оставить комментарий
            </p>
        <?php endif; ?>
        
        <div class="guide-comments-list">
            <?php if (empty($comments)): ?>
                <p class="guide-comments-empty">Пока нет комментариев</p>
            <?php else: ?>
                <?php foreach ($comments as $comment): ?>
                    <div class="guide-comment">
                        <a href="/profile/<?= (int)$comment['user_id'] ?>" class="guide-comment-author">
                            <?php if ($comment['avatar_path']): ?>
                                <img src="<?= htmlspecialchars($comment['avatar_path']) ?>" alt="" class="guide-comment-avatar">
                            <?php else: ?>
                                <div class="guide-comment-avatar-empty">👤</div>
                            <?php endif; ?>
                            <span><?= htmlspecialchars($comment['nickname']) ?></span>
                        </a>
                        <div class="guide-comment-content"><?= nl2br(htmlspecialchars($comment['content'])) ?></div>
                        <div class="guide-comment-date"><?= date('d.m.Y H:i', strtotime($comment['created_at'])) ?></div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
/* Оглавление - автоматические якоря */
.guide-article h2,
.guide-article h3 {
    scroll-margin-top: 80px;
}

/* Улучшенные изображения в гайдах */
.guide-article img {
    max-width: 100%;
    height: auto;
    border-radius: 8px;
    cursor: pointer;
    transition: transform 0.3s ease;
}

.guide-article img:hover {
    transform: scale(1.02);
}

.guide-article .img-row {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    justify-content: center;
    margin: 20px 0;
}

.guide-article .img-row img {
    flex: 1 1 200px;
    max-width: 300px;
    object-fit: cover;
}

/* Изображение с подписью */
.guide-article figure {
    margin: 20px 0;
    text-align: center;
}

.guide-article figure figcaption {
    font-size: 14px;
    color: #888;
    margin-top: 8px;
}

/* Lightbox для увеличения */
.guide-lightbox {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: rgba(0,0,0,0.9);
    display: flex;
    align-items: center;
    justify-content: center;
    z-index: 9999;
    cursor: pointer;
}

.guide-lightbox img {
    max-width: 90%;
    max-height: 90%;
    border-radius: 8px;
}

.guide-lightbox-caption {
    position: absolute;
    bottom: 20px;
    color: #fff;
    font-size: 16px;
    text-align: center;
    width: 100%;
}
</style>

<script>
// Lightbox для изображений
document.querySelectorAll('.guide-article img').forEach(img => {
    img.addEventListener('click', function() {
        const lightbox = document.createElement('div');
        lightbox.className = 'guide-lightbox';
        
        const fullImg = document.createElement('img');
        fullImg.src = this.src;
        lightbox.appendChild(fullImg);
        
        if (this.alt) {
            const caption = document.createElement('div');
            caption.className = 'guide-lightbox-caption';
            caption.textContent = this.alt;
            lightbox.appendChild(caption);
        }
        
        lightbox.addEventListener('click', () => lightbox.remove());
        document.body.appendChild(lightbox);
    });
});

// Плавная прокрутка к якорям (для оглавления)
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            e.preventDefault();
            target.scrollIntoView({ behavior: 'smooth' });
        }
    });
});
</script>
