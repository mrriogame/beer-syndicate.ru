<?php
/** @var array|null $activeWeek */
/** @var array $entries */
/** @var array $users */
/** @var array $archiveWeeks */
/** @var array $flash */

$currentPage = 'contribution';
?>
<section class="admin-panel">
    <div class="admin-header">
        <div class="admin-header-title">
            Панель администратора
            <span class="admin-badge admin-badge--dev">DEV</span>
        </div>
        <div class="admin-header-subtitle">
            Топ по вкладу в гильдию (недели + архив)
        </div>

        <nav class="admin-nav">
            <a href="/admin" class="admin-nav-link">
                <span class="admin-nav-link-icon">📋</span> Заявки
            </a>
            <a href="/admin/users" class="admin-nav-link">
                <span class="admin-nav-link-icon">👥</span> Пользователи
            </a>
            <a href="/admin/achievements" class="admin-nav-link">
                <span class="admin-nav-link-icon">🏆</span> Достижения
            </a>
            <a href="/admin/currency" class="admin-nav-link">
                <span class="admin-nav-link-icon">🍺</span> Валюта
            </a>
            <a href="/admin/exchange" class="admin-nav-link">
                <span class="admin-nav-link-icon">💱</span> Обменник
            </a>
            <a href="/admin/guides" class="admin-nav-link">
                <span class="admin-nav-link-icon">📚</span> Гайды
            </a>
            <a href="/admin/shop-history" class="admin-nav-link">
                <span class="admin-nav-link-icon">🛒</span> История магазина
            </a>
            <a href="/admin/item-catalog" class="admin-nav-link">
                <span class="admin-nav-link-icon">📦</span> Каталог предметов
            </a>
            <a href="/admin/contribution" class="admin-nav-link active">
                <span class="admin-nav-link-icon">🏅</span> Вклад
            </a>
        </nav>
    </div>

    <?php if (!empty($flash['ok'])): ?>
        <div class="admin-alert admin-alert--success">
            ✅ <?= htmlspecialchars((string)$flash['ok']) ?>
        </div>
    <?php endif; ?>
    <?php if (!empty($flash['err'])): ?>
        <div class="admin-alert admin-alert--danger">
            ⚠️ <?= htmlspecialchars((string)$flash['err']) ?>
        </div>
    <?php endif; ?>

    <div class="admin-section">
        <h2 class="admin-section-title"><span>🏅</span> Неделя</h2>

        <div class="contrib-admin-weekbar">
            <?php if ($activeWeek): ?>
                <div class="contrib-admin-weekinfo">
                    <div class="contrib-admin-weektitle">Активная неделя: <strong>#<?= (int)$activeWeek['week_number'] ?></strong></div>
                    <div class="contrib-admin-weeksub">Редактировать можно только активную неделю. После закрытия — уходит в архив.</div>
                </div>
                <form method="post" action="/admin/contribution/week/close">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="admin-btn admin-btn--danger" onclick="return confirm('Закрыть неделю и отправить в архив?');">Закрыть неделю</button>
                </form>
            <?php else: ?>
                <div class="contrib-admin-weekinfo">
                    <div class="contrib-admin-weektitle">Активной недели нет</div>
                    <div class="contrib-admin-weeksub">Нажми «Начать новую неделю», чтобы открыть текущий топ.</div>
                </div>
                <form method="post" action="/admin/contribution/week/new">
                    <?= \App\Core\Csrf::field() ?>
                    <button type="submit" class="admin-btn admin-btn--success">Начать новую неделю</button>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <div class="admin-section">
        <h2 class="admin-section-title"><span>🧾</span> Заполнение топа (до 10 игроков)</h2>

        <?php if (!$activeWeek): ?>
            <p style="color:#666; font-size:14px;">Сначала начни новую неделю.</p>
        <?php else: ?>
            <div class="contrib-admin-form">
                <form method="post" action="/admin/contribution/entry/save" class="contrib-admin-form-row">
                    <?= \App\Core\Csrf::field() ?>

                    <label class="contrib-admin-label">
                        <span>Игрок</span>
                        <select name="user_id" class="auth-input" required>
                            <option value="">— выбрать пользователя —</option>
                            <?php foreach ($users as $u): ?>
                                <option value="<?= (int)$u['id'] ?>">
                                    <?= htmlspecialchars(($u['nickname'] ?: $u['ingame_nick']) . ' (ID ' . (int)$u['id'] . ')') ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </label>

                    <label class="contrib-admin-label">
                        <span>Очки</span>
                        <input type="number" name="points" class="auth-input" min="0" placeholder="0" required>
                    </label>

                    <button type="submit" class="admin-btn admin-btn--primary">Сохранить</button>
                </form>

                <div class="contrib-admin-hint">
                    Подсказка: если игрок уже есть в текущей неделе — значение очков будет обновлено.
                </div>
            </div>

            <div class="contrib-admin-tablewrap">
                <?php if (empty($entries)): ?>
                    <p style="color:#666; font-size:14px;">Пока нет записей.</p>
                <?php else: ?>
                    <div class="contrib-table">
                        <div class="contrib-row contrib-row--head">
                            <div>#</div>
                            <div>Игрок</div>
                            <div class="contrib-right">Очки / Действия</div>
                        </div>
                        <?php foreach ($entries as $i => $row): ?>
                            <div class="contrib-row <?= ($i+1) <= 5 ? 'contrib-row--top' : '' ?>">
                                <div class="contrib-rank"><?= $i+1 ?></div>
                                <div class="contrib-user">
                                    <div class="contrib-user-name"><?= htmlspecialchars($row['nickname'] ?: $row['ingame_nick']) ?></div>
                                    <?php if (!empty($row['ingame_nick']) && $row['ingame_nick'] !== $row['nickname']): ?>
                                        <div class="contrib-user-sub"><?= htmlspecialchars($row['ingame_nick']) ?></div>
                                    <?php endif; ?>
                                </div>
                                <div class="contrib-right contrib-actions">
                                    <form method="post" action="/admin/contribution/entry/save" class="contrib-inline">
                                        <?= \App\Core\Csrf::field() ?>
                                        <input type="hidden" name="user_id" value="<?= (int)$row['user_id'] ?>">
                                        <input type="number" name="points" class="auth-input" min="0" value="<?= (int)$row['points'] ?>" style="width:80px; padding:6px 10px;">
                                        <button type="submit" class="admin-btn admin-btn--primary" style="padding:6px 12px;">Обнов.</button>
                                    </form>
                                    <form method="post" action="/admin/contribution/entry/delete" class="contrib-inline">
                                        <?= \App\Core\Csrf::field() ?>
                                        <input type="hidden" name="entry_id" value="<?= (int)$row['id'] ?>">
                                        <button type="submit" class="admin-btn admin-btn--danger" style="padding:6px 12px;" onclick="return confirm('Удалить запись из топа?');">Удалить</button>
                                    </form>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <div class="admin-section">
        <h2 class="admin-section-title"><span>🗂️</span> Архив</h2>

        <?php if (empty($archiveWeeks)): ?>
            <p style="color:#666; font-size:14px;">Архив пока пуст.</p>
        <?php else: ?>
            <div class="contrib-archive">
                <?php foreach ($archiveWeeks as $w): ?>
                    <a class="contrib-archive-item" href="/contribution/week/<?= (int)$w['id'] ?>" target="_blank" rel="noopener">
                        <div class="contrib-archive-title">Неделя #<?= (int)$w['week_number'] ?></div>
                        <div class="contrib-archive-sub">открыть на сайте</div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
