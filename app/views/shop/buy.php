<?php
/** @var array $item */
?>
<section class="home">
    <h1 class="page-title">Заявка на покупку</h1>

    <div class="home-card" style="margin-bottom:12px;">
        <p><strong>Товар:</strong> <?= htmlspecialchars($item['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <p><strong>Продавец:</strong> <?= htmlspecialchars($item['seller_nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></p>
        <p><strong>Доступно:</strong> <?= (int)$item['quantity'] ?></p>
        <p><strong>Цена за 1:</strong> <?= (float)$item['unit_price'] ?></p>
    </div>

    <div class="home-card">
        <form method="post" action="/shop/buy" class="auth-form">
            <input type="hidden" name="item_id" value="<?= (int)$item['id'] ?>">

            <label class="auth-label">
                Сколько хотите купить
                <input type="number" name="quantity" class="auth-input" min="1"
                       max="<?= (int)$item['quantity'] ?>" required>
            </label>

            <label class="auth-label">
                Комментарий для продавца (как с вами связаться, детали и т.п.)
                <textarea name="comment" class="auth-input" rows="3"></textarea>
            </label>

            <button type="submit" class="auth-button">Отправить заявку</button>
        </form>
    </div>
</section>
