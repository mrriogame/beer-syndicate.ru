<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Создание персонажа' ?></title>
    <link rel="stylesheet" href="/public/css/game.css">
</head>
<body>
<div class="game-page create-character">
    <div class="game-version">🎮 Пре-альфа v0.1</div>
    
    <div class="game-create-container">
        <h1>🎮 Создание персонажа</h1>
        <p class="game-subtitle">Выберите внешность и класс вашего героя</p>
        
        <?php if (!empty($_SESSION['flash_error'])): ?>
        <div class="game-flash game-flash-error"><?= htmlspecialchars($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); endif; ?>
        
        <form method="POST" action="/game/create-character">
            <div class="game-form-section">
                <div class="game-section-title"><span>1️⃣</span><span>Выберите пол</span></div>
                <div class="game-options-grid">
                    <div class="game-option-card">
                        <input type="radio" name="gender" value="male" id="male" required>
                        <label for="male" class="game-option-label">
                            <div class="game-option-icon">👨</div>
                            <div class="game-option-name">Мужчина</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="gender" value="female" id="female" required>
                        <label for="female" class="game-option-label">
                            <div class="game-option-icon">👩</div>
                            <div class="game-option-name">Женщина</div>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="game-form-section">
                <div class="game-section-title"><span>2️⃣</span><span>Выберите расу</span></div>
                <div class="game-options-grid">
                    <div class="game-option-card">
                        <input type="radio" name="race" value="nuian" id="nuian" required>
                        <label for="nuian" class="game-option-label">
                            <div class="game-option-icon">👤</div>
                            <div class="game-option-name">Нуниан</div>
                            <div class="game-option-description">Человек</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="race" value="harani" id="harani" required>
                        <label for="harani" class="game-option-label">
                            <div class="game-option-icon">🧑</div>
                            <div class="game-option-name">Харниец</div>
                            <div class="game-option-description">Восточный</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="race" value="warborn" id="warborn" required>
                        <label for="warborn" class="game-option-label">
                            <div class="game-option-icon">😈</div>
                            <div class="game-option-name">Битворождённый</div>
                            <div class="game-option-description">Демон</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="race" value="elf" id="elf" required>
                        <label for="elf" class="game-option-label">
                            <div class="game-option-icon">🧝</div>
                            <div class="game-option-name">Эльф</div>
                            <div class="game-option-description">Лесной</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="race" value="dwarf" id="dwarf" required>
                        <label for="dwarf" class="game-option-label">
                            <div class="game-option-icon">🧔</div>
                            <div class="game-option-name">Дворф</div>
                            <div class="game-option-description">Горный</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="race" value="ferre" id="ferre" required>
                        <label for="ferre" class="game-option-label">
                            <div class="game-option-icon">🐱</div>
                            <div class="game-option-name">Ферре</div>
                            <div class="game-option-description">Кошкочеловек</div>
                        </label>
                    </div>
                </div>
            </div>
            
            <div class="game-form-section">
                <div class="game-section-title"><span>3️⃣</span><span>Выберите класс</span></div>
                <div class="game-options-grid">
                    <div class="game-option-card">
                        <input type="radio" name="class" value="warrior" id="warrior" required>
                        <label for="warrior" class="game-option-label">
                            <div class="game-option-icon">⚔️</div>
                            <div class="game-option-name">Воин</div>
                            <div class="game-option-description">Ближний бой</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="class" value="mage" id="mage" required>
                        <label for="mage" class="game-option-label">
                            <div class="game-option-icon">🔮</div>
                            <div class="game-option-name">Маг</div>
                            <div class="game-option-description">Магия</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="class" value="archer" id="archer" required>
                        <label for="archer" class="game-option-label">
                            <div class="game-option-icon">🏹</div>
                            <div class="game-option-name">Лучник</div>
                            <div class="game-option-description">Дальний бой</div>
                        </label>
                    </div>
                    <div class="game-option-card">
                        <input type="radio" name="class" value="healer" id="healer" required>
                        <label for="healer" class="game-option-label">
                            <div class="game-option-icon">✨</div>
                            <div class="game-option-name">Целитель</div>
                            <div class="game-option-description">Поддержка</div>
                        </label>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="game-submit-btn">🚀 Начать приключение!</button>
        </form>
    </div>
</div>
</body>
</html>
