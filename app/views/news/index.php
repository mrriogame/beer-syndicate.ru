<?php
/** @var array $news */
$user = $_SESSION['user'] ?? null;
$isAdmin = $user && (($user['role'] ?? '') === 'admin');
?>
<section class="news-page">
    <div class="news-header">
        <h1 class="page-title">📰 Новости гильдии</h1>
        <?php if ($isAdmin): ?>
            <a href="/news/create" class="admin-btn admin-btn--primary">✏️ Создать новость</a>
        <?php endif; ?>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (empty($news)): ?>
        <div class="news-empty">
            <div class="news-empty-icon">📭</div>
            <p>Пока нет новостей. Заходите позже!</p>
        </div>
    <?php else: ?>
        <div class="news-list">
            <?php foreach ($news as $item): ?>
                <article class="news-card">
                    <?php if ($item['cover_image']): ?>
                        <a href="/news/<?= htmlspecialchars($item['slug']) ?>" class="news-card-cover">
                            <img src="<?= htmlspecialchars($item['cover_image']) ?>" alt="">
                        </a>
                    <?php endif; ?>
                    
                    <div class="news-card-content">
                        <h2 class="news-card-title">
                            <a href="/news/<?= htmlspecialchars($item['slug']) ?>">
                                <?= htmlspecialchars($item['title']) ?>
                            </a>
                        </h2>
                        
                        <div class="news-card-meta">
                            <span class="news-card-author">
                                <?php if ($item['author_avatar']): ?>
                                    <img src="<?= htmlspecialchars($item['author_avatar']) ?>" alt="" class="news-card-avatar">
                                <?php endif; ?>
                                <?= htmlspecialchars($item['author_name']) ?>
                            </span>
                            <span class="news-card-date">
                                <?= date('d.m.Y в H:i', strtotime($item['created_at'])) ?>
                            </span>
                        </div>
                        
                        <p class="news-card-preview">
                            <?= htmlspecialchars($item['preview_text'] ?: mb_substr(strip_tags($item['content']), 0, 200) . '...') ?>
                        </p>
                        
                        <div class="news-card-footer">
                            <div class="news-card-stats">
                                <span class="news-stat">👁 <?= (int)$item['views_count'] ?></span>
                                <span class="news-stat">❤️ <?= (int)$item['likes_count'] ?></span>
                                <span class="news-stat">💬 <?= (int)$item['comments_count'] ?></span>
                            </div>
                            <a href="/news/<?= htmlspecialchars($item['slug']) ?>" class="news-card-link">
                                Читать далее →
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</section>
