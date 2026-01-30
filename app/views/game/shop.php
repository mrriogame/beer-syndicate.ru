<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title??'Магазин'?></title>
    <link rel="stylesheet" href="/public/css/game.css">
</head>
<body>
<div class="game-page shop">
    <div class="game-version">🎮 Пре-альфа v0.1</div>
    
    <div class="game-container">
        <div class="game-nav">
            <a href="/game">🏠 Дом</a>
            <a href="/game/dungeon">⚔️ Подземелье</a>
            <a href="/game/shop" class="active">🛒 Магазин</a>
            <a href="/profile">👤 Профиль</a>
        </div>
        
        <?php if(!empty($_SESSION['flash_success'])): ?>
        <div class="game-flash game-flash-success"><?=htmlspecialchars($_SESSION['flash_success'])?></div>
        <?php unset($_SESSION['flash_success']); endif; ?>
        
        <?php if(!empty($_SESSION['flash_error'])): ?>
        <div class="game-flash game-flash-error"><?=htmlspecialchars($_SESSION['flash_error'])?></div>
        <?php unset($_SESSION['flash_error']); endif; ?>
        
        <div class="game-gold-display">
            <div class="game-gold-amount">💰 <?=number_format($character['gold'])?> золота</div>
        </div>
        
        <?php
        $itemsByType=[];
        foreach($shopItems as $item){
            $itemsByType[$item['item_type']][]=$item;
        }
        $typeNames=['food'=>'🍖 Еда','furniture'=>'🪑 Мебель','weapon'=>'⚔️ Оружие','armor'=>'🛡️ Доспехи','accessory'=>'💍 Аксессуары'];
        ?>
        
        <?php foreach($itemsByType as $type=>$items): ?>
        <div class="game-shop-section">
            <h2 class="game-shop-section-title"><?=$typeNames[$type]??$type?></h2>
            <div class="game-items-grid">
                <?php foreach($items as $item): ?>
                <div class="game-shop-item">
                    <div class="game-item-icon"><?=$item['item_icon']?></div>
                    <div class="game-item-name"><?=htmlspecialchars($item['item_name'])?></div>
                    <div class="game-item-description"><?=htmlspecialchars($item['item_description']??'Отличный предмет!')?></div>
                    <div class="game-item-price">💰 <?=number_format($item['price_gold'])?></div>
                    <form method="POST" action="/game/buy">
                        <input type="hidden" name="item_id" value="<?=$item['id']?>">
                        <button type="submit" class="game-buy-btn" <?=$character['gold']<$item['price_gold']?'disabled':''?>>
                            <?=$character['gold']>=$item['price_gold']?'🛒 Купить':'❌ Недостаточно золота'?>
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
