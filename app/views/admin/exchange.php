<?php
/** @var int $rate */
/** @var array $pendingRequests */
/** @var array $history */
$currentPage = 'exchange';
?>
<section class="admin-panel">
    <div class="admin-header">
        <div class="admin-header-title">
            Панель администратора
            <span class="admin-badge admin-badge--dev">DEV</span>
        </div>
        <div class="admin-header-subtitle">Управление обменником</div>
        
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
            <a href="/admin/exchange" class="admin-nav-link active">
                <span class="admin-nav-link-icon">💱</span> Обменник
            </a>
            <a href="/admin/contribution" class="admin-nav-link">
                <span class="admin-nav-link-icon">🏅</span> Вклад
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
        </nav>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Курс обмена -->
    <div class="admin-section">
        <h2 class="admin-section-title"><span>⚙️</span> Курс обмена</h2>
        <form method="post" action="/admin/exchange/rate" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
            <?= \App\Core\Csrf::field() ?>
            <input type="number" name="rate" min="1" value="<?= $rate ?>" class="auth-input" style="width:100px;">
            <span>литров пива = 1 голда</span>
            <button type="submit" class="admin-btn admin-btn--success">💾 Сохранить</button>
        </form>
    </div>

    <!-- Ожидающие заявки -->
    <div class="admin-section">
        <h2 class="admin-section-title"><span>⏳</span> Ожидающие заявки (<?= count($pendingRequests) ?>)</h2>
        
        <?php if (empty($pendingRequests)): ?>
            <p style="color:#666;">Нет заявок на обмен.</p>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Пользователь</th>
                            <th>Направление</th>
                            <th>Сумма</th>
                            <th>Курс</th>
                            <th>Дата</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($pendingRequests as $req): ?>
                            <tr>
                                <td><?= (int)$req['id'] ?></td>
                                <td><?= htmlspecialchars($req['nickname'] ?: $req['email']) ?></td>
                                <td>
                                    <?php if ($req['direction'] === 'beer_to_gold'): ?>
                                        <span style="color:#e67e22;">🍺→💰 Пиво на голду</span>
                                    <?php else: ?>
                                        <span style="color:#27ae60;">💰→🍺 Голда на пиво</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <?= (int)$req['beer_amount'] ?> л ↔ <?= number_format($req['gold_amount'], 0) ?> голды
                                </td>
                                <td><?= (int)$req['rate_at_request'] ?>:1</td>
                                <td><?= date('d.m.Y H:i', strtotime($req['created_at'])) ?></td>
                                <td>
                                    <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                        <form method="post" action="/admin/exchange/approve" style="display:inline;">
                                            <?= \App\Core\Csrf::field() ?>
                                            <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                            <button type="submit" class="admin-btn admin-btn--success">✓</button>
                                        </form>
                                        <form method="post" action="/admin/exchange/reject" style="display:inline-flex;gap:4px;">
                                            <?= \App\Core\Csrf::field() ?>
                                            <input type="hidden" name="request_id" value="<?= (int)$req['id'] ?>">
                                            <input type="text" name="comment" placeholder="Причина" class="auth-input" style="width:100px;padding:4px 8px;font-size:12px;">
                                            <button type="submit" class="admin-btn admin-btn--danger">✕</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>

    <!-- История обменов -->
    <div class="admin-section">
        <h2 class="admin-section-title"><span>📜</span> История заявок</h2>
        
        <?php if (empty($history)): ?>
            <p style="color:#666;">История пуста.</p>
        <?php else: ?>
            <div class="admin-table-wrapper">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Дата</th>
                            <th>Пользователь</th>
                            <th>Направление</th>
                            <th>Сумма</th>
                            <th>Курс</th>
                            <th>Статус</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($history as $h): ?>
                            <tr>
                                <td><?= date('d.m.Y H:i', strtotime($h['created_at'])) ?></td>
                                <td><?= htmlspecialchars($h['nickname'] ?: $h['email']) ?></td>
                                <td>
                                    <?php if ($h['direction'] === 'beer_to_gold'): ?>
                                        🍺→💰
                                    <?php else: ?>
                                        💰→🍺
                                    <?php endif; ?>
                                </td>
                                <td><?= (int)$h['beer_amount'] ?> л ↔ <?= number_format($h['gold_amount'], 0) ?> голды</td>
                                <td><?= (int)($h['rate_at_request'] ?? $h['rate_used'] ?? 10) ?>:1</td>
                                <td>
                                    <?php if (($h['status'] ?? '') === 'approved'): ?>
                                        <span style="color:#27ae60;font-weight:600;">✅ Выполнено</span>
                                    <?php elseif (($h['status'] ?? '') === 'rejected'): ?>
                                        <span style="color:#e74c3c;font-weight:600;">❌ Отклонено</span>
                                    <?php else: ?>
                                        <span style="color:#f39c12;font-weight:600;">⏳ Ожидает</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>
