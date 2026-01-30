<?php
/** @var array $items */
?>
<section class="home">
    <h1 class="page-title">Гильдейский магазин</h1>

    <!-- Верхнее меню магазина -->
    <div class="home-card" style="margin-bottom: 16px;">
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <a href="/shop/add" class="auth-button">Добавить товар</a>
            <a href="/shop/my-items" class="auth-button">Мои товары</a>
            <a href="/shop/my-sales" class="auth-button">Проданные</a>
            <a href="/shop/my-purchases" class="auth-button">Купленные</a>
        </div>
    </div>

    <div class="home-card">
        <?php if (empty($items)): ?>
            <p>Пока нет ни одного товара в магазине.</p>
        <?php else: ?>
            <div class="shop-grid">
                <?php foreach ($items as $item): ?>
                    <div class="shop-card">
                        <div class="shop-image">
                            <?php if (!empty($item['catalog_image'])): ?>
                                <img src="<?= htmlspecialchars($item['catalog_image'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                     alt=""
                                     class="shop-thumb">
                            <?php else: ?>
                                <div class="shop-placeholder">?</div>
                            <?php endif; ?>
                        </div>

                        <div class="shop-name">
                            <?= htmlspecialchars($item['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                        </div>

                        <div class="shop-meta">
                            Продавец:
                            <?= htmlspecialchars($item['seller_nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?><br>
                            Кол-во: <?= (int)$item['quantity'] ?><br>
                            Цена за 1: <?= (float)$item['unit_price'] ?><br>
                            Цена за всё: <?= (float)$item['unit_price'] * (int)$item['quantity'] ?><br>
                            Желающих купить: <?= (int)$item['interest_count'] ?>
                        </div>

                        <form method="get" action="/shop/buy" style="margin-top:auto;">
                            <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                            <button type="submit" class="auth-button">Купить</button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
