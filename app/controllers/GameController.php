<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class GameController extends Controller
{
    // Константы игры
    private const HUNGER_DECREASE_PER_HOUR = 5;
    private const FATIGUE_INCREASE_PER_HOUR = 8;
    private const MAX_HUNGER = 100;
    private const MAX_FATIGUE = 100;
    private const MAX_HEALTH = 100;
    
    /**
     * Главная страница игры - проверяет есть ли персонаж
     */
    public function index(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        // Проверяем есть ли персонаж
        $stmt = $db->prepare("SELECT * FROM game_characters WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        $character = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$character) {
            // Персонажа нет - показываем создание
            header('Location: /game/create-character');
            exit;
        }
        
        // Обновляем состояние персонажа перед показом
        $this->updateCharacterState($character);
        
        // Перезагружаем после обновления
        $stmt = $db->prepare("SELECT * FROM game_characters WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        $character = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        // Перенаправляем на текущую локацию
        if ($character['current_location'] === 'home') {
            header('Location: /game/home');
        } else {
            header('Location: /game/dungeon');
        }
        exit;
    }
    
    /**
     * Страница создания персонажа
     */
    public function createCharacter(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        // Проверяем что персонажа ещё нет
        $stmt = $db->prepare("SELECT id FROM game_characters WHERE user_id = ?");
        $stmt->execute([$user['id']]);
        if ($stmt->fetch()) {
            header('Location: /game');
            exit;
        }
        
        $this->view('game/create_character', [
            'title' => 'Создание персонажа'
        ]);
    }
    
    /**
     * Сохранение созданного персонажа
     */
    public function storeCharacter(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $gender = $_POST['gender'] ?? '';
        $race = $_POST['race'] ?? '';
        $class = $_POST['class'] ?? '';
        
        // Валидация
        if (!in_array($gender, ['male', 'female'])) {
            $_SESSION['flash_error'] = 'Выберите пол';
            header('Location: /game/create-character');
            exit;
        }
        
        if (!in_array($race, ['nuian', 'harani', 'warborn', 'elf', 'dwarf', 'ferre'])) {
            $_SESSION['flash_error'] = 'Выберите расу';
            header('Location: /game/create-character');
            exit;
        }
        
        if (!in_array($class, ['mage', 'warrior', 'archer', 'healer'])) {
            $_SESSION['flash_error'] = 'Выберите класс';
            header('Location: /game/create-character');
            exit;
        }
        
        // Создаём персонажа
        $stmt = $db->prepare("
            INSERT INTO game_characters 
            (user_id, gender, race, class, gold, hunger, fatigue, health, current_location, last_activity)
            VALUES (?, ?, ?, ?, 500, 100, 0, 100, 'home', NOW())
        ");
        $stmt->execute([$user['id'], $gender, $race, $class]);
        
        // Даём стартовые предметы
        $this->giveStarterItems($user['id'], $class);
        
        $_SESSION['flash_success'] = 'Персонаж создан! Добро пожаловать в игру!';
        header('Location: /game/home');
        exit;
    }
    
    /**
     * Страница "Дом"
     */
    public function home(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $character = $this->getCharacter($user['id']);
        if (!$character) {
            header('Location: /game/create-character');
            exit;
        }
        
        // Обновляем локацию
        $this->updateLocation($user['id'], 'home');
        
        // Получаем мебель
        $stmt = $db->prepare("SELECT * FROM game_home_furniture WHERE user_id = ? ORDER BY created_at ASC");
        $stmt->execute([$user['id']]);
        $furniture = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Получаем инвентарь (еда)
        $stmt = $db->prepare("SELECT * FROM game_inventory WHERE user_id = ? AND item_type = 'food' ORDER BY item_name");
        $stmt->execute([$user['id']]);
        $food = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('game/home', [
            'title' => 'Дом',
            'character' => $character,
            'furniture' => $furniture,
            'food' => $food
        ]);
    }
    
    /**
     * Страница "Подземелье"
     */
    public function dungeon(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        
        $character = $this->getCharacter($user['id']);
        if (!$character) {
            header('Location: /game/create-character');
            exit;
        }
        
        // Обновляем локацию
        $this->updateLocation($user['id'], 'dungeon');
        
        // Получаем последние логи
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM game_dungeon_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 10");
        $stmt->execute([$user['id']]);
        $logs = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('game/dungeon', [
            'title' => 'Подземелье',
            'character' => $character,
            'logs' => $logs
        ]);
    }
    
    /**
     * Магазин
     */
    public function shop(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $character = $this->getCharacter($user['id']);
        if (!$character) {
            header('Location: /game/create-character');
            exit;
        }
        
        // Получаем предметы магазина
        $stmt = $db->query("SELECT * FROM game_shop_items WHERE is_available = 1 ORDER BY item_type, price_gold");
        $shopItems = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        $this->view('game/shop', [
            'title' => 'Магазин',
            'character' => $character,
            'shopItems' => $shopItems
        ]);
    }
    
    /**
     * Покупка предмета
     */
    public function buyItem(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $itemId = (int)($_POST['item_id'] ?? 0);
        
        $character = $this->getCharacter($user['id']);
        $stmt = $db->prepare("SELECT * FROM game_shop_items WHERE id = ?");
        $stmt->execute([$itemId]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$item) {
            $_SESSION['flash_error'] = 'Предмет не найден';
            header('Location: /game/shop');
            exit;
        }
        
        if ($character['gold'] < $item['price_gold']) {
            $_SESSION['flash_error'] = 'Недостаточно золота!';
            header('Location: /game/shop');
            exit;
        }
        
        // Списываем золото
        $stmt = $db->prepare("UPDATE game_characters SET gold = gold - ? WHERE user_id = ?");
        $stmt->execute([$item['price_gold'], $user['id']]);
        
        // Добавляем в инвентарь
        if ($item['item_type'] === 'furniture') {
            // Мебель сразу в дом
            $stmt = $db->prepare("
                INSERT INTO game_home_furniture (user_id, furniture_type, furniture_name, furniture_icon)
                VALUES (?, 'decoration', ?, ?)
            ");
            $stmt->execute([$user['id'], $item['item_name'], $item['item_icon']]);
        } else {
            // Остальное в инвентарь
            $this->addToInventory($user['id'], $item['item_type'], $item['item_name'], $item['item_icon'], 1);
        }
        
        $_SESSION['flash_success'] = $item['item_name'] . ' куплен!';
        header('Location: /game/shop');
        exit;
    }
    
    /**
     * Съесть еду
     */
    public function eatFood(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $inventoryId = (int)($_POST['inventory_id'] ?? 0);
        
        $stmt = $db->prepare("SELECT * FROM game_inventory WHERE id = ? AND user_id = ? AND item_type = 'food'");
        $stmt->execute([$inventoryId, $user['id']]);
        $item = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$item) {
            $_SESSION['flash_error'] = 'Предмет не найден';
            header('Location: /game/home');
            exit;
        }
        
        // Определяем сколько восстанавливает
        $hungerRestore = 20;
        if (strpos($item['item_name'], 'Суп') !== false) $hungerRestore = 50;
        elseif (strpos($item['item_name'], 'Мясо') !== false) $hungerRestore = 40;
        elseif (strpos($item['item_name'], 'Рыба') !== false) $hungerRestore = 30;
        elseif (strpos($item['item_name'], 'Хлеб') !== false) $hungerRestore = 20;
        elseif (strpos($item['item_name'], 'Яблоко') !== false) $hungerRestore = 15;
        
        // Восстанавливаем сытость
        $stmt = $db->prepare("UPDATE game_characters SET hunger = LEAST(hunger + ?, 100) WHERE user_id = ?");
        $stmt->execute([$hungerRestore, $user['id']]);
        
        // Уменьшаем количество
        if ($item['quantity'] > 1) {
            $stmt = $db->prepare("UPDATE game_inventory SET quantity = quantity - 1 WHERE id = ?");
            $stmt->execute([$inventoryId]);
        } else {
            $stmt = $db->prepare("DELETE FROM game_inventory WHERE id = ?");
            $stmt->execute([$inventoryId]);
        }
        
        $_SESSION['flash_success'] = 'Вы съели ' . $item['item_name'] . ' (+' . $hungerRestore . ' сытости)';
        header('Location: /game/home');
        exit;
    }
    
    /**
     * Спать
     */
    public function sleep(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $character = $this->getCharacter($user['id']);
        
        // Проверяем есть ли кровать
        $stmt = $db->prepare("SELECT * FROM game_home_furniture WHERE user_id = ? AND furniture_type = 'bed' LIMIT 1");
        $stmt->execute([$user['id']]);
        $bed = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$bed) {
            $_SESSION['flash_error'] = 'У вас нет кровати! Купите её в магазине.';
            header('Location: /game/home');
            exit;
        }
        
        // Восстанавливаем усталость
        $fatigueRestore = 50;
        if (strpos($bed['furniture_name'], 'Королевская') !== false) {
            $fatigueRestore = 100;
        }
        
        $stmt = $db->prepare("UPDATE game_characters SET fatigue = GREATEST(fatigue - ?, 0) WHERE user_id = ?");
        $stmt->execute([$fatigueRestore, $user['id']]);
        
        $_SESSION['flash_success'] = 'Вы поспали и восстановили ' . $fatigueRestore . ' энергии!';
        header('Location: /game/home');
        exit;
    }
    
    /**
     * Фарм в подземелье
     */
    public function farmDungeon(): void
    {
        $this->requireLogin();
        $user = $this->currentUser();
        $db = DB::getConnection();
        
        $character = $this->getCharacter($user['id']);
        
        // Проверяем усталость
        if ($character['fatigue'] >= 80) {
            $_SESSION['flash_error'] = 'Вы слишком устали! Отдохните дома.';
            header('Location: /game/dungeon');
            exit;
        }
        
        // Проверяем голод
        if ($character['hunger'] <= 20) {
            $_SESSION['flash_error'] = 'Вы голодны! Поешьте сначала.';
            header('Location: /game/dungeon');
            exit;
        }
        
        // Генерируем моба
        $mobs = ['Гоблин', 'Скелет', 'Орк', 'Зомби', 'Волк', 'Паук'];
        $mob = $mobs[array_rand($mobs)];
        
        // Генерируем награды
        $goldEarned = rand(10, 50);
        $expGained = rand(5, 20);
        
        // Шанс выпадения предметов
        $itemsDropped = [];
        if (rand(1, 100) <= 30) { // 30% шанс еды
            $foods = ['Хлеб', 'Мясо', 'Яблоко'];
            $foodIcons = ['🍞', '🍖', '🍎'];
            $idx = array_rand($foods);
            $itemsDropped[] = ['name' => $foods[$idx], 'icon' => $foodIcons[$idx], 'type' => 'food'];
        }
        
        if (rand(1, 100) <= 20) { // 20% шанс эссенции
            $itemsDropped[] = ['name' => 'Эссенция', 'icon' => '✨', 'type' => 'essence'];
        }
        
        // Обновляем персонажа
        $stmt = $db->prepare("
            UPDATE game_characters 
            SET gold = gold + ?, 
                experience = experience + ?,
                fatigue = LEAST(fatigue + 10, 100),
                hunger = GREATEST(hunger - 5, 0)
            WHERE user_id = ?
        ");
        $stmt->execute([$goldEarned, $expGained, $user['id']]);
        
        // Добавляем предметы в инвентарь
        foreach ($itemsDropped as $item) {
            $this->addToInventory($user['id'], $item['type'], $item['name'], $item['icon'], 1);
        }
        
        // Сохраняем лог
        $stmt = $db->prepare("
            INSERT INTO game_dungeon_logs (user_id, mob_name, gold_earned, items_dropped, experience_gained)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $user['id'], 
            $mob, 
            $goldEarned, 
            json_encode($itemsDropped),
            $expGained
        ]);
        
        // Проверяем уровень
        $this->checkLevelUp($user['id']);
        
        $msg = "Вы победили $mob! +$goldEarned золота, +$expGained опыта";
        if (!empty($itemsDropped)) {
            $msg .= ', выпали предметы!';
        }
        $_SESSION['flash_success'] = $msg;
        header('Location: /game/dungeon');
        exit;
    }
    
    // ==================== ВСПОМОГАТЕЛЬНЫЕ МЕТОДЫ ====================
    
    private function getCharacter(int $userId): ?array
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM game_characters WHERE user_id = ?");
        $stmt->execute([$userId]);
        $char = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($char) {
            $this->updateCharacterState($char);
            // Перезагружаем
            $stmt->execute([$userId]);
            return $stmt->fetch(\PDO::FETCH_ASSOC);
        }
        
        return null;
    }
    
    private function updateCharacterState(array &$character): void
    {
        $db = DB::getConnection();
        $userId = $character['user_id'];
        $lastActivity = strtotime($character['last_activity']);
        $now = time();
        $hoursPassed = max(0, ($now - $lastActivity) / 3600);
        
        if ($hoursPassed < 0.1) return; // Меньше 6 минут - не обновляем
        
        // Уменьшаем голод
        $hungerDecrease = (int)($hoursPassed * self::HUNGER_DECREASE_PER_HOUR);
        $newHunger = max(0, $character['hunger'] - $hungerDecrease);
        
        // Увеличиваем усталость
        $fatigueIncrease = (int)($hoursPassed * self::FATIGUE_INCREASE_PER_HOUR);
        $newFatigue = min(self::MAX_FATIGUE, $character['fatigue'] + $fatigueIncrease);
        
        $stmt = $db->prepare("
            UPDATE game_characters 
            SET hunger = ?, fatigue = ?, last_activity = NOW()
            WHERE user_id = ?
        ");
        $stmt->execute([$newHunger, $newFatigue, $userId]);
        
        $character['hunger'] = $newHunger;
        $character['fatigue'] = $newFatigue;
    }
    
    private function updateLocation(int $userId, string $location): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("UPDATE game_characters SET current_location = ? WHERE user_id = ?");
        $stmt->execute([$location, $userId]);
    }
    
    private function addToInventory(int $userId, string $type, string $name, string $icon, int $quantity): void
    {
        $db = DB::getConnection();
        
        // Проверяем есть ли уже такой предмет
        $stmt = $db->prepare("SELECT id, quantity FROM game_inventory WHERE user_id = ? AND item_type = ? AND item_name = ?");
        $stmt->execute([$userId, $type, $name]);
        $existing = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if ($existing) {
            $stmt = $db->prepare("UPDATE game_inventory SET quantity = quantity + ? WHERE id = ?");
            $stmt->execute([$quantity, $existing['id']]);
        } else {
            $stmt = $db->prepare("
                INSERT INTO game_inventory (user_id, item_type, item_name, item_icon, quantity)
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmt->execute([$userId, $type, $name, $icon, $quantity]);
        }
    }
    
    private function giveStarterItems(int $userId, string $class): void
    {
        // Даём стартовую еду
        $this->addToInventory($userId, 'food', 'Хлеб', '🍞', 5);
        $this->addToInventory($userId, 'food', 'Яблоко', '🍎', 3);
        
        // Даём стартовую кровать
        $db = DB::getConnection();
        $stmt = $db->prepare("
            INSERT INTO game_home_furniture (user_id, furniture_type, furniture_name, furniture_icon)
            VALUES (?, 'bed', 'Простая кровать', '🛏️')
        ");
        $stmt->execute([$userId]);
    }
    
    private function checkLevelUp(int $userId): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT level, experience FROM game_characters WHERE user_id = ?");
        $stmt->execute([$userId]);
        $char = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        $expNeeded = $char['level'] * 100; // 100 опыта за уровень
        
        if ($char['experience'] >= $expNeeded) {
            $stmt = $db->prepare("
                UPDATE game_characters 
                SET level = level + 1, experience = experience - ?
                WHERE user_id = ?
            ");
            $stmt->execute([$expNeeded, $userId]);
            
            $_SESSION['flash_success'] = '🎉 Поздравляем! Вы достигли ' . ($char['level'] + 1) . ' уровня!';
        }
    }
}
