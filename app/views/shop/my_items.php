<?php
/** @var array $items */
/** @var array $interestsByItem */
?>
<section class="home">
    <h1 class="page-title">Мои товары</h1>

    <div class="home-card" style="margin-bottom:16px;">
        <a href="/shop/add" class="auth-button" style="text-decoration:none;">Добавить товар</a>
        <a href="/shop" class="auth-button" style="text-decoration:none;">Витрина магазина</a>
    </div>

    <?php if (empty($items)): ?>
        <div class="home-card">У вас нет активных или завершённых товаров.</div>
    <?php else: ?>
        <?php foreach ($items as $item): ?>
            <div class="home-card" style="margin-bottom:12px;">

                <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;">

                    <?php if (!empty($item['catalog_image'])): ?>
                        <div style="width:90px;height:90px;border-radius:6px;border:1px solid #e2c997;overflow:hidden;flex:0 0 auto;">
                            <img src="<?= htmlspecialchars($item['catalog_image'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>"
                                 alt=""
                                 style="width:100%;height:100%;object-fit:cover;display:block;">
                        </div>
                    <?php endif; ?>

                    <div style="flex:1 1 auto;">
                        <div><strong><?= htmlspecialchars($item['name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></strong></div>
                        <div>Статус: <?= htmlspecialchars($item['status'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                        <div>Кол-во: <?= (int)$item['quantity'] ?></div>
                        <div>Цена за 1: <?= (float)$item['unit_price'] ?></div>
                        <div>Цена за всё: <?= (float)$item['unit_price'] * (int)$item['quantity'] ?></div>
                        <div>Открытых заявок: <?= (int)$item['interest_count'] ?></div>
                    </div>

                    <?php if ($item['status'] === 'active'): ?>
                        <div style="display:flex;flex-direction:column;gap:4px;max-width:220px;">
                            <form method="post" action="/shop/item/update"
                                  style="display:flex;flex-direction:column;gap:4px;">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">

                                <label class="auth-label">
                                    Количество
                                    <input type="number" name="quantity" class="auth-input" min="1"
                                           value="<?= (int)$item['quantity'] ?>">
                                </label>
                                <label class="auth-label">
                                    Цена за 1
                                    <input type="number" step="0.01" min="0.01" name="unit_price"
                                           class="auth-input"
                                           value="<?= (float)$item['unit_price'] ?>">
                                </label>
                                <button type="submit" class="auth-button">Сохранить</button>
                            </form>

                            <form method="post" action="/shop/item/remove"
                                  onsubmit="return confirm('Снять товар с продажи?');">
                                <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                                <button type="submit" class="auth-button"
                                        style="margin-top:4px;background:#c54a3b;border-color:#9b362a;">
                                    Снять с продажи
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>
                </div>

                <?php
                $interests = $interestsByItem[$item['id']] ?? [];
                ?>
                <?php if (!empty($interests)): ?>
                    <hr style="margin:10px 0;border:none;border-top:1px solid #e2c997;">
                    <div><strong>Заявки на покупку:</strong></div>
                    <?php foreach ($interests as $int): ?>
                        <div style="margin-top:6px;padding:6px 8px;border-radius:8px;background:#fff6dd;">
                            <div>Покупатель: <?= htmlspecialchars($int['buyer_nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
                            <div>Кол-во: <?= (int)$int['quantity'] ?></div>
                            <?php if (!empty($int['comment'])): ?>
                                <div>Комментарий: <?= nl2br(htmlspecialchars($int['comment'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8')) ?></div>
                            <?php endif; ?>
                            <form method="post" action="/shop/item/sold"
                                  style="margin-top:4px;display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
                                <input type="hidden" name="interest_id" value="<?= (int)$int['id'] ?>">
                                <label style="font-size:13px;">
                                    Отметить продажу, кол-во:
                                    <input type="number" name="quantity" min="1"
                                           max="<?= (int)$item['quantity'] ?>"
                                           value="<?= (int)$int['quantity'] ?>" style="width:70px;">
                                </label>
                                <button type="submit" class="auth-button"
                                        style="background:#3aa857;border-color:#2b8242;">
                                    Продано
                                </button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>
