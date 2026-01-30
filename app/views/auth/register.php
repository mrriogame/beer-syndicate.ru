<?php
$old = $old ?? [];
?>
<section class="home">
    <h1 class="page-title">Регистрация на сайте</h1>

    <p class="lead">
        Заполните форму. Заявка отправится главе гильдии на рассмотрение.
        После одобрения вы получите письмо и сможете войти на сайт.
    </p>

    <?php if (!empty($errors)): ?>
        <div class="home-card" style="background:#ffd1d1;border-color:#ff9f9f;margin-bottom:12px;">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="/register" class="auth-form">
        <?= \App\Core\Csrf::field() ?>

        <label class="auth-label">
            Email (логин на сайте)
            <input type="email" name="email" required class="auth-input"
                   value="<?= htmlspecialchars($old['email'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>

        <label class="auth-label">
            Пароль
            <input type="password" name="password" required class="auth-input">
        </label>

        <label class="auth-label">
            Повтор пароля
            <input type="password" name="password_confirm" required class="auth-input">
        </label>

        <label class="auth-label">
            Ник в игре (он же ник на сайте)
            <input type="text" name="ingame_nick" required class="auth-input"
                   value="<?= htmlspecialchars($old['ingame_nick'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>

        <label class="auth-label">
            Telegram (необязательно)
            <input type="text" name="telegram" class="auth-input"
                   value="<?= htmlspecialchars($old['telegram'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>

        <label class="auth-label">
            Discord (необязательно)
            <input type="text" name="discord" class="auth-input"
                   value="<?= htmlspecialchars($old['discord'] ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
        </label>

        <button type="submit" class="auth-button">Отправить заявку</button>
    </form>
</section>
