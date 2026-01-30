<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class ProfileController extends Controller
{
    /**
     * /profile — просто редиректит на /profile/{id текущего пользователя}
     */
    public function index(): void
    {
        $this->requireLogin();
        $sessionUser = $this->currentUser();

        header('Location: /profile/' . (int)$sessionUser['id']);
        exit;
    }

    /**
     * Профиль по ID.
     * Если это владелец — показываем "личный кабинет".
     * Если чужой/гость — публичный профиль.
     */
    public function public(int $id): void
    {
        $db = DB::getConnection();

        // Находим пользователя
        $stmt = $db->prepare("
            SELECT id, email, nickname, ingame_nick, guild_role, avatar_path, beer_liters
            FROM users
            WHERE id = :id
        ");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$user) {
            header('Location: /');
            exit;
        }

        // Закреплённые достижения
        $stmt = $db->prepare("
            SELECT a.id, a.name, a.icon_path, a.quality, a.description
            FROM user_achievements ua
            JOIN achievements a ON a.id = ua.achievement_id
            WHERE ua.user_id = :uid AND ua.is_pinned = 1
            ORDER BY ua.id ASC
            LIMIT 5
        ");
        $stmt->execute(['uid' => $id]);
        $pinned = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // ------ НОВОЕ: стена профиля (посты + комментарии) ------

        // Загружаем посты на стене пользователя
        $stmt = $db->prepare("
            SELECT p.*, u.nickname AS author_nick
            FROM wall_posts p
            JOIN users u ON u.id = p.user_id
            WHERE p.user_id = :uid
            ORDER BY p.created_at DESC
            LIMIT 50
        ");
        $stmt->execute(['uid' => $id]);
        $posts = $stmt->fetchAll(\PDO::FETCH_ASSOC);

        // Загружаем комментарии ко всем этим постам
        $commentsByPost = [];

        if (!empty($posts)) {
            $postIds = array_column($posts, 'id');
            $in = implode(',', array_fill(0, count($postIds), '?'));

            $stmt = $db->prepare("
                SELECT c.*, u.nickname AS author_nick, u.avatar_path
                FROM wall_comments c
                JOIN users u ON u.id = c.user_id
                WHERE c.post_id IN ($in)
                ORDER BY c.created_at ASC
            ");
            $stmt->execute($postIds);
            $comments = $stmt->fetchAll(\PDO::FETCH_ASSOC);

            foreach ($comments as $comment) {
                $commentsByPost[$comment['post_id']][] = $comment;
            }
        }

        // --------------------------------------------------------

        // Определяем, владелец ли это
        $isOwner = false;
        if (!empty($_SESSION['user']) && (int)$_SESSION['user']['id'] === (int)$id) {
            $isOwner = true;
        }

        if ($isOwner) {
            // Показываем полноценно личный кабинет
            $this->view('profile/index', [
                'title'          => 'Личный кабинет',
                'user'           => $user,
                'pinned'         => $pinned,
                'isOwner'        => true,
                // данные для стены
                'posts'          => $posts,
                'commentsByPost' => $commentsByPost,
            ]);
        } else {
            // Публичный просмотр
            $this->view('profile/public', [
                'title'          => 'Профиль игрока',
                'user'           => $user,
                'pinned'         => $pinned,
                'isOwner'        => false,
                // данные для стены (чужой/гость всё равно видит посты)
                'posts'          => $posts,
                'commentsByPost' => $commentsByPost,
            ]);
        }
    }

    /**
     * Загрузка аватарки для владельца профиля
     */
    public function uploadAvatar(): void
    {
        $this->requireLogin();
        $sessionUser = $this->currentUser();

        if (empty($_FILES['avatar']) || $_FILES['avatar']['error'] !== UPLOAD_ERR_OK) {
            $_SESSION['flash_error'] = 'Ошибка загрузки файла.';
            header('Location: /profile/' . (int)$sessionUser['id']);
            exit;
        }

        $file = $_FILES['avatar'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg','jpeg','png','gif','webp'];

        if (!in_array($ext, $allowed, true)) {
            $_SESSION['flash_error'] = 'Недопустимый формат изображения.';
            header('Location: /profile/' . (int)$sessionUser['id']);
            exit;
        }

        if ($file['size'] > 2 * 1024 * 1024) {
            $_SESSION['flash_error'] = 'Файл слишком большой (максимум 2 МБ).';
            header('Location: /profile/' . (int)$sessionUser['id']);
            exit;
        }

        $dir = BASE_PATH . '/public/avatars';
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        // Получаем текущую аватарку из базы для удаления
        $db = DB::getConnection();
        $stmt = $db->prepare("SELECT avatar_path FROM users WHERE id = :id");
        $stmt->execute(['id' => $sessionUser['id']]);
        $oldAvatar = $stmt->fetchColumn();

        $filename = 'user_' . $sessionUser['id'] . '_' . time() . '.' . $ext;
        $path = $dir . '/' . $filename;

        if (!move_uploaded_file($file['tmp_name'], $path)) {
            $_SESSION['flash_error'] = 'Не удалось сохранить файл.';
            header('Location: /profile/' . (int)$sessionUser['id']);
            exit;
        }

        $publicPath = '/public/avatars/' . $filename;

        $stmt = $db->prepare("UPDATE users SET avatar_path = :avatar WHERE id = :id");
        $stmt->execute([
            'avatar' => $publicPath,
            'id'     => $sessionUser['id'],
        ]);

        // Удаляем старую аватарку, если она существует
        if ($oldAvatar && $oldAvatar !== $publicPath) {
            $oldFilePath = BASE_PATH . $oldAvatar;
            if (file_exists($oldFilePath) && is_file($oldFilePath)) {
                @unlink($oldFilePath);
            }
        }

        $_SESSION['user']['avatar_path'] = $publicPath;

        header('Location: /profile/' . (int)$sessionUser['id']);
        exit;
    }
}
