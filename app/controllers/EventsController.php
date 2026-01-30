<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class EventsController extends Controller
{
    /**
     * Страница таймера событий
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        // Получаем все активные события
        $stmt = $db->query("
            SELECT * FROM game_events 
            WHERE is_active = 1 
            ORDER BY sort_order ASC, name ASC
        ");
        $events = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        View::render('events/index', [
            'title' => 'Таймер событий',
            'events' => $events,
        ]);
    }
    
    /**
     * API: Получить текущее состояние событий (для AJAX)
     */
    public function api(): void
    {
        header('Content-Type: application/json');
        
        $db = DB::getConnection();
        
        $stmt = $db->query("
            SELECT * FROM game_events 
            WHERE is_active = 1 
            ORDER BY sort_order ASC, name ASC
        ");
        $events = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        echo json_encode(['events' => $events], JSON_UNESCAPED_UNICODE);
    }
}
