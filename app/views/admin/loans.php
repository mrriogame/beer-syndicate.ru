<?php
/** @var array $pendingLoans */
/** @var array $activeLoans */
/** @var int $totalLoaned */
/** @var int $activeCount */
/** @var int $overdueCount */
/** @var array $history */
?>

<section class="admin-loans-page">
    <div class="admin-loans-header">
        <h1>📋 Управление займами</h1>
        <a href="/bank" class="admin-loans-back">← К банку</a>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Статистика -->
    <div class="admin-loans-stats">
        <div class="admin-loans-stat">
            <div class="admin-loans-stat-value"><?= number_format($totalLoaned, 0, '', ' ') ?></div>
            <div class="admin-loans-stat-label">💰 Голды в займах</div>
        </div>
        <div class="admin-loans-stat">
            <div class="admin-loans-stat-value"><?= $activeCount ?></div>
            <div class="admin-loans-stat-label">📝 Активных займов</div>
        </div>
        <div class="admin-loans-stat <?= $overdueCount > 0 ? 'overdue' : '' ?>">
            <div class="admin-loans-stat-value"><?= $overdueCount ?></div>
            <div class="admin-loans-stat-label">⚠️ Просроченных</div>
        </div>
    </div>

    <!-- Заявки на рассмотрении -->
    <?php if (!empty($pendingLoans)): ?>
    <div class="admin-loans-section">
        <h2>⏳ Заявки на рассмотрении (<?= count($pendingLoans) ?>)</h2>
        <div class="admin-loans-list">
            <?php foreach ($pendingLoans as $loan): ?>
            <div class="admin-loans-card pending">
                <div class="admin-loans-card-header">
                    <div class="admin-loans-user">
                        <strong><?= htmlspecialchars($loan['nickname'] ?: $loan['ingame_nick']) ?></strong>
                        <span class="admin-loans-date">Подано: <?= date('d.m.Y H:i', strtotime($loan['created_at'])) ?></span>
                    </div>
                    <div class="admin-loans-amount"><?= number_format($loan['amount'], 0, '', ' ') ?> 💰</div>
                </div>
                <div class="admin-loans-card-body">
                    <div class="admin-loans-row">
                        <span>📅 Возврат до:</span>
                        <strong><?= date('d.m.Y', strtotime($loan['return_date'])) ?></strong>
                    </div>
                    <div class="admin-loans-reason">
                        <span>📝 Причина:</span>
                        <p><?= htmlspecialchars($loan['reason']) ?></p>
                    </div>
                </div>
                <div class="admin-loans-card-actions">
                    <form method="post" action="/admin/loans/approve" class="admin-loans-form">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                        <input type="text" name="admin_comment" placeholder="Комментарий (опц.)" class="admin-loans-comment">
                        <button type="submit" class="admin-loans-btn approve">✅ Одобрить</button>
                    </form>
                    <form method="post" action="/admin/loans/reject" class="admin-loans-form">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                        <input type="text" name="admin_comment" placeholder="Причина отказа" class="admin-loans-comment">
                        <button type="submit" class="admin-loans-btn reject">❌ Отклонить</button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Активные займы -->
    <div class="admin-loans-section">
        <h2>💳 Активные займы (<?= count($activeLoans) ?>)</h2>
        <?php if (empty($activeLoans)): ?>
            <div class="admin-loans-empty">Нет активных займов</div>
        <?php else: ?>
        <div class="admin-loans-list">
            <?php foreach ($activeLoans as $loan): 
                $isOverdue = strtotime($loan['return_date']) < time();
            ?>
            <div class="admin-loans-card active <?= $isOverdue ? 'overdue' : '' ?>">
                <div class="admin-loans-card-header">
                    <div class="admin-loans-user">
                        <strong><?= htmlspecialchars($loan['nickname'] ?: $loan['ingame_nick']) ?></strong>
                        <?php if ($isOverdue): ?>
                            <span class="admin-loans-overdue-badge">ПРОСРОЧЕН!</span>
                        <?php endif; ?>
                    </div>
                    <div class="admin-loans-amount"><?= number_format($loan['amount'], 0, '', ' ') ?> 💰</div>
                </div>
                <div class="admin-loans-card-body">
                    <div class="admin-loans-row">
                        <span>📅 Возврат до:</span>
                        <strong class="<?= $isOverdue ? 'text-danger' : '' ?>"><?= date('d.m.Y', strtotime($loan['return_date'])) ?></strong>
                    </div>
                    <div class="admin-loans-row">
                        <span>📆 Выдан:</span>
                        <span><?= date('d.m.Y', strtotime($loan['approved_at'])) ?></span>
                    </div>
                    <div class="admin-loans-reason">
                        <span>📝 Причина:</span>
                        <p><?= htmlspecialchars($loan['reason']) ?></p>
                    </div>
                </div>
                <div class="admin-loans-card-actions">
                    <form method="post" action="/admin/loans/returned" class="admin-loans-form">
                        <?= \App\Core\Csrf::field() ?>
                        <input type="hidden" name="loan_id" value="<?= $loan['id'] ?>">
                        <button type="submit" class="admin-loans-btn return" onclick="return confirm('Отметить долг как возвращённый?')">
                            ✅ Долг возвращён
                        </button>
                    </form>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <!-- История -->
    <div class="admin-loans-section">
        <h2>📜 История займов</h2>
        <?php if (empty($history)): ?>
            <div class="admin-loans-empty">История пуста</div>
        <?php else: ?>
        <table class="admin-loans-table">
            <thead>
                <tr>
                    <th>Пользователь</th>
                    <th>Сумма</th>
                    <th>Выдан</th>
                    <th>Должен был</th>
                    <th>Вернул</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($history as $h): ?>
                <tr>
                    <td><?= htmlspecialchars($h['user_nickname']) ?></td>
                    <td><?= number_format($h['amount'], 0, '', ' ') ?> 💰</td>
                    <td><?= date('d.m.Y', strtotime($h['created_at'])) ?></td>
                    <td><?= date('d.m.Y', strtotime($h['return_date'])) ?></td>
                    <td><?= $h['actual_return_date'] ? date('d.m.Y', strtotime($h['actual_return_date'])) : '—' ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</section>

<style>
.admin-loans-page {
    max-width: 1000px;
    margin: 0 auto;
}

.admin-loans-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 24px;
}

.admin-loans-header h1 {
    font-size: 28px;
    color: var(--text-primary);
}

.admin-loans-back {
    color: var(--accent);
    text-decoration: none;
}

/* Статистика */
.admin-loans-stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}

.admin-loans-stat {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
    text-align: center;
}

.admin-loans-stat.overdue {
    border-color: #e74c3c;
    background: linear-gradient(135deg, rgba(231,76,60,0.1), transparent);
}

.admin-loans-stat-value {
    font-size: 32px;
    font-weight: 700;
    color: var(--text-primary);
}

.admin-loans-stat.overdue .admin-loans-stat-value {
    color: #e74c3c;
}

.admin-loans-stat-label {
    color: var(--text-secondary);
    font-size: 14px;
    margin-top: 4px;
}

/* Секции */
.admin-loans-section {
    margin-bottom: 32px;
}

.admin-loans-section h2 {
    font-size: 20px;
    color: var(--text-primary);
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 1px solid var(--border-color);
}

.admin-loans-empty {
    color: var(--text-secondary);
    padding: 24px;
    text-align: center;
    background: var(--card-bg);
    border-radius: 12px;
}

/* Карточки займов */
.admin-loans-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.admin-loans-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 12px;
    padding: 20px;
}

.admin-loans-card.pending {
    border-left: 4px solid #f39c12;
}

.admin-loans-card.active {
    border-left: 4px solid #3498db;
}

.admin-loans-card.overdue {
    border-left: 4px solid #e74c3c;
    background: linear-gradient(135deg, rgba(231,76,60,0.05), transparent);
}

.admin-loans-card-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 16px;
}

.admin-loans-user strong {
    font-size: 18px;
    color: var(--text-primary);
}

.admin-loans-date {
    display: block;
    font-size: 12px;
    color: var(--text-secondary);
    margin-top: 2px;
}

.admin-loans-amount {
    font-size: 24px;
    font-weight: 700;
    color: var(--accent);
}

.admin-loans-overdue-badge {
    background: #e74c3c;
    color: #fff;
    padding: 4px 10px;
    border-radius: 12px;
    font-size: 11px;
    font-weight: 600;
    margin-left: 10px;
}

.admin-loans-card-body {
    margin-bottom: 16px;
}

.admin-loans-row {
    display: flex;
    gap: 8px;
    margin-bottom: 8px;
    color: var(--text-secondary);
}

.admin-loans-row strong {
    color: var(--text-primary);
}

.text-danger {
    color: #e74c3c !important;
}

.admin-loans-reason {
    margin-top: 12px;
    padding: 12px;
    background: rgba(0,0,0,0.05);
    border-radius: 8px;
}

.admin-loans-reason span {
    color: var(--text-secondary);
    font-size: 13px;
}

.admin-loans-reason p {
    margin-top: 6px;
    color: var(--text-primary);
}

/* Действия */
.admin-loans-card-actions {
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.admin-loans-form {
    display: flex;
    gap: 8px;
    align-items: center;
}

.admin-loans-comment {
    padding: 8px 12px;
    border: 1px solid var(--border-color);
    border-radius: 6px;
    background: var(--input-bg);
    color: var(--text-primary);
    font-size: 13px;
    width: 200px;
}

.admin-loans-btn {
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    font-size: 14px;
}

.admin-loans-btn.approve {
    background: #27ae60;
    color: #fff;
}

.admin-loans-btn.reject {
    background: #e74c3c;
    color: #fff;
}

.admin-loans-btn.return {
    background: #3498db;
    color: #fff;
}

/* Таблица истории */
.admin-loans-table {
    width: 100%;
    border-collapse: collapse;
    background: var(--card-bg);
    border-radius: 12px;
    overflow: hidden;
}

.admin-loans-table th,
.admin-loans-table td {
    padding: 12px 16px;
    text-align: left;
    border-bottom: 1px solid var(--border-color);
}

.admin-loans-table th {
    background: rgba(0,0,0,0.05);
    font-weight: 600;
    color: var(--text-secondary);
    font-size: 13px;
}

.admin-loans-table td {
    color: var(--text-primary);
}

@media (max-width: 768px) {
    .admin-loans-stats {
        grid-template-columns: 1fr;
    }
    
    .admin-loans-card-actions {
        flex-direction: column;
    }
    
    .admin-loans-form {
        flex-direction: column;
        width: 100%;
    }
    
    .admin-loans-comment {
        width: 100%;
    }
}
</style>
