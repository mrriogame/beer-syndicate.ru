<?php
/** @var array $week */
/** @var array $entries */
?>
<section class="contrib-page">
    <div class="contrib-hero">
        <h1 class="contrib-title">🏅 Топ по вкладу — неделя #<?= (int)$week['week_number'] ?></h1>
        <p class="contrib-subtitle">
            <?= ($week['status'] ?? '') === 'active' ? 'Активная неделя (редактируется админом)' : 'Архивная неделя (только просмотр)' ?>
        </p>
        <div style="margin-top:10px;">
            <a class="contrib-link" href="/contribution">← Вернуться к текущей неделе и архиву</a>
        </div>
    </div>

    <div class="contrib-card">
        <div class="contrib-card-head">
            <h2 class="contrib-card-title">Топ-10</h2>
            <span class="contrib-week-badge"><?= ($week['status'] ?? '') === 'active' ? 'активна' : 'в архиве' ?></span>
        </div>

        <?php if (empty($entries)): ?>
            <p class="contrib-muted">Топ не заполнен.</p>
        <?php else: ?>
            <div class="contrib-table">
                <div class="contrib-row contrib-row--head">
                    <div>#</div>
                    <div>Игрок</div>
                    <div class="contrib-right">Очки</div>
                    <div class="contrib-right">Литры</div>
                    <div class="contrib-right">Выплата</div>
                </div>
                <?php foreach ($entries as $i => $row): ?>
                    <?php
                        $rank = $i + 1;
                        $pts = (int)$row['points'];
                        $litres = $pts * 10;
                        $eligible = ($rank <= 5 && $pts >= 160);
                    ?>
                    <div class="contrib-row <?= $rank <= 5 ? 'contrib-row--top' : '' ?>">
                        <div class="contrib-rank"><?= $rank ?></div>
                        <div class="contrib-user">
                            <div class="contrib-user-name"><?= htmlspecialchars($row['nickname'] ?: $row['ingame_nick']) ?></div>
                            <?php if (!empty($row['ingame_nick']) && $row['ingame_nick'] !== $row['nickname']): ?>
                                <div class="contrib-user-sub"><?= htmlspecialchars($row['ingame_nick']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="contrib-right"><strong><?= $pts ?></strong></div>
                        <div class="contrib-right"><?= $litres ?>л</div>
                        <div class="contrib-right">
                            <?php if ($eligible): ?>
                                <span class="contrib-pill contrib-pill--ok">выплата</span>
                            <?php elseif ($rank <= 5): ?>
                                <span class="contrib-pill contrib-pill--no">мало очков</span>
                            <?php else: ?>
                                <span class="contrib-pill contrib-pill--muted">не в топ-5</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
