<?php
/** @var array $guides */
/** @var array $categories */
/** @var array $authors */
/** @var string $search */
/** @var int $selectedAuthor */
/** @var string $selectedCategory */

$user = $_SESSION['user'] ?? null;
?>
<section class="guides-page">
    <!-- Hero -->
    <div class="guides-hero">
        <div class="guides-hero-icon">📚</div>
        <h1 class="guides-hero-title">Гайды</h1>
        <p class="guides-hero-subtitle">Полезные руководства от участников гильдии</p>
        <?php if ($user): ?>
            <a href="/guides/create" class="guides-hero-btn">✏️ Написать гайд</a>
        <?php endif; ?>
    </div>

    <!-- Фильтры -->
    <div class="guides-filters">
        <form method="get" action="/guides" class="guides-filter-form">
            <div class="guides-filter-row">
                <div class="guides-filter-search">
                    <input type="text" name="q" value="<?= htmlspecialchars($search) ?>" 
                           placeholder="🔍 Поиск по названию..." class="guides-filter-input">
                </div>
                
                <div class="guides-filter-select">
                    <select name="category" class="guides-filter-input">
                        <option value="">📁 Все категории</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= htmlspecialchars($cat) ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="guides-filter-select">
                    <select name="author" class="guides-filter-input">
                        <option value="">👤 Все авторы</option>
                        <?php foreach ($authors as $author): ?>
                            <option value="<?= (int)$author['id'] ?>" <?= $selectedAuthor === (int)$author['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($author['nickname']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <button type="submit" class="guides-filter-btn">Найти</button>
                
                <?php if ($search || $selectedAuthor || $selectedCategory): ?>
                    <a href="/guides" class="guides-filter-reset">✕ Сбросить</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Список гайдов -->
    <div class="guides-list">
        <?php if (empty($guides)): ?>
            <div class="guides-empty">
                <div class="guides-empty-icon">📭</div>
                <p>Гайдов пока нет</p>
                <?php if ($user): ?>
                    <a href="/guides/create" class="guides-empty-btn">Написать первый гайд</a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <?php foreach ($guides as $guide): ?>
                <a href="/guides/<?= (int)$guide['id'] ?>" class="guide-card">
                    <?php if ($guide['cover_path']): ?>
                        <div class="guide-card-cover" style="background-image: url('<?= htmlspecialchars($guide['cover_path']) ?>')"></div>
                    <?php else: ?>
                        <div class="guide-card-cover guide-card-cover--empty">📖</div>
                    <?php endif; ?>
                    
                    <div class="guide-card-content">
                        <div class="guide-card-category"><?= htmlspecialchars($guide['category']) ?></div>
                        <h2 class="guide-card-title"><?= htmlspecialchars($guide['title']) ?></h2>
                        
                        <?php if ($guide['description']): ?>
                            <p class="guide-card-desc"><?= htmlspecialchars(mb_substr($guide['description'], 0, 150)) ?>...</p>
                        <?php endif; ?>
                        
                        <div class="guide-card-meta">
                            <div class="guide-card-author">
                                <?php if ($guide['avatar_path']): ?>
                                    <img src="<?= htmlspecialchars($guide['avatar_path']) ?>" alt="" class="guide-card-avatar">
                                <?php endif; ?>
                                <span><?= htmlspecialchars($guide['nickname']) ?></span>
                            </div>
                            <div class="guide-card-stats">
                                <span title="Просмотры">👁 <?= (int)$guide['views'] ?></span>
                                <span title="Лайки">👍 <?= (int)$guide['likes_count'] ?></span>
                                <span title="Комментарии">💬 <?= (int)$guide['comments_count'] ?></span>
                            </div>
                        </div>
                        
                        <div class="guide-card-date">
                            <?= date('d.m.Y', strtotime($guide['published_at'])) ?>
                        </div>
                    </div>
                </a>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
    
    <?php if ($user): ?>
        <div class="guides-my-link">
            <a href="/guides/my">📝 Мои гайды</a>
        </div>
    <?php endif; ?>
</section>
