<?php
/** @var array $achievements */
/** @var string $quality */
?>
<section class="home">
    <h1 class="page-title">Достижения</h1>

    <div class="home-card" style="margin-bottom:12px;">
        <div class="ach-filter">
            <?php
            $qualities = [
                'all'       => 'Все',
                'common'    => 'Обычные',
                'rare'      => 'Редкие',
                'epic'      => 'Эпические',
                'legendary' => 'Легендарные',
            ];
            foreach ($qualities as $q => $label): ?>
                <a href="/achievements?quality=<?= $q ?>"
                   class="auth-button <?= $quality === $q ? 'ach-filter-active' : '' ?>">
                    <?= $label ?>
                </a>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="home-card">
        <?php if (empty($achievements)): ?>
            <p>Пока нет ни одного достижения.</p>
        <?php else: ?>
            <div class="ach-grid">
                <?php foreach ($achievements as $ach): ?>
                    <?php
                    $hasIt = (bool)$ach['has_it'];
                    $isPinned = (bool)$ach['is_pinned'];
                    ?>
                    <div class="ach-card ach-card--<?= htmlspecialchars($ach['quality']) ?> <?= $hasIt ? '' : 'ach-card--locked' ?>">
                        <div class="ach-icon">
                            <img src="<?= htmlspecialchars($ach['icon_path']) ?>" alt="<?= htmlspecialchars($ach['name']) ?>">
                        </div>
                        <div class="ach-info">
                            <div class="ach-name"><?= htmlspecialchars($ach['name']) ?></div>
                            <div class="ach-quality">
                                <?php
                                switch ($ach['quality']) {
                                    case 'legendary': echo 'Легендарное'; break;
                                    case 'epic': echo 'Эпическое'; break;
                                    case 'rare': echo 'Редкое'; break;
                                    default: echo 'Обычное';
                                }
                                ?>
                            </div>
                            <div class="ach-desc"><?= nl2br(htmlspecialchars($ach['description'])) ?></div>
                        </div>
                        <div class="ach-actions">
                            <?php if ($hasIt): ?>
                                <?php if ($isPinned): ?>
                                    <form method="post" action="/achievements/unpin">
                                        <input type="hidden" name="achievement_id" value="<?= (int)$ach['id'] ?>">
                                        <button type="submit" class="auth-button ach-btn-small">Убрать из профиля</button>
                                    </form>
                                <?php else: ?>
                                    <form method="post" action="/achievements/pin">
                                        <input type="hidden" name="achievement_id" value="<?= (int)$ach['id'] ?>">
                                        <button type="submit" class="auth-button ach-btn-small">Показать в профиле</button>
                                    </form>
                                <?php endif; ?>
                            <?php else: ?>
                                <span class="ach-locked-hint">Пока не получено</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
