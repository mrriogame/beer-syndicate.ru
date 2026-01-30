<?php
/** @var array|null $activeWeek */
/** @var array $entries */
/** @var array $archiveWeeks */
?>
<section class="contrib-page">
    <div class="contrib-hero">
        <h1 class="contrib-title">🏅 Топ по вкладу в гильдию</h1>
        <p class="contrib-subtitle">Еженедельный топ — вручную заполняется ГЛ/админом.</p>
    </div>

    <div class="contrib-card">
        <h2 class="contrib-card-title">Еженедельные выплаты за вклад в гильдию</h2>

        <div class="contrib-rules">
            <p>📌 <strong>Суть:</strong><br>1 очко вклада = <strong>10л Пива</strong></p>

            <p><strong>Топ-5</strong> участников с наибольшим вкладом получают выплаты, но только если набрали минимум <strong>160 очков</strong> за неделю.</p>

            <div class="contrib-examples">
                <div class="contrib-example">🔹 Если у тебя <strong>250</strong> очков и ты в топ-5 → получишь <strong>250л Пива</strong>.</div>
                <div class="contrib-example">🔹 Если у тебя <strong>150</strong> очков и ты в топ-5 → не попадаешь в выплаты (мало вклада).</div>
                <div class="contrib-example">🔹 Если у тебя <strong>400</strong> очков, но ты 6-й в списке → не попадаешь в топ-5.</div>
            </div>

            <p>📅 Считаем каждую <strong>субботу</strong>, выплаты — в <strong>воскресенье</strong>.</p>

            <p>
                Пиво можно обменять на голду в <a href="/exchange" class="contrib-link">обменнике</a>.
                <a class="contrib-btn" href="/exchange">Обменник</a>
            </p>
        </div>
    </div>

    <div class="contrib-grid">
        <div class="contrib-card">
            <div class="contrib-card-head">
                <h2 class="contrib-card-title">Текущая неделя</h2>
                <?php if ($activeWeek): ?>
                    <span class="contrib-week-badge">Неделя #<?= (int)$activeWeek['week_number'] ?></span>
                <?php else: ?>
                    <span class="contrib-week-badge contrib-week-badge--muted">Нет активной недели</span>
                <?php endif; ?>
            </div>

            <?php if (!$activeWeek): ?>
                <p class="contrib-muted">Сейчас активная неделя не запущена. Следи за анонсами в новостях/ТГ.</p>
            <?php else: ?>
                <?php if (empty($entries)): ?>
                    <p class="contrib-muted">Топ ещё не заполнен.</p>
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
            <?php endif; ?>
        </div>

        <div class="contrib-card">
            <h2 class="contrib-card-title">Архив недель</h2>

            <?php if (empty($archiveWeeks)): ?>
                <p class="contrib-muted">Архив пока пуст.</p>
            <?php else: ?>
                <div class="contrib-archive">
                    <?php foreach ($archiveWeeks as $w): ?>
                        <a class="contrib-archive-item" href="/contribution/week/<?= (int)$w['id'] ?>">
                            <div class="contrib-archive-title">Неделя #<?= (int)$w['week_number'] ?></div>
                            <div class="contrib-archive-sub">завершена</div>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
