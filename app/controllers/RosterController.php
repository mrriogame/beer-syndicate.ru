<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;
use App\Core\View;

class RosterController extends Controller
{
    /**
     * Иерархия ролей (чем меньше число, тем выше ранг)
     */
    private const ROLE_PRIORITY = [
        'Пивной Барон (Глава Ги)' => 1,
        'Пивной Барон' => 1,
        'Пивозавр' => 2,
        'Подпивас' => 3,
        'Алкаш' => 4,
        'Пивусик' => 5,
        'Гость гильдии' => 10, // Гости внизу
    ];
    
    /**
     * Роли которые скрыты из состава
     */
    private const HIDDEN_ROLES = [
        'Тестер',
    ];

    /**
     * Страница состава гильдии
     */
    public function index(): void
    {
        $db = DB::getConnection();
        
        // Получаем всех активных пользователей
        $stmt = $db->query("
            SELECT id, nickname, ingame_nick, avatar_path, guild_role
            FROM users
            WHERE status = 'active'
            ORDER BY nickname ASC
        ");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
        
        // Фильтруем скрытые роли (Тестер)
        $users = array_filter($users, function($user) {
            $role = $user['guild_role'] ?? '';
            foreach (self::HIDDEN_ROLES as $hiddenRole) {
                if (stripos($role, $hiddenRole) !== false) {
                    return false;
                }
            }
            return true;
        });
        
        // Сортируем по приоритету роли
        usort($users, function($a, $b) {
            $priorityA = $this->getRolePriority($a['guild_role']);
            $priorityB = $this->getRolePriority($b['guild_role']);
            
            if ($priorityA === $priorityB) {
                // При одинаковом ранге сортируем по нику
                return strcasecmp($a['nickname'] ?? $a['ingame_nick'], $b['nickname'] ?? $b['ingame_nick']);
            }
            
            return $priorityA - $priorityB;
        });
        
        // Группируем по ролям для отображения
        $groupedUsers = [];
        foreach ($users as $user) {
            $role = $user['guild_role'] ?: 'Без роли';
            if (!isset($groupedUsers[$role])) {
                $groupedUsers[$role] = [];
            }
            $groupedUsers[$role][] = $user;
        }
        
        // Сортируем группы по приоритету
        uksort($groupedUsers, function($a, $b) {
            return $this->getRolePriority($a) - $this->getRolePriority($b);
        });
        
        View::render('roster/index', [
            'title' => 'Состав гильдии',
            'groupedUsers' => $groupedUsers,
            'totalMembers' => count($users),
        ]);
    }
    
    /**
     * Получить приоритет роли
     */
    private function getRolePriority(?string $role): int
    {
        if (!$role) {
            return 999;
        }
        
        // Проверяем точное совпадение
        if (isset(self::ROLE_PRIORITY[$role])) {
            return self::ROLE_PRIORITY[$role];
        }
        
        // Проверяем частичное совпадение (на случай вариаций)
        foreach (self::ROLE_PRIORITY as $roleName => $priority) {
            if (stripos($role, $roleName) !== false || stripos($roleName, $role) !== false) {
                return $priority;
            }
        }
        
        return 999;
    }
}
