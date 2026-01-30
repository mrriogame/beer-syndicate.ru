<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class AchievementsController extends Controller
{
    public function index(): void
    {
        // Получаем текущего пользователя
        $user = $this->requireLogin();

        $db = DB::getConnection();

        // Определяем качество достижений, по умолчанию 'all'
        $quality = $_GET['quality'] ?? 'all';
        $allowed = ['all','common','rare','epic','legendary'];
        if (!in_array($quality, $allowed, true)) {
            $quality = 'all';
        }

        // SQL-запрос для получения достижений
        $sql = "
            SELECT a.*, 
                   ua.user_id IS NOT NULL AS has_it,
                   ua.is_pinned
            FROM achievements a
            LEFT JOIN user_achievements ua 
              ON ua.achievement_id = a.id AND ua.user_id = :uid
        ";
        $params = ['uid' => $user['id']];

        if ($quality !== 'all') {
            $sql .= " WHERE a.quality = :q";
            $params['q'] = $quality;
        }

        $sql .= " ORDER BY a.quality DESC, a.name ASC";

        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        
        $achievements = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('achievements/index', [
            'title'        => 'Достижения',
            'achievements' => $achievements,
            'quality'      => $quality,
        ]);
    }

    public function pin(): void
    {
        $user = $this->requireLogin();

        $achievementId = (int)($_POST['achievement_id'] ?? 0);
        if (!$achievementId) {
            header('Location: /achievements');
            exit;
        }

        $db = DB::getConnection();

        // Проверяем, что достижение есть у пользователя
        $stmt = $db->prepare("SELECT id FROM user_achievements WHERE user_id = :uid AND achievement_id = :aid");
        $stmt->execute(['uid' => $user['id'], 'aid' => $achievementId]);
        $ua = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$ua) {
            // Достижение не выдано пользователю - нельзя закрепить
            $_SESSION['flash_error'] = 'Это достижение вам не выдано.';
            header('Location: /achievements');
            exit;
        }

        // Проверим, что закреплено не более 5 достижений
        $stmt = $db->prepare("SELECT COUNT(*) FROM user_achievements WHERE user_id = :uid AND is_pinned = 1");
        $stmt->execute(['uid' => $user['id']]);
        $countPinned = (int)$stmt->fetchColumn();
        if ($countPinned >= 5) {
            $_SESSION['flash_error'] = 'Можно закрепить не более 5 достижений.';
            header('Location: /achievements');
            exit;
        }

        // Закрепляем достижение
        $stmt = $db->prepare("UPDATE user_achievements SET is_pinned = 1 WHERE id = :id");
        $stmt->execute(['id' => $ua['id']]);

        header('Location: /achievements');
        exit;
    }

    public function unpin(): void
    {
        $user = $this->requireLogin();

        $achievementId = (int)($_POST['achievement_id'] ?? 0);
        if (!$achievementId) {
            header('Location: /achievements');
            exit;
        }

        $db = DB::getConnection();
        $stmt = $db->prepare("
            UPDATE user_achievements
            SET is_pinned = 0
            WHERE user_id = :uid AND achievement_id = :aid
        ");
        $stmt->execute(['uid' => $user['id'], 'aid' => $achievementId]);

        header('Location: /achievements');
        exit;
    }
}
