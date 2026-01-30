<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title??'Дом'?></title>
    <link rel="stylesheet" href="/public/css/game.css">
</head>
<body>
<div class="game-page home">
    <div class="game-version">🎮 Пре-альфа v0.1</div>
    
    <div class="game-container">
        <div class="game-nav">
            <a href="/game" class="active">🏠 Дом</a>
            <a href="/game/dungeon">⚔️ Подземелье</a>
            <a href="/game/shop">🛒 Магазин</a>
            <a href="/profile">👤 Профиль</a>
        </div>
        
        <?php if(!empty($_SESSION['flash_success'])): ?>
        <div class="game-flash game-flash-success"><?=htmlspecialchars($_SESSION['flash_success'])?></div>
        <?php unset($_SESSION['flash_success']); endif; ?>
        
        <?php if(!empty($_SESSION['flash_error'])): ?>
        <div class="game-flash game-flash-error"><?=htmlspecialchars($_SESSION['flash_error'])?></div>
        <?php unset($_SESSION['flash_error']); endif; ?>
        
        <div class="game-character-panel">
            <div class="game-char-header">
                <div class="game-char-avatar">
                    <?php $r=['nuian'=>'👤','harani'=>'🧑','warborn'=>'😈','elf'=>'🧝','dwarf'=>'🧔','ferre'=>'🐱']; echo $r[$character['race']]??'👤'; ?>
                </div>
                <div class="game-char-info">
                    <div class="game-char-name">
                        Уровень <?=$character['level']?> <?=['warrior'=>'⚔️','mage'=>'🔮','archer'=>'🏹','healer'=>'✨'][$character['class']]??'⚔️'?>
                    </div>
                    <div class="game-char-details">
                        Золото: 💰 <?=number_format($character['gold'])?> | Опыт: ✨ <?=$character['experience']?>/<?=$character['level']*100?>
                    </div>
                </div>
            </div>
            
            <div class="game-stats-row">
                <div class="game-stat-box">
                    <div class="game-stat-label">🍖 Сытость</div>
                    <div class="game-stat-bar">
                        <div class="game-stat-fill hunger" style="width:<?=$character['hunger']?>%"><?=$character['hunger']?>%</div>
                    </div>
                </div>
                <div class="game-stat-box">
                    <div class="game-stat-label">😴 Усталость</div>
                    <div class="game-stat-bar">
                        <div class="game-stat-fill fatigue" style="width:<?=$character['fatigue']?>%"><?=$character['fatigue']?>%</div>
                    </div>
                </div>
                <div class="game-stat-box">
                    <div class="game-stat-label">❤️ Здоровье</div>
                    <div class="game-stat-bar">
                        <div class="game-stat-fill health" style="width:<?=$character['health']?>%"><?=$character['health']?>%</div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="game-content-grid">
            <div class="game-panel">
                <div class="game-panel-title">🏡 Ваша комната</div>
                <div class="game-room">
                    <?php if(empty($furniture)): ?>
                    <div class="game-empty-room"><p>Ваш дом пуст!</p><p>Купите мебель в магазине 🛒</p></div>
                    <?php else: foreach($furniture as $i): ?>
                    <div class="game-furniture-item" title="<?=htmlspecialchars($i['furniture_name'])?>"><?=$i['furniture_icon']?></div>
                    <?php endforeach; endif; ?>
                </div>
                <form method="POST" action="/game/sleep">
                    <button type="submit" class="game-action-btn sleep-btn">😴 Лечь спать (восстановить энергию)</button>
                </form>
            </div>
            
            <div class="game-panel">
                <div class="game-panel-title">🍖 Еда</div>
                <?php if(empty($food)): ?>
                <p style="text-align:center;color:#666;padding:20px;">У вас нет еды!<br>Купите в магазине или фармите в подземелье.</p>
                <?php else: ?>
                <div class="game-inventory-list">
                    <?php foreach($food as $i): ?>
                    <div class="game-inventory-item">
                        <div class="game-item-icon"><?=$i['item_icon']?></div>
                        <div class="game-item-info">
                            <div class="game-item-name"><?=htmlspecialchars($i['item_name'])?></div>
                            <div class="game-item-quantity">Количество: <?=$i['quantity']?></div>
                        </div>
                        <form method="POST" action="/game/eat">
                            <input type="hidden" name="inventory_id" value="<?=$i['id']?>">
                            <button type="submit" class="game-action-btn">Съесть</button>
                        </form>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<script>setTimeout(()=>location.reload(),60000);</script>
</body>
</html>
