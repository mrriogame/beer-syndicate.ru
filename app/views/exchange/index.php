<?php
/** @var int $rate */
/** @var int $beerBalance */
/** @var array $myRequests */

$maxGold = floor($beerBalance / $rate);
?>
<section class="exchange-page">
    <!-- Hero -->
    <div class="exchange-hero">
        <div class="exchange-hero-icon">💱</div>
        <h1 class="exchange-hero-title">Обменник</h1>
        <p class="exchange-hero-subtitle">Обменивай литры пива на игровую голду и обратно</p>
    </div>

    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="flash-message flash-success"><?= htmlspecialchars($_SESSION['flash_success']) ?></div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    
    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="flash-message flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <!-- Курс и баланс -->
    <div class="exchange-info-cards">
        <div class="exchange-info-card">
            <div class="exchange-info-icon">📊</div>
            <div class="exchange-info-label">Текущий курс</div>
            <div class="exchange-info-value"><?= $rate ?> л = 1 💰</div>
        </div>
        <div class="exchange-info-card exchange-info-card--balance">
            <div class="exchange-info-icon">🍺</div>
            <div class="exchange-info-label">Ваш баланс</div>
            <div class="exchange-info-value"><?= number_format($beerBalance, 0, '', ' ') ?> л</div>
            <div class="exchange-info-sub">≈ <?= number_format($maxGold, 0, '', ' ') ?> голды</div>
        </div>
    </div>

    <!-- Формы обмена -->
    <div class="exchange-forms">
        <!-- Пиво → Голда -->
        <div class="exchange-card">
            <div class="exchange-card-header exchange-card-header--beer">
                <span class="exchange-card-icon">🍺 → 💰</span>
                <h2 class="exchange-card-title">Пиво на голду</h2>
            </div>
            <div class="exchange-card-body">
                <p class="exchange-card-desc">
                    Пиво спишется сразу. После подтверждения админом вы получите голду в игре на почту.
                </p>
                <form method="post" action="/exchange/beer-to-gold" class="exchange-form">
                    <?= \App\Core\Csrf::field() ?>
                    <div class="exchange-input-row">
                        <div class="exchange-input-group">
                            <label>Отдаю литров:</label>
                            <input type="number" name="beer_amount" min="10" step="1" max="<?= $beerBalance ?>" 
                                   value="<?= min(100, $beerBalance) ?>" class="exchange-input" required
                                   id="beerInput" oninput="updateGoldPreview()">
                        </div>
                        <div class="exchange-arrow">→</div>
                        <div class="exchange-result">
                            <label>Получу голды:</label>
                            <div class="exchange-result-value" id="goldPreview"><?= floor(min(100, $beerBalance) / $rate) ?></div>
                        </div>
                    </div>
                    <button type="submit" class="exchange-btn exchange-btn--beer" <?= $beerBalance < 10 ? 'disabled' : '' ?>>
                        🍺 Обменять на голду
                    </button>
                    <?php if ($beerBalance < 10): ?>
                        <p class="exchange-warning">Минимум для обмена — 10 литров</p>
                    <?php endif; ?>
                </form>
            </div>
        </div>

        <!-- Голда → Пиво -->
        <div class="exchange-card">
            <div class="exchange-card-header exchange-card-header--gold">
                <span class="exchange-card-icon">💰 → 🍺</span>
                <h2 class="exchange-card-title">Голда на пиво</h2>
            </div>
            <div class="exchange-card-body">
                <p class="exchange-card-desc">
                    После создания заявки переведите голду игроку <strong>СаняДробовик</strong> через игровую почту. В теме: <em>«Обмен на пиво»</em>
                </p>
                <form method="post" action="/exchange/gold-to-beer" class="exchange-form">
                    <?= \App\Core\Csrf::field() ?>
                    <div class="exchange-input-row">
                        <div class="exchange-input-group">
                            <label>Отдаю голды:</label>
                            <input type="number" name="gold_amount" min="1" step="1" value="10" 
                                   class="exchange-input" required
                                   id="goldInput" oninput="updateBeerPreview()">
                        </div>
                        <div class="exchange-arrow">→</div>
                        <div class="exchange-result">
                            <label>Получу литров:</label>
                            <div class="exchange-result-value" id="beerPreview"><?= 10 * $rate ?></div>
                        </div>
                    </div>
                    <button type="submit" class="exchange-btn exchange-btn--gold">
                        💰 Создать заявку
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Мои заявки -->
    <?php if (!empty($myRequests)): ?>
    <div class="exchange-history">
        <div class="exchange-history-header">
            <span class="exchange-history-icon">📋</span>
            <h2 class="exchange-history-title">Мои заявки</h2>
        </div>
        <div class="exchange-history-list">
            <?php foreach ($myRequests as $req): ?>
                <?php
                $statusClass = [
                    'pending' => 'status--pending',
                    'approved' => 'status--approved',
                    'rejected' => 'status--rejected',
                ][$req['status']] ?? '';
                $statusIcon = [
                    'pending' => '⏳',
                    'approved' => '✅',
                    'rejected' => '❌',
                ][$req['status']] ?? '❓';
                $statusText = [
                    'pending' => 'Ожидает',
                    'approved' => 'Выполнено',
                    'rejected' => 'Отклонено',
                ][$req['status']] ?? $req['status'];
                ?>
                <div class="exchange-history-item">
                    <div class="exchange-history-item-icon">
                        <?= $req['direction'] === 'beer_to_gold' ? '🍺→💰' : '💰→🍺' ?>
                    </div>
                    <div class="exchange-history-item-info">
                        <div class="exchange-history-item-amount">
                            <?php if ($req['direction'] === 'beer_to_gold'): ?>
                                <?= number_format($req['beer_amount'], 0, '', ' ') ?> л → <?= number_format($req['gold_amount'], 0, '', ' ') ?> голды
                            <?php else: ?>
                                <?= number_format($req['gold_amount'], 0, '', ' ') ?> голды → <?= number_format($req['beer_amount'], 0, '', ' ') ?> л
                            <?php endif; ?>
                        </div>
                        <div class="exchange-history-item-date">
                            <?= date('d.m.Y в H:i', strtotime($req['created_at'])) ?>
                        </div>
                    </div>
                    <div class="exchange-history-item-status <?= $statusClass ?>">
                        <?= $statusIcon ?> <?= $statusText ?>
                    </div>
                    <?php if ($req['status'] === 'rejected' && $req['admin_comment']): ?>
                        <div class="exchange-history-item-comment">
                            💬 <?= htmlspecialchars($req['admin_comment']) ?>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
</section>

<script>
const rate = <?= $rate ?>;
function updateGoldPreview() {
    const beer = parseInt(document.getElementById('beerInput').value) || 0;
    document.getElementById('goldPreview').textContent = Math.floor(beer / rate);
}
function updateBeerPreview() {
    const gold = parseInt(document.getElementById('goldInput').value) || 0;
    document.getElementById('beerPreview').textContent = Math.floor(gold * rate);
}
</script>
