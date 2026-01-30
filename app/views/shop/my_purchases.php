<?php
/** @var array $deals */
?>
<section class="home">
    <h1 class="page-title">Мои покупки</h1>

    <?php if (empty($deals)): ?>
        <div class="home-card">Вы ещё ничего не покупали через гильдейский магазин.</div>
    <?php else: ?>
        <div class="home-card">
            <table class="table-simple">
                <thead>
                <tr>
                    <th>Дата</th>
                    <th>Товар</th>
                    <th>Продавец</th>
                    <th>Кол-во</th>
                    <th>Цена за шт</th>
                    <th>Сумма</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($deals as $d): ?>
                    <tr>
                        <td><?= htmlspecialchars($d['created_at'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($d['item_name'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($d['seller_nick'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></td>
                        <td><?= (int)$d['quantity'] ?></td>
                        <td><?= (float)$d['unit_price'] ?></td>
                        <td><?= (float)$d['total_price'] ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</section>
