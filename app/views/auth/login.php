<section class="home">
    <h1 class="page-title">Вход</h1>

    <?php if (!empty($error)): ?>
        <div class="home-card" style="background:#ffd1d1;border-color:#ff9f9f;margin-bottom:12px;">
            <?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
        </div>
    <?php endif; ?>

    <form method="post" action="/login" class="auth-form">
        <?= \App\Core\Csrf::field() ?>
        <label class="auth-label">
            Email
            <input type="email" name="email" required class="auth-input">
        </label>

        <label class="auth-label">
            Пароль
            <input type="password" name="password" required class="auth-input">
        </label>

        <button type="submit" class="auth-button">Войти</button>
    </form>
</section>
