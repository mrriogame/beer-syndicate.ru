<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?=$title??'Подземелье'?></title>
    <link rel="stylesheet" href="/public/css/game.css">
</head>
<body>
<div class="game-page dungeon">
    <div class="game-version">🎮 Пре-альфа v0.1</div>
    
    <div class="game-container">
        <div class="game-nav">
            <a href="/game">🏠 Дом</a>
            <a href="/game/dungeon" class="active">⚔️ Подземелье</a>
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
        
        <div class="game-dungeon-area">
            <div class="game-dungeon-icon">🏰</div>
            <div class="game-dungeon-title">Тёмное подземелье</div>
            <div class="game-dungeon-description">
                Сражайтесь с монстрами и получайте награды!<br>
                Золото, еда и эссенции ждут своих героев.
            </div>
            
            <form method="POST" action="/game/farm">
                <button type="submit" class="game-farm-btn">⚔️ Начать бой!</button>
            </form>
            
            <?php if($character['fatigue']>=80||$character['hunger']<=20): ?>
            <div class="game-warning-box">
                ⚠️ Внимание!
                <?php if($character['fatigue']>=80): ?>
                <br>Вы устали! Отдохните дома.
                <?php endif; ?>
                <?php if($character['hunger']<=20): ?>
                <br>Вы голодны! Поешьте перед боем.
                <?php endif; ?>
            </div>
            <?php endif; ?>
        </div>
        
        <?php if(!empty($logs)): ?>
        <div class="game-logs-panel">
            <div class="game-panel-title">📜 Последние битвы</div>
            <div class="game-log-list">
                <?php foreach($logs as $log): ?>
                <?php $items=json_decode($log['items_dropped']??'[]',true); ?>
                <div class="game-log-item">
                    <div class="game-log-header">
                        <div class="game-log-mob">⚔️ <?=htmlspecialchars($log['mob_name'])?></div>
                        <div class="game-log-time">
                            <?php
                            $t=strtotime($log['created_at']);
                            $d=time()-$t;
                            if($d<60)echo 'только что';
                            elseif($d<3600)echo floor($d/60).' мин назад';
                            else echo floor($d/3600).' ч назад';
                            ?>
                        </div>
                    </div>
                    <div class="game-log-rewards">
                        <span class="game-reward-item">💰 +<?=$log['gold_earned']?> золота</span>
                        <span class="game-reward-item">✨ +<?=$log['experience_gained']?> опыта</span>
                        <?php if(!empty($items)): foreach($items as $item): ?>
                        <span class="game-reward-item"><?=$item['icon']??'📦'?> <?=htmlspecialchars($item['name'])?></span>
                        <?php endforeach; endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
