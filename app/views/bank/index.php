<?php
/** @var float $goldBalance */
/** @var int $beerBalance */
/** @var int $rate */
/** @var bool $isAdmin */
/** @var array|null $activeLoan */
/** @var array|null $pendingLoan */

$user = $_SESSION['user'] ?? null;

// Форматирование больших чисел
function formatBigNumber($num) {
    if ($num >= 1000000) {
        return number_format($num / 1000000, 1, ',', '') . ' млн';
    } elseif ($num >= 1000) {
        return number_format($num / 1000, 1, ',', '') . 'к';
    }
    return number_format($num, 0, '', ' ');
}
?>
<section class="bank-page">
    <!-- Hero -->
    <div class="bank-hero">
        <div class="bank-hero-icon">🏦</div>
        <h1 class="bank-hero-title">Банк гильдии</h1>
        <p class="bank-hero-subtitle">Казна «Пивного Синдиката»</p>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Баланс казны -->
    <div class="bank-balance">
        <div class="bank-balance-card">
            <div class="bank-balance-header">
                <span class="bank-balance-icon">💰</span>
                <span class="bank-balance-label">Баланс казны</span>
            </div>
            <div class="bank-balance-values">
                <div class="bank-balance-primary">
                    <span class="bank-balance-amount"><?= formatBigNumber($goldBalance) ?></span>
                    <span class="bank-balance-currency">голды</span>
                </div>
                <div class="bank-balance-divider">=</div>
                <div class="bank-balance-secondary">
                    <span class="bank-balance-amount"><?= formatBigNumber($beerBalance) ?></span>
                    <span class="bank-balance-currency">🍺 литров пива</span>
                </div>
            </div>
            <div class="bank-balance-rate">
                По курсу: <?= $rate ?> л пива = 1 голда
            </div>
        </div>
    </div>

    <!-- Активный займ пользователя -->
    <?php if ($activeLoan): ?>
    <div class="bank-loan-active">
        <div class="bank-loan-header">
            <span class="bank-loan-icon">⚠️</span>
            <h2 class="bank-loan-title">У вас есть активный займ</h2>
        </div>
        <div class="bank-loan-info">
            <div class="bank-loan-row">
                <span class="bank-loan-label">Сумма:</span>
                <span class="bank-loan-value"><?= number_format($activeLoan['amount'], 0, '', ' ') ?> голды</span>
            </div>
            <div class="bank-loan-row">
                <span class="bank-loan-label">Дата возврата:</span>
                <span class="bank-loan-value bank-loan-date <?= strtotime($activeLoan['return_date']) < time() ? 'overdue' : '' ?>">
                    <?= date('d.m.Y', strtotime($activeLoan['return_date'])) ?>
                    <?php if (strtotime($activeLoan['return_date']) < time()): ?>
                        <span class="bank-loan-overdue-badge">Просрочен!</span>
                    <?php endif; ?>
                </span>
            </div>
            <div class="bank-loan-row">
                <span class="bank-loan-label">Причина:</span>
                <span class="bank-loan-value"><?= htmlspecialchars($activeLoan['reason']) ?></span>
            </div>
        </div>
        <div class="bank-loan-note">
            💡 Для возврата долга отправьте голду через игровую почту на <strong>СаняДробовик</strong> с темой «Возврат займа»
        </div>
    </div>
    <?php endif; ?>

    <!-- Заявка на рассмотрении -->
    <?php if ($pendingLoan): ?>
    <div class="bank-loan-pending">
        <div class="bank-loan-header">
            <span class="bank-loan-icon">⏳</span>
            <h2 class="bank-loan-title">Заявка на займ на рассмотрении</h2>
        </div>
        <div class="bank-loan-info">
            <div class="bank-loan-row">
                <span class="bank-loan-label">Сумма:</span>
                <span class="bank-loan-value"><?= number_format($pendingLoan['amount'], 0, '', ' ') ?> голды</span>
            </div>
            <div class="bank-loan-row">
                <span class="bank-loan-label">Планируемый возврат:</span>
                <span class="bank-loan-value"><?= date('d.m.Y', strtotime($pendingLoan['return_date'])) ?></span>
            </div>
            <div class="bank-loan-row">
                <span class="bank-loan-label">Причина:</span>
                <span class="bank-loan-value"><?= htmlspecialchars($pendingLoan['reason']) ?></span>
            </div>
        </div>
        <form method="post" action="/bank/loan/cancel" class="bank-loan-cancel-form">
            <?= \App\Core\Csrf::field() ?>
            <button type="submit" class="bank-loan-cancel-btn">❌ Отменить заявку</button>
        </form>
    </div>
    <?php endif; ?>

    <!-- Форма запроса займа -->
    <?php if ($user && !$activeLoan && !$pendingLoan): ?>
    <div class="bank-loan-request">
        <div class="bank-loan-header">
            <span class="bank-loan-icon">💳</span>
            <h2 class="bank-loan-title">Запросить займ</h2>
        </div>
        <form method="post" action="/bank/loan/request" class="bank-loan-form">
            <?= \App\Core\Csrf::field() ?>
            <div class="bank-loan-form-row">
                <label class="bank-loan-form-label">Сумма (в голде):</label>
                <input type="number" name="amount" min="100" max="<?= (int)$goldBalance ?>" 
                       placeholder="Мин. 100, макс. <?= number_format($goldBalance, 0, '', ' ') ?>" 
                       class="bank-loan-form-input" required>
            </div>
            <div class="bank-loan-form-row">
                <label class="bank-loan-form-label">Когда вернёте:</label>
                <input type="date" name="return_date" 
                       min="<?= date('Y-m-d', strtotime('+1 day')) ?>"
                       max="<?= date('Y-m-d', strtotime('+3 months')) ?>"
                       class="bank-loan-form-input" required>
            </div>
            <div class="bank-loan-form-row">
                <label class="bank-loan-form-label">Зачем вам займ:</label>
                <textarea name="reason" rows="3" placeholder="Опишите, на что нужны средства..." 
                          class="bank-loan-form-textarea" required></textarea>
            </div>
            <button type="submit" class="bank-loan-form-btn">📝 Отправить заявку</button>
        </form>
        <div class="bank-loan-terms">
            <strong>Условия:</strong>
            <ul>
                <li>Максимальная сумма — текущий баланс казны</li>
                <li>Срок возврата — до 3 месяцев</li>
                <li>Заявка рассматривается администрацией</li>
                <li>Нельзя взять новый займ, пока не вернули старый</li>
            </ul>
        </div>
    </div>
    <?php elseif (!$user): ?>
    <div class="bank-loan-guest">
        <div class="bank-loan-header">
            <span class="bank-loan-icon">💳</span>
            <h2 class="bank-loan-title">Займ из казны</h2>
        </div>
        <p class="bank-loan-guest-text">Для оформления займа необходимо <a href="/login">войти в аккаунт</a></p>
    </div>
    <?php endif; ?>

    <!-- Админ: управление -->
    <?php if ($isAdmin): ?>
    <div class="bank-admin">
        <div class="bank-admin-header">
            <span class="bank-admin-icon">⚙️</span>
            <h2 class="bank-admin-title">Управление балансом</h2>
        </div>
        <form method="post" action="/bank/update" class="bank-admin-form">
            <?= \App\Core\Csrf::field() ?>
            <div class="bank-admin-input-group">
                <label>Баланс в голде:</label>
                <input type="number" name="gold_balance" min="0" step="1" 
                       value="<?= (int)$goldBalance ?>" class="bank-admin-input">
                <button type="submit" class="bank-admin-btn">💾 Сохранить</button>
            </div>
        </form>
        <a href="/admin/loans" class="bank-admin-loans-link">📋 Управление займами →</a>
    </div>
    <?php endif; ?>

    <!-- Как пожертвовать -->
    <div class="bank-donate">
        <div class="bank-donate-header">
            <span class="bank-donate-icon">🎁</span>
            <h2 class="bank-donate-title">Пожертвование в казну</h2>
        </div>
        <div class="bank-donate-content">
            <p class="bank-donate-desc">
                Хотите помочь гильдии? Пожертвование осуществляется через <strong>игровую почту</strong>:
            </p>
            <div class="bank-donate-steps">
                <div class="bank-donate-step">
                    <div class="bank-donate-step-num">1</div>
                    <div class="bank-donate-step-text">Откройте игровую почту в игре</div>
                </div>
                <div class="bank-donate-step">
                    <div class="bank-donate-step-num">2</div>
                    <div class="bank-donate-step-text">Получатель: <strong>СаняДробовик</strong></div>
                </div>
                <div class="bank-donate-step">
                    <div class="bank-donate-step-num">3</div>
                    <div class="bank-donate-step-text">Тема письма: <strong>«На казну гильдии»</strong></div>
                </div>
                <div class="bank-donate-step">
                    <div class="bank-donate-step-num">4</div>
                    <div class="bank-donate-step-text">Приложите голду и отправьте</div>
                </div>
            </div>
            <div class="bank-donate-note">
                <span class="bank-donate-note-icon">💡</span>
                <span>После получения перевода баланс казны будет обновлён</span>
            </div>
        </div>
    </div>
</section>

<style>
/* Займы */
.bank-loan-active,
.bank-loan-pending,
.bank-loan-request,
.bank-loan-guest {
    background: var(--card-bg);
    border-radius: 16px;
    padding: 24px;
    margin-bottom: 24px;
    border: 1px solid var(--border-color);
}

.bank-loan-active {
    border-color: #e74c3c;
    background: linear-gradient(135deg, rgba(231,76,60,0.1), rgba(231,76,60,0.02));
}

.bank-loan-pending {
    border-color: #f39c12;
    background: linear-gradient(135deg, rgba(243,156,18,0.1), rgba(243,156,18,0.02));
}

.bank-loan-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 20px;
}

.bank-loan-icon {
    font-size: 28px;
}

.bank-loan-title {
    font-size: 20px;
    font-weight: 600;
    color: var(--text-primary);
}

.bank-loan-info {
    background: rgba(0,0,0,0.1);
    border-radius: 12px;
    padding: 16px;
    margin-bottom: 16px;
}

.bank-loan-row {
    display: flex;
    justify-content: space-between;
    padding: 8px 0;
    border-bottom: 1px solid var(--border-color);
}

.bank-loan-row:last-child {
    border-bottom: none;
}

.bank-loan-label {
    color: var(--text-secondary);
}

.bank-loan-value {
    font-weight: 600;
    color: var(--text-primary);
}

.bank-loan-date.overdue {
    color: #e74c3c;
}

.bank-loan-overdue-badge {
    background: #e74c3c;
    color: #fff;
    padding: 2px 8px;
    border-radius: 10px;
    font-size: 11px;
    margin-left: 8px;
}

.bank-loan-note {
    background: rgba(241,196,15,0.1);
    border-left: 3px solid #f1c40f;
    padding: 12px 16px;
    border-radius: 0 8px 8px 0;
    font-size: 14px;
    color: var(--text-secondary);
}

.bank-loan-cancel-form {
    margin-top: 16px;
}

.bank-loan-cancel-btn {
    background: rgba(231,76,60,0.2);
    color: #e74c3c;
    border: 1px solid #e74c3c;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 500;
}

/* Форма займа */
.bank-loan-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.bank-loan-form-row {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.bank-loan-form-label {
    font-weight: 500;
    color: var(--text-secondary);
    font-size: 14px;
}

.bank-loan-form-input,
.bank-loan-form-textarea {
    padding: 12px 16px;
    border: 1px solid var(--border-color);
    border-radius: 8px;
    background: var(--input-bg);
    color: var(--text-primary);
    font-size: 15px;
}

.bank-loan-form-textarea {
    resize: vertical;
    min-height: 80px;
}

.bank-loan-form-btn {
    background: linear-gradient(135deg, #27ae60, #2ecc71);
    color: #fff;
    border: none;
    padding: 14px 24px;
    border-radius: 10px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    margin-top: 8px;
}

.bank-loan-form-btn:hover {
    opacity: 0.9;
}

.bank-loan-terms {
    margin-top: 20px;
    padding: 16px;
    background: rgba(0,0,0,0.05);
    border-radius: 10px;
    font-size: 13px;
    color: var(--text-secondary);
}

.bank-loan-terms ul {
    margin: 8px 0 0 20px;
}

.bank-loan-terms li {
    margin-bottom: 4px;
}

.bank-loan-guest-text {
    color: var(--text-secondary);
}

.bank-loan-guest-text a {
    color: var(--accent);
}

/* Админ ссылка на займы */
.bank-admin-loans-link {
    display: inline-block;
    margin-top: 16px;
    padding: 10px 20px;
    background: rgba(52,152,219,0.1);
    color: #3498db;
    border-radius: 8px;
    text-decoration: none;
    font-weight: 500;
}

.bank-admin-loans-link:hover {
    background: rgba(52,152,219,0.2);
}
</style>
