<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class WallController extends Controller
{
    /**
     * Вспомогательный редирект на профиль владельца поста по id поста.
     */
    private function redirectToPostProfile(int $postId): void
    {
        $db = DB::getConnection();
        $stmt = $db->prepare('SELECT user_id FROM wall_posts WHERE id = :id');
        $stmt->execute(['id' => $postId]);
        $post = $stmt->fetch(\PDO::FETCH_ASSOC);

        if ($post) {
            $profileId = (int)$post['user_id'];
            header('Location: /profile/' . $profileId . '#wall');
        } else {
            header('Location: /');
        }
        exit;
    }

    /**
     * Публикация поста на своей стене (–1л пива).
     * POST /wall/add
     */
    public function addPost(): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /profile/' . $userId . '#wall');
            exit;
        }

        $text = trim($_POST['text'] ?? '');

        if ($text === '') {
            $_SESSION['flash_error'] = 'Пост не может быть пустым.';
            header('Location: /profile/' . $userId . '#wall');
            exit;
        }

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            // Списываем 1л пива
            $stmt = $db->prepare('
                UPDATE users
                SET beer_liters = beer_liters - 1
                WHERE id = :id AND beer_liters >= 1
            ');
            $stmt->execute(['id' => $userId]);

            if ($stmt->rowCount() === 0) {
                $db->rollBack();
                $_SESSION['flash_error'] = 'Недостаточно литров пива для публикации поста (нужен 1л).';
                header('Location: /profile/' . $userId . '#wall');
                exit;
            }

            // Сохраняем пост
            $stmt = $db->prepare('
                INSERT INTO wall_posts (user_id, text)
                VALUES (:uid, :text)
            ');
            $stmt->execute([
                'uid'  => $userId,
                'text' => $text,
            ]);

            $db->commit();
            $_SESSION['flash_success'] = 'Пост опубликован (–1л пива).';
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash_error'] = 'Ошибка при сохранении поста.';
        }

        header('Location: /profile/' . $userId . '#wall');
        exit;
    }

    /**
     * Комментарий к посту.
     * POST /wall/{id}
     * id = post_id
     */
    public function addComment(int $postId): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        $text = trim($_POST['text'] ?? '');

        if ($text === '') {
            $_SESSION['flash_error'] = 'Комментарий не может быть пустым.';
            $this->redirectToPostProfile($postId);
        }

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            $stmt = $db->prepare('SELECT user_id FROM wall_posts WHERE id = :id');
            $stmt->execute(['id' => $postId]);
            $post = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$post) {
                $db->rollBack();
                header('Location: /');
                exit;
            }

            $profileId = (int)$post['user_id'];

            $stmt = $db->prepare('
                INSERT INTO wall_comments (post_id, user_id, text)
                VALUES (:pid, :uid, :text)
            ');
            $stmt->execute([
                'pid'  => $postId,
                'uid'  => $userId,
                'text' => $text,
            ]);

            $stmt = $db->prepare('
                UPDATE wall_posts
                SET comments_count = comments_count + 1
                WHERE id = :id
            ');
            $stmt->execute(['id' => $postId]);

            $db->commit();

            header('Location: /profile/' . $profileId . '#wall');
            exit;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $_SESSION['flash_error'] = 'Ошибка при добавлении комментария.';
            $this->redirectToPostProfile($postId);
        }
    }

    /**
     * Лайк поста (+2л автору, без самолайка).
     * POST /wall/{id}/like
     * id = post_id
     */
    public function like(int $postId): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            // Узнаём автора поста
            $stmt = $db->prepare('SELECT user_id FROM wall_posts WHERE id = :id');
            $stmt->execute(['id' => $postId]);
            $post = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$post) {
                $db->rollBack();
                header('Location: /');
                exit;
            }

            $authorId = (int)$post['user_id'];

            // Запрещаем самолайк
            if ($authorId === $userId) {
                $db->rollBack();
                header('Location: /profile/' . $authorId . '#wall');
                exit;
            }

            // Проверяем, лайкал ли уже
            $stmt = $db->prepare('
                SELECT 1
                FROM wall_likes
                WHERE post_id = :pid AND user_id = :uid
            ');
            $stmt->execute([
                'pid' => $postId,
                'uid' => $userId,
            ]);

            if ($stmt->fetch()) {
                // Уже лайкал — просто редирект
                $db->rollBack();
                header('Location: /profile/' . $authorId . '#wall');
                exit;
            }

            // Ставим лайк
            $stmt = $db->prepare('
                INSERT INTO wall_likes (post_id, user_id)
                VALUES (:pid, :uid)
            ');
            $stmt->execute([
                'pid' => $postId,
                'uid' => $userId,
            ]);

            // Обновляем счётчик лайков
            $stmt = $db->prepare('
                UPDATE wall_posts
                SET likes_count = likes_count + 1
                WHERE id = :id
            ');
            $stmt->execute(['id' => $postId]);

            // +2л автору поста
            $stmt = $db->prepare('
                UPDATE users
                SET beer_liters = beer_liters + 2
                WHERE id = :id
            ');
            $stmt->execute(['id' => $authorId]);

            $db->commit();

            header('Location: /profile/' . $authorId . '#wall');
            exit;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $this->redirectToPostProfile($postId);
        }
    }

    /**
     * Форма редактирования поста.
     * GET /wall/{id}/edit
     */
    public function editForm(int $postId): void
    {
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        $db = DB::getConnection();
        $stmt = $db->prepare('
            SELECT p.*
            FROM wall_posts p
            WHERE p.id = :id AND p.user_id = :uid
        ');
        $stmt->execute([
            'id'  => $postId,
            'uid' => $userId,
        ]);
        $post = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$post) {
            header('Location: /profile/' . $userId . '#wall');
            exit;
        }

        $this->view('profile/wall_edit', [
            'title' => 'Редактирование поста',
            'post'  => $post,
        ]);
    }

    /**
     * Обработка редактирования поста.
     * POST /wall/{id}/edit
     */
    public function editPost(int $postId): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        $text = trim($_POST['text'] ?? '');

        if ($text === '') {
            $_SESSION['flash_error'] = 'Пост не может быть пустым.';
            header('Location: /wall/' . $postId . '/edit');
            exit;
        }

        $db = DB::getConnection();

        $stmt = $db->prepare('
            SELECT user_id
            FROM wall_posts
            WHERE id = :id AND user_id = :uid
        ');
        $stmt->execute([
            'id'  => $postId,
            'uid' => $userId,
        ]);
        $post = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$post) {
            header('Location: /profile/' . $userId . '#wall');
            exit;
        }

        $stmt = $db->prepare('
            UPDATE wall_posts
            SET text = :text
            WHERE id = :id
        ');
        $stmt->execute([
            'text' => $text,
            'id'   => $postId,
        ]);

        $_SESSION['flash_success'] = 'Пост обновлён.';
        header('Location: /profile/' . $userId . '#wall');
        exit;
    }

    /**
     * Удаление поста.
     * POST /wall/{id}/delete
     */
    public function delete(int $postId): void
    {
        $this->verifyCsrf();
        $this->requireLogin();
        $sessionUser = $this->currentUser();
        $userId = (int)$sessionUser['id'];

        $db = DB::getConnection();

        $stmt = $db->prepare('
            SELECT user_id
            FROM wall_posts
            WHERE id = :id AND user_id = :uid
        ');
        $stmt->execute([
            'id'  => $postId,
            'uid' => $userId,
        ]);
        $post = $stmt->fetch(\PDO::FETCH_ASSOC);

        if (!$post) {
            header('Location: /profile/' . $userId . '#wall');
            exit;
        }

        // Удаляем пост — комментарии и лайки упадут каскадом
        $stmt = $db->prepare('DELETE FROM wall_posts WHERE id = :id');
        $stmt->execute(['id' => $postId]);

        $_SESSION['flash_success'] = 'Пост удалён.';
        header('Location: /profile/' . $userId . '#wall');
        exit;
    }
}
