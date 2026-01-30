<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\DB;

class WallController extends Controller
{
    // Публикация поста на своей стене (стоит 10л пива)
    // POST /wall/add
    public function addPost(): void
    {
        $this->requireLogin();
        $userId = $this->currentUserId();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/profile/' . $userId . '#wall');
        }

        $text = trim($_POST['text'] ?? '');
        $link = trim($_POST['link'] ?? '');

        // Пока без загрузки картинки, просто заглушка
        $imagePath = null;

        if ($text === '' && $link === '' && empty($_FILES['image']['name'])) {
            $_SESSION['flash_error'] = 'Пост не может быть пустым.';
            $this->redirect('/profile/' . $userId . '#wall');
        }

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            // Пытаемся списать 10л пива
            $stmt = $db->prepare('
                UPDATE users
                SET beer_liters = beer_liters - 10
                WHERE id = ? AND beer_liters >= 10
            ');
            $stmt->execute([$userId]);

            if ($stmt->rowCount() === 0) {
                // Не хватило литров
                $db->rollBack();
                $_SESSION['flash_error'] = 'Недостаточно литров пива для публикации поста (нужно 10л).';
                $this->redirect('/profile/' . $userId . '#wall');
            }

            // TODO: обработка загрузки картинки (если захочешь — допишем отдельно)

            $stmt = $db->prepare('
                INSERT INTO wall_posts (user_id, text, image_path, link_url)
                VALUES (?, ?, ?, ?)
            ');
            $stmt->execute([$userId, $text, $imagePath, $link]);

            $db->commit();

            $_SESSION['flash_success'] = 'Пост опубликован (–10л пива).';
            $this->redirect('/profile/' . $userId . '#wall');
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    // Добавление комментария к посту
    // POST /wall/{postId}/comment
    public function addComment(int $postId): void
    {
        $this->requireLogin();
        $userId = $this->currentUserId();

        $text = trim($_POST['text'] ?? '');

        if ($text === '') {
            $_SESSION['flash_error'] = 'Комментарий не может быть пустым.';
            $this->redirectBack();
        }

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            // Проверяем, что пост существует
            $stmt = $db->prepare('SELECT user_id FROM wall_posts WHERE id = ?');
            $stmt->execute([$postId]);
            $post = $stmt->fetch();

            if (!$post) {
                $db->rollBack();
                $this->notFound();
            }

            // Вставляем комментарий
            $stmt = $db->prepare('
                INSERT INTO wall_comments (post_id, user_id, text)
                VALUES (?, ?, ?)
            ');
            $stmt->execute([$postId, $userId, $text]);

            // Обновляем счётчик комментариев
            $stmt = $db->prepare('
                UPDATE wall_posts
                SET comments_count = comments_count + 1
                WHERE id = ?
            ');
            $stmt->execute([$postId]);

            $db->commit();

            $this->redirectBack();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }

    // Лайк поста (+2л пива автору, без анлайка)
    // POST /wall/{postId}/like
    public function like(int $postId): void
    {
        $this->requireLogin();
        $userId = $this->currentUserId();

        $db = DB::getConnection();

        try {
            $db->beginTransaction();

            // Проверяем, лайкал ли уже
            $stmt = $db->prepare('
                SELECT 1
                FROM wall_likes
                WHERE post_id = ? AND user_id = ?
            ');
            $stmt->execute([$postId, $userId]);

            if ($stmt->fetch()) {
                // Уже лайкнул — игнор
                $db->rollBack();
                $this->redirectBack();
            }

            // Узнаём автора поста
            $stmt = $db->prepare('SELECT user_id FROM wall_posts WHERE id = ?');
            $stmt->execute([$postId]);
            $post = $stmt->fetch();

            if (!$post) {
                $db->rollBack();
                $this->notFound();
            }

            $authorId = (int)$post['user_id'];

            // Добавляем лайк
            $stmt = $db->prepare('
                INSERT INTO wall_likes (post_id, user_id)
                VALUES (?, ?)
            ');
            $stmt->execute([$postId, $userId]);

            // Обновляем счётчик лайков
            $stmt = $db->prepare('
                UPDATE wall_posts
                SET likes_count = likes_count + 1
                WHERE id = ?
            ');
            $stmt->execute([$postId]);

            // +2л автору
            $stmt = $db->prepare('
                UPDATE users
                SET beer_liters = beer_liters + 2
                WHERE id = ?
            ');
            $stmt->execute([$authorId]);

            $db->commit();

            $this->redirectBack();
        } catch (\Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            throw $e;
        }
    }
}
