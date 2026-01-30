<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class AdminEventsController extends Controller
{
    public function __construct()
    {
        if (empty($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
            header('Location: /'); exit;
        }
    }
    
    public function index(): void
    {
        $db = DB::getConnection();
        $events = $db->query("SELECT * FROM game_events ORDER BY category, sort_order, name")->fetchAll(\PDO::FETCH_ASSOC);
        View::render('admin/events/index', ['title' => 'Управление событиями', 'events' => $events]);
    }
    
    public function create(): void
    {
        View::render('admin/events/form', ['title' => 'Добавить событие', 'event' => null]);
    }
    
    public function store(): void
    {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? 'battle';
        $icon = $_POST['icon'] ?? '⚔️';
        $color = $_POST['color'] ?? '#e74c3c';
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $schedule = $this->parseScheduleFromPost();
        
        if (empty($name)) {
            $_SESSION['flash_error'] = 'Название обязательно';
            header('Location: /admin/events/create'); exit;
        }
        
        $db = DB::getConnection();
        $stmt = $db->prepare("INSERT INTO game_events (name, category, schedule, icon, color, is_active, sort_order) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $category, json_encode($schedule), $icon, $color, $isActive, $sortOrder]);
        
        $_SESSION['flash_success'] = 'Событие добавлено';
        header('Location: /admin/events'); exit;
    }
    
    public function edit(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM game_events WHERE id = ?");
        $stmt->execute([$id]);
        $event = $stmt->fetch(\PDO::FETCH_ASSOC);
        if (!$event) { header('Location: /admin/events'); exit; }
        $event['schedule'] = json_decode($event['schedule'], true) ?: [];
        View::render('admin/events/form', ['title' => 'Редактировать событие', 'event' => $event]);
    }
    
    public function update(int $id): void
    {
        $name = trim($_POST['name'] ?? '');
        $category = $_POST['category'] ?? 'battle';
        $icon = $_POST['icon'] ?? '⚔️';
        $color = $_POST['color'] ?? '#e74c3c';
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $schedule = $this->parseScheduleFromPost();
        
        $db = DB::getConnection();
        $stmt = $db->prepare("UPDATE game_events SET name=?, category=?, schedule=?, icon=?, color=?, is_active=?, sort_order=? WHERE id=?");
        $stmt->execute([$name, $category, json_encode($schedule), $icon, $color, $isActive, $sortOrder, $id]);
        
        $_SESSION['flash_success'] = 'Событие обновлено';
        header('Location: /admin/events'); exit;
    }
    
    public function delete(int $id): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM game_events WHERE id = ?");
        $stmt->execute([$id]);
        $_SESSION['flash_success'] = 'Событие удалено';
        header('Location: /admin/events'); exit;
    }
    
    private function parseScheduleFromPost(): array
    {
        $schedule = [];
        $starts = $_POST['slot_start'] ?? [];
        $ends = $_POST['slot_end'] ?? [];
        $daysArray = $_POST['slot_days'] ?? [];
        
        foreach ($starts as $i => $start) {
            if (empty($start) || empty($ends[$i])) continue;
            $days = isset($daysArray[$i]) ? array_map('intval', $daysArray[$i]) : [1,2,3,4,5,6,7];
            $schedule[] = ['start' => $start, 'end' => $ends[$i], 'days' => $days];
        }
        return $schedule;
    }
}
