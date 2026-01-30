<?php
/** @var array $news */
/** @var array $comments */
/** @var bool $userLiked */
/** @var array $commentLikes */

$user = $_SESSION['user'] ?? null;
$isAdmin = $user && (($user['role'] ?? '') === 'admin');
?>
<section class="news-single">
    <!-- Кнопка назад -->
    <div class="news-back">
        <a href="/news" class="news-back-link">← Все новости</a>
        
        <?php if ($isAdmin): ?>
            <div class="news-admin-actions">
                <a href="/news/<?= htmlspecialchars($news['slug']) ?>/edit" class="admin-btn admin-btn--secondary">✏️ Редактировать</a>
                <form method="post" action="/news/<?= htmlspecialchars($news['slug']) ?>/delete" style="display:inline;"
                      onsubmit="return confirm('Удалить эту новость?');">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="admin-btn admin-btn--danger">🗑 Удалить</button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <!-- Основной контент -->
    <article class="news-article">
        <?php if ($news['cover_image']): ?>
            <div class="news-article-cover">
                <img src="<?= htmlspecialchars($news['cover_image']) ?>" alt="">
            </div>
        <?php endif; ?>

        <h1 class="news-article-title"><?= htmlspecialchars($news['title']) ?></h1>
        
        <div class="news-article-meta">
            <div class="news-article-author">
                <?php if ($news['author_avatar']): ?>
                    <img src="<?= htmlspecialchars($news['author_avatar']) ?>" alt="" class="news-author-avatar">
                <?php else: ?>
                    <div class="news-author-avatar news-author-avatar--placeholder">👤</div>
                <?php endif; ?>
                <span><?= htmlspecialchars($news['author_name']) ?></span>
            </div>
            <div class="news-article-info">
                <span>📅 <?= date('d.m.Y в H:i', strtotime($news['created_at'])) ?></span>
                <span>👁 <?= (int)$news['views_count'] ?> просмотров</span>
            </div>
        </div>

        <div class="news-article-content">
            <?= $news['content'] ?>
        </div>

        <!-- Лайк -->
        <div class="news-article-actions">
            <?php if ($user): ?>
                <form method="post" action="/news/<?= htmlspecialchars($news['slug']) ?>/like" class="news-like-form">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="news-like-btn <?= $userLiked ? 'news-like-btn--active' : '' ?>">
                        <?= $userLiked ? '❤️' : '🤍' ?> 
                        <span><?= (int)$news['likes_count'] ?></span>
                    </button>
                </form>
            <?php else: ?>
                <div class="news-like-btn news-like-btn--disabled">
                    🤍 <span><?= (int)$news['likes_count'] ?></span>
                </div>
            <?php endif; ?>
        </div>
    </article>

    <!-- Комментарии -->
    <div class="news-comments" id="comments">
        <h2 class="news-comments-title">💬 Комментарии (<?= count($comments) ?>)</h2>

        <?php if ($user): ?>
            <form method="post" action="/news/<?= htmlspecialchars($news['slug']) ?>/comment" class="news-comment-form">
                <?= \App\Core\Csrf::field() ?>
                <textarea name="content" placeholder="Написать комментарий..." required class="news-comment-input"></textarea>
                <button type="submit" class="auth-button">Отправить</button>
            </form>
        <?php else: ?>
            <p class="news-comments-login">
                <a href="/login">Войдите</a>, чтобы оставить комментарий
            </p>
        <?php endif; ?>

        <?php if (empty($comments)): ?>
            <div class="news-comments-empty">
                Пока нет комментариев. Будьте первым!
            </div>
        <?php else: ?>
            <div class="news-comments-list">
                <?php foreach ($comments as $comment): ?>
                    <div class="news-comment">
                        <div class="news-comment-header">
                            <?php if ($comment['avatar_path']): ?>
                                <img src="<?= htmlspecialchars($comment['avatar_path']) ?>" alt="" class="news-comment-avatar">
                            <?php else: ?>
                                <div class="news-comment-avatar news-comment-avatar--placeholder">👤</div>
                            <?php endif; ?>
                            <div class="news-comment-info">
                                <span class="news-comment-author"><?= htmlspecialchars($comment['nickname']) ?></span>
                                <span class="news-comment-date"><?= date('d.m.Y в H:i', strtotime($comment['created_at'])) ?></span>
                            </div>
                        </div>
                        
                        <div class="news-comment-content">
                            <?= nl2br(htmlspecialchars($comment['content'])) ?>
                        </div>
                        
                        <div class="news-comment-actions">
                            <?php if ($user): ?>
                                <form method="post" action="/news/comment/<?= (int)$comment['id'] ?>/like" style="display:inline;">
                                    <?= \App\Core\Csrf::field() ?>
                                    <?php $commentLiked = in_array($comment['id'], $commentLikes); ?>
                                    <button type="submit" class="news-comment-like <?= $commentLiked ? 'news-comment-like--active' : '' ?>">
                                        <?= $commentLiked ? '❤️' : '🤍' ?> <?= (int)$comment['likes_count'] ?>
                                    </button>
                                </form>
                                
                                <?php if ($isAdmin || (int)$comment['user_id'] === (int)$user['id']): ?>
                                    <form method="post" action="/news/comment/<?= (int)$comment['id'] ?>/delete" style="display:inline;"
                                          onsubmit="return confirm('Удалить комментарий?');">
                                        <?= \App\Core\Csrf::field() ?>
                                        <button type="submit" class="news-comment-delete">🗑</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="news-comment-like news-comment-like--disabled">🤍 <?= (int)$comment['likes_count'] ?></span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
