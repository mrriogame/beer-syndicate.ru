<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class AdminAchievementsController extends Controller
{

    /* === Список достижений === */
    public function index(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $stmt = $db->query("SELECT * FROM achievements ORDER BY quality DESC, name ASC");
        $achievements = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/achievements/index', [
            'title'        => 'Достижения',
            'achievements' => $achievements,
        ]);
    }

    public function createForm(): void
    {
        $this->requireAdmin();
        $this->view('admin/achievements/form', [
            'title' => 'Новое достижение',
            'mode'  => 'create',
        ]);
    }

    public function createPost(): void
    {
        $this->requireAdmin();

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $quality     = $_POST['quality'] ?? 'common';

        if ($name === '' || $description === '') {
            $_SESSION['flash_error'] = 'Название и описание обязательны.';
            header('Location: /admin/achievements/create');
            exit;
        }

        $iconPath = $this->handleIconUpload();

        $db = DB::getConnection();
        $stmt = $db->prepare("
            INSERT INTO achievements (name, description, quality, icon_path)
            VALUES (:name, :description, :quality, :icon_path)
        ");
        $stmt->execute([
            'name'        => $name,
            'description' => $description,
            'quality'     => $quality,
            'icon_path'   => $iconPath,
        ]);

        header('Location: /admin/achievements');
        exit;
    }

    public function editForm(): void
    {
        $this->requireAdmin();
        $id = (int)($_GET['id'] ?? 0);

        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT * FROM achievements WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $achievement = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$achievement) {
            header('Location: /admin/achievements');
            exit;
        }

        $this->view('admin/achievements/form', [
            'title'       => 'Редактировать достижение',
            'mode'        => 'edit',
            'achievement' => $achievement,
        ]);
    }

    public function editPost(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $quality     = $_POST['quality'] ?? 'common';

        if ($name === '' || $description === '') {
            $_SESSION['flash_error'] = 'Название и описание обязательны.';
            header('Location: /admin/achievements/edit?id=' . $id);
            exit;
        }

        $db = DB::getConnection();

        $iconPath = null;
        if (!empty($_FILES['icon']['name'])) {
            $iconPath = $this->handleIconUpload();
        }

        if ($iconPath) {
            $stmt = $db->prepare("
                UPDATE achievements
                SET name = :name,
                    description = :description,
                    quality = :quality,
                    icon_path = :icon_path
                WHERE id = :id
            ");
            $stmt->execute([
                'name'        => $name,
                'description' => $description,
                'quality'     => $quality,
                'icon_path'   => $iconPath,
                'id'          => $id,
            ]);
        } else {
            $stmt = $db->prepare("
                UPDATE achievements
                SET name = :name,
                    description = :description,
                    quality = :quality
                WHERE id = :id
            ");
            $stmt->execute([
                'name'        => $name,
                'description' => $description,
                'quality'     => $quality,
                'id'          => $id,
            ]);
        }

        header('Location: /admin/achievements');
        exit;
    }

    public function deletePost(): void
    {
        $this->requireAdmin();
        $id = (int)($_POST['id'] ?? 0);
        if (!$id) {
            header('Location: /admin/achievements');
            exit;
        }

        $db = DB::getConnection();
        $stmt = $db->prepare("DELETE FROM achievements WHERE id = :id");
        $stmt->execute(['id' => $id]);

        header('Location: /admin/achievements');
        exit;
    }

    private function handleIconUpload(): string
    {
        if (empty($_FILES['icon']) || $_FILES['icon']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Нужно загрузить иконку достижения.';
            header('Location: /admin/achievements');
            exit;
        }

        $file = $_FILES['icon'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed, true)) {
            $_SESSION['flash_error'] = 'Недопустимый формат иконки.';
            header('Location: /admin/achievements');
            exit;
        }

        $dir = BASE_PATH . '/public/images/achievements';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $filename = 'ach_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        $path = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            $_SESSION['flash_error'] = 'Не удалось сохранить иконку.';
            header('Location: /admin/achievements');
            exit;
        }

        return '/public/images/achievements/' . $filename;
    }

    /* === Назначение достижений пользователям === */

    public function userAchievementsForm(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $usersStmt = $db->query("SELECT id, nickname, email, guild_role, beer_liters FROM users ORDER BY nickname ASC");
        $users = $usersStmt->fetchAll(\PDO::FETCH_ASSOC);

        $achStmt = $db->query("SELECT id, name, quality FROM achievements ORDER BY quality DESC, name ASC");
        $achievements = $achStmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/achievements/users', [
            'title'        => 'Достижения пользователей',
            'users'        => $users,
            'achievements' => $achievements,
        ]);
    }

    /**
     * Обзор: у кого какие достижения
     */
    public function overview(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        // Получаем всех пользователей с достижениями
        $stmt = $db->query("
            SELECT u.id, u.nickname, u.email, u.avatar_path
            FROM users u
            WHERE EXISTS (
                SELECT 1 FROM user_achievements ua WHERE ua.user_id = u.id
            )
            ORDER BY u.nickname ASC
        ");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Для каждого пользователя получаем его достижения
        $usersWithAchievements = [];
        foreach ($users as $user) {
            $stmt = $db->prepare("
                SELECT a.*
                FROM achievements a
                JOIN user_achievements ua ON a.id = ua.achievement_id
                WHERE ua.user_id = :uid
                ORDER BY a.quality DESC, a.name ASC
            ");
            $stmt->execute(['uid' => $user['id']]);
            $achievements = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            $usersWithAchievements[] = [
                'id' => $user['id'],
                'nickname' => $user['nickname'],
                'email' => $user['email'],
                'avatar_path' => $user['avatar_path'],
                'achievements' => $achievements,
            ];
        }

        $this->view('admin/achievements/overview', [
            'title' => 'Обзор достижений',
            'usersWithAchievements' => $usersWithAchievements,
        ]);
    }

    public function assignAchievement(): void
    {
        $this->requireAdmin();
        $userId        = (int)($_POST['user_id'] ?? 0);
        $achievementId = (int)($_POST['achievement_id'] ?? 0);

        if (!$userId || !$achievementId) {
            header('Location: /admin/achievements/users');
            exit;
        }

        $db = DB::getConnection();
        $stmt = $db->prepare("
            INSERT IGNORE INTO user_achievements (user_id, achievement_id, is_pinned)
            VALUES (:uid, :aid, 0)
        ");
        $stmt->execute(['uid' => $userId, 'aid' => $achievementId]);

        header('Location: /admin/achievements/users');
        exit;
    }

    public function revokeAchievement(): void
    {
        $this->requireAdmin();
        $userId        = (int)($_POST['user_id'] ?? 0);
        $achievementId = (int)($_POST['achievement_id'] ?? 0);

        if (!$userId || !$achievementId) {
            header('Location: /admin/achievements/users');
            exit;
        }

        $db = DB::getConnection();
        $stmt = $db->prepare("
            DELETE FROM user_achievements
            WHERE user_id = :uid AND achievement_id = :aid
        ");
        $stmt->execute(['uid' => $userId, 'aid' => $achievementId]);

        header('Location: /admin/achievements/users');
        exit;
    }

    /* === ВАЛЮТА: начисление литров пива === */

    public function currencyForm(): void
    {
        $this->requireAdmin();
        $db = DB::getConnection();

        $stmt = $db->query("SELECT id, nickname, email, beer_liters FROM users ORDER BY nickname ASC");
        $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('admin/currency', [
            'title' => 'Валюта (литры пива)',
            'users' => $users,
        ]);
    }

    public function currencyPost(): void
    {
        $this->requireAdmin();

        $userId = (int)($_POST['user_id'] ?? 0);
        $delta  = (int)($_POST['delta'] ?? 0);

        if (!$userId || $delta === 0) {
            header('Location: /admin/currency');
            exit;
        }

        $db = DB::getConnection();

        $stmt = $db->prepare("
            UPDATE users
            SET beer_liters = GREATEST(beer_liters + :delta, 0)
            WHERE id = :id
        ");
        $stmt->execute([
            'delta' => $delta,
            'id'    => $userId,
        ]);

        header('Location: /admin/currency');
        exit;
    }
}
