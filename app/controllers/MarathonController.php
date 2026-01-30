<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class MarathonController extends Controller
{
    // Квесты марафона с наградами и подсказками (Неделя 3)
    private array $quests = [
        1 => ['name' => 'Выполнить задание «Чистота и порядок» в Долине цветущих прудов (берется у Няни-руру).', 'tokens' => 1, 'hint' => 'Квест берётся у НПС Няня-руру в Долине цветущих прудов.'],
        2 => ['name' => 'Выполнить задание «Книжные обложки» (сдать сыромятную кожу по заданию на досках объявлений региональных общин).', 'tokens' => 1, 'hint' => 'Берётся на локациях: Махадеби, Поющая земля, Саванна, Рокочущие перевалы.'],
        3 => ['name' => 'Выполнить задание «Охота на крупную дичь» (берется у Левика в Сокрытой долине).', 'tokens' => 1, 'hint' => 'Убить космача, квест взять в Сокрытке, Зимний Очаг.'],
        4 => ['name' => 'Выполнить задание «Взгляд слепца» (берется у Кальсберка на Сверкающем побережье).', 'tokens' => 2, 'hint' => 'Квест берётся у НПС Кальсберк на Сверкающем побережье.'],
        5 => ['name' => 'Выполнить задание «Разгром призрачного легиона» (выполняется в процессе закрытия цепочки заданий события «Призрачный легион»).', 'tokens' => 2, 'hint' => 'Выполняется при закрытии цепочки события "Призрачный легион".'],
        6 => ['name' => 'Выполнить задание «Преграда на пути» (берется у Пересмешницы в подземелье «Сады наслаждений»).', 'tokens' => 2, 'hint' => 'Квест берётся у НПС Пересмешница внутри инстанса "Сады наслаждений".'],
        7 => ['name' => 'Выполнить задание «Разыскивается: О\'Карф (героич.)» (выдается при заходе в подземелье «Копи Пронизывающего Ветра» на героическом уровне сложности).', 'tokens' => 2, 'hint' => 'Квест выдаётся автоматически при входе в "Копи Пронизывающего Ветра" на героике.'],
        8 => ['name' => 'Выполнить задание «Фермерские сундучки со всякой всячиной» II (передать фермерские сундучки председателю совета общины Бездны или Солнечных полей).', 'tokens' => 2, 'hint' => 'Продолжение квеста на фермерские сундучки. Сдаётся председателю совета общины.'],
        9 => ['name' => 'Выполнить задание «Фермерские сундучки со всякой всячиной» I (передать фермерские сундучки председателю совета общины Бездны или Солнечных полей).', 'tokens' => 2, 'hint' => 'Квест на фермерские сундучки. Сдаётся председателю совета общины Бездны или Солнечных полей.'],
        10 => ['name' => 'Выполнить задание «Орды Сангемара» (берется у исследовательницы Эрнарда на Сверкающем побережье по средам и субботам).', 'tokens' => 4, 'hint' => 'Квест доступен только в СР и СБ. Берётся у исследовательницы Эрнарда на Сверкающем побережье.'],
        11 => ['name' => 'Выполнить задание «Садовые работы» (берется у фей в Саду Матери).', 'tokens' => 4, 'hint' => 'Квест берётся у фей в инстансе "Сад Матери".'],
        12 => ['name' => 'Выполнить задание «Лицензия на убийство: иферийцы» (приобретается у торговца полезными мелочами).', 'tokens' => 4, 'hint' => 'Лицензия покупается у торговца полезными мелочами.'],
        13 => ['name' => 'Выполнить задание «Советник Кириоса» (выдается автоматически в начале сражения с Анталлоном в Солнечных полях всем героям поблизости).', 'tokens' => 4, 'hint' => 'Квест выдаётся автоматически при начале сражения с Анталлоном в Солнечных полях.'],
        14 => ['name' => 'Выполнить задание «Бой с тенью» (можно взять у агентов Щ.И.Т.а в убежище на Ирамийском хребте или в Зимнем очаге в Сокрытой долине).', 'tokens' => 5, 'hint' => 'Квест берётся у агентов Щ.И.Т.а в убежище на Ирамийском хребте или в Зимнем очаге в Сокрытой долине.'],
    ];
    
    // Дата окончания текущей недели (следующий четверг)
    private function getWeekEnd(): \DateTime
    {
        $now = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));
        $dayOfWeek = (int)$now->format('N'); // 1=Пн, 4=Чт
        
        if ($dayOfWeek < 4) {
            // До четверга - конец в этот четверг
            $daysUntilThursday = 4 - $dayOfWeek;
        } else {
            // Четверг или после - конец в следующий четверг
            $daysUntilThursday = 4 + (7 - $dayOfWeek);
        }
        
        $end = clone $now;
        $end->modify("+{$daysUntilThursday} days");
        $end->setTime(10, 0, 0); // 10:00 МСК - обычно обновление
        
        return $end;
    }
    
    // Начало текущей недели марафона
    private function getWeekStart(): string
    {
        $now = new \DateTime('now', new \DateTimeZone('Europe/Moscow'));
        $dayOfWeek = (int)$now->format('N');
        
        if ($dayOfWeek >= 4) {
            // Четверг или после - неделя началась в этот четверг
            $daysFromThursday = $dayOfWeek - 4;
        } else {
            // До четверга - неделя началась в прошлый четверг
            $daysFromThursday = $dayOfWeek + 3;
        }
        
        $start = clone $now;
        $start->modify("-{$daysFromThursday} days");
        return $start->format('Y-m-d');
    }
    
    public function index(): void
    {
        $user = $_SESSION['user'] ?? null;
        $quests = $this->quests;
        $weekEndDate = $this->getWeekEnd();
        $weekEnd = $weekEndDate->format('c'); // ISO формат для JS
        $weekStart = $this->getWeekStart();
        
        $totalTokens = 0;
        $completedToday = [];
        $history = [];
        
        if ($user) {
            $db = DB::getConnection();
            
            // Получаем общий прогресс
            $stmt = $db->prepare("SELECT total_tokens FROM marathon_progress WHERE user_id = ? AND week_start = ?");
            $stmt->execute([$user['id'], $weekStart]);
            $progress = $stmt->fetch(\PDO::FETCH_ASSOC);
            $totalTokens = $progress['total_tokens'] ?? 0;
            
            // Получаем выполненные сегодня квесты
            $today = (new \DateTime('now', new \DateTimeZone('Europe/Moscow')))->format('Y-m-d');
            $stmt = $db->prepare("SELECT quest_id FROM marathon_completed WHERE user_id = ? AND completed_date = ?");
            $stmt->execute([$user['id'], $today]);
            $completedToday = array_column($stmt->fetchAll(\PDO::FETCH_ASSOC), 'quest_id');
            
            // История за эту неделю (только выполненные, не отменённые)
            $stmt = $db->prepare("
                SELECT quest_id, quest_name, tokens, action, DATE(created_at) as completed_date, created_at 
                FROM marathon_history 
                WHERE user_id = ? AND created_at >= ? AND action = 'complete'
                ORDER BY created_at DESC 
                LIMIT 50
            ");
            $stmt->execute([$user['id'], $weekStart]);
            $history = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        }
        
        $isAdmin = $user && (($user['role'] ?? '') === 'admin');
        
        // Рендерим напрямую без layout (как Wiki)
        require __DIR__ . '/../views/marathon/index.php';
    }
    
    public function toggle(): void
    {
        header('Content-Type: application/json');
        
        $user = $_SESSION['user'] ?? null;
        if (!$user) {
            echo json_encode(['error' => 'Необходимо авторизоваться']);
            return;
        }
        
        $questId = (int)($_POST['quest_id'] ?? 0);
        if (!isset($this->quests[$questId])) {
            echo json_encode(['error' => 'Квест не найден']);
            return;
        }
        
        $quest = $this->quests[$questId];
        $db = DB::getConnection();
        $today = (new \DateTime('now', new \DateTimeZone('Europe/Moscow')))->format('Y-m-d');
        $weekStart = $this->getWeekStart();
        
        // Проверяем, выполнен ли уже сегодня
        $stmt = $db->prepare("SELECT id FROM marathon_completed WHERE user_id = ? AND quest_id = ? AND completed_date = ?");
        $stmt->execute([$user['id'], $questId, $today]);
        $exists = $stmt->fetch();
        
        if ($exists) {
            // Отменяем выполнение - удаляем из completed
            $stmt = $db->prepare("DELETE FROM marathon_completed WHERE user_id = ? AND quest_id = ? AND completed_date = ?");
            $stmt->execute([$user['id'], $questId, $today]);
            
            // Уменьшаем жетоны
            $stmt = $db->prepare("UPDATE marathon_progress SET total_tokens = GREATEST(0, total_tokens - ?) WHERE user_id = ? AND week_start = ?");
            $stmt->execute([$quest['tokens'], $user['id'], $weekStart]);
            
            // Удаляем из истории (последнюю запись о выполнении этого квеста сегодня)
            $stmt = $db->prepare("DELETE FROM marathon_history WHERE id = (SELECT id FROM (SELECT id FROM marathon_history WHERE user_id = ? AND quest_id = ? AND action = 'complete' AND DATE(created_at) = ? ORDER BY id DESC LIMIT 1) as tmp)");
            $stmt->execute([$user['id'], $questId, $today]);
            
            $action = 'uncompleted';
        } else {
            // Отмечаем выполненным
            $stmt = $db->prepare("INSERT INTO marathon_completed (user_id, quest_id, tokens_earned, completed_date) VALUES (?, ?, ?, ?)");
            $stmt->execute([$user['id'], $questId, $quest['tokens'], $today]);
            
            // Увеличиваем жетоны (или создаём запись)
            $stmt = $db->prepare("
                INSERT INTO marathon_progress (user_id, total_tokens, week_start) VALUES (?, ?, ?)
                ON DUPLICATE KEY UPDATE total_tokens = total_tokens + ?
            ");
            $stmt->execute([$user['id'], $quest['tokens'], $weekStart, $quest['tokens']]);
            
            // Добавляем в историю
            $stmt = $db->prepare("INSERT INTO marathon_history (user_id, quest_id, quest_name, tokens, action) VALUES (?, ?, ?, ?, 'complete')");
            $stmt->execute([$user['id'], $questId, $quest['name'], $quest['tokens']]);
            
            $action = 'completed';
        }
        
        // Получаем обновлённое количество жетонов
        $stmt = $db->prepare("SELECT total_tokens FROM marathon_progress WHERE user_id = ? AND week_start = ?");
        $stmt->execute([$user['id'], $weekStart]);
        $newTotal = $stmt->fetchColumn() ?: 0;
        
        echo json_encode([
            'success' => true,
            'action' => $action,
            'questId' => $questId,
            'tokens' => $quest['tokens'],
            'totalTokens' => (int)$newTotal,
            'questName' => $quest['name'],
            'timestamp' => date('d.m H:i'),
        ]);
    }
}
